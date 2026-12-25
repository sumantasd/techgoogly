<?php

namespace Tests\Feature;

use App\Models\BusinessDocument;
use App\Models\Customer;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\ProjectTask;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase4ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    private function makeUser(string $roleSlug, string $email): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::create([
            'name' => ucfirst($roleSlug) . ' User',
            'email' => $email,
            'role' => $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_admin_project_task_milestone_kanban_and_dashboard_workflow(): void
    {
        $admin = $this->makeUser('admin', 'admin-p4@techgoogly.com');
        $pm = $this->makeUser('project_manager', 'pm@techgoogly.com');
        $dev = $this->makeUser('developer', 'dev-p4@techgoogly.com');

        $customer = Customer::create([
            'customer_code' => 'CUST-4001',
            'company_name' => 'Nova Fintech',
            'contact_name' => 'Rohan Mehta',
            'email' => 'rohan@novafintech.test',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);

        // Create Project
        $this->actingAs($admin)->post('/admin/projects', [
            'title' => 'Nova ERP Portal',
            'customer_id' => $customer->id,
            'project_manager_id' => $pm->id,
            'project_type' => 'erp_crm',
            'status' => 'in_progress',
            'start_date' => '2026-12-01',
            'target_end_date' => '2027-02-01',
            'budget' => 250000,
            'currency' => 'INR',
            'description' => 'Full ERP build',
            'requirements' => 'RBAC + Billing',
        ])->assertRedirect();

        $project = Project::firstOrFail();
        $this->assertSame('Nova ERP Portal', $project->title);

        // Add Milestone
        $this->actingAs($pm)->post("/admin/projects/{$project->id}/milestones", [
            'title' => 'Phase 1 Core API',
            'due_date' => '2027-01-10',
            'status' => 'in_progress',
            'deliverables' => 'Auth + Customer APIs',
            'is_client_visible' => 1,
        ])->assertRedirect();

        $milestone = ProjectMilestone::firstOrFail();

        // Add Task 1 (assigned to dev) & Task 2 (depends on Task 1)
        $this->actingAs($pm)->post("/admin/projects/{$project->id}/tasks", [
            'title' => 'Build Auth API',
            'milestone_id' => $milestone->id,
            'assigned_to_user_id' => $dev->id,
            'priority' => 'high',
            'estimated_hours' => 8,
        ])->assertRedirect();

        $task1 = ProjectTask::firstOrFail();

        $this->actingAs($pm)->post("/admin/projects/{$project->id}/tasks", [
            'title' => 'Build Billing API',
            'milestone_id' => $milestone->id,
            'assigned_to_user_id' => $dev->id,
            'depends_on_task_id' => $task1->id,
            'priority' => 'medium',
        ])->assertRedirect();

        $task2 = ProjectTask::where('id', '!=', $task1->id)->firstOrFail();

        // Task 2 is blocked by dependency Task 1
        $this->actingAs($dev)->post("/admin/projects/tasks/{$task2->id}/status", [
            'status' => 'in_progress',
        ])->assertSessionHas('error');

        // Developer can move Task 1 to in_review, but CANNOT approve to completed
        $this->actingAs($dev)->post("/admin/projects/tasks/{$task1->id}/status", [
            'status' => 'in_review',
            'actual_hours' => 7.5,
        ])->assertSessionHas('success');

        $this->actingAs($dev)->post("/admin/projects/tasks/{$task1->id}/status", [
            'status' => 'completed',
        ])->assertSessionHas('error');

        // PM approves Task 1 to completed -> progress updates to 50% (1 of 2 tasks done)
        $this->actingAs($pm)->post("/admin/projects/tasks/{$task1->id}/status", [
            'status' => 'completed',
            'review_notes' => 'LGTM',
        ])->assertSessionHas('success');

        $project->refresh();
        $this->assertSame(50, $project->progress_percent);

        // Dashboard & Kanban render cleanly
        $this->actingAs($admin)->get('/admin/projects/dashboard')
            ->assertOk()
            ->assertSee('Total Projects')
            ->assertSee('Nova ERP Portal');

        $this->actingAs($admin)->get('/admin/projects/kanban')
            ->assertOk()
            ->assertSee('Build Auth API')
            ->assertSee('Build Billing API');
    }

    public function test_staff_isolation_customer_isolation_and_private_project_documents(): void
    {
        Storage::fake('local');
        $admin = $this->makeUser('admin', 'admin2-p4@techgoogly.com');
        $unrelatedDev = $this->makeUser('developer', 'unrelated-dev@techgoogly.com');

        $custUserA = $this->makeUser('customer', 'cust-a@techgoogly.com');
        $custUserB = $this->makeUser('customer', 'cust-b@techgoogly.com');

        $custA = Customer::create([
            'customer_code' => 'CUST-4010',
            'user_id' => $custUserA->id,
            'company_name' => 'Client A',
            'contact_name' => 'Alice',
            'email' => 'cust-a@techgoogly.com',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);
        $custB = Customer::create([
            'customer_code' => 'CUST-4011',
            'user_id' => $custUserB->id,
            'company_name' => 'Client B',
            'contact_name' => 'Bob',
            'email' => 'cust-b@techgoogly.com',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);

        $projectA = Project::create([
            'project_code' => 'PRJ-4010',
            'customer_id' => $custA->id,
            'title' => 'Client A Secret Build',
            'status' => 'in_progress',
            'progress_percent' => 30,
            'created_by' => $admin->id,
        ]);

        $projectA->milestones()->create([
            'title' => 'Public Milestone',
            'completion_percent' => 40,
            'status' => 'in_progress',
            'is_client_visible' => true,
        ]);
        $projectA->milestones()->create([
            'title' => 'Internal Audit Milestone',
            'completion_percent' => 10,
            'status' => 'pending',
            'is_client_visible' => false,
        ]);

        // Upload private project document
        $this->actingAs($admin)->post('/admin/business-documents', [
            'documentable_type' => 'project',
            'documentable_id' => $projectA->id,
            'title' => 'Architecture Spec',
            'category' => 'proposal',
            'file' => UploadedFile::fake()->create('spec.pdf', 50, 'application/pdf'),
        ])->assertRedirect();

        $doc = BusinessDocument::firstOrFail();

        // Unrelated developer MUST NOT access Project A or its private document
        $this->actingAs($unrelatedDev)->get("/admin/projects/{$projectA->id}")->assertForbidden();
        $this->actingAs($unrelatedDev)->get("/admin/business-documents/{$doc->id}/download")->assertForbidden();

        // Customer A can view own project & public milestone, NOT internal milestone
        $this->actingAs($custUserA)->get("/client/projects/{$projectA->id}")
            ->assertOk()
            ->assertSee('Client A Secret Build')
            ->assertSee('Public Milestone')
            ->assertDontSee('Internal Audit Milestone');

        // Customer B CANNOT view Customer A's project
        $this->actingAs($custUserB)->get("/client/projects/{$projectA->id}")->assertForbidden();
    }

    public function test_admin_sidebar_displays_13_group_architecture(): void
    {
        $admin = $this->makeUser('admin', 'admin-nav@techgoogly.com');
        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Overview')
            ->assertSee('Website Management')
            ->assertSee('Content Management')
            ->assertSee('CRM &amp; Sales', false)
            ->assertSee('Business Management')
            ->assertSee('Partner Management')
            ->assertSee('Finance &amp; Accounting', false)
            ->assertSee('HR &amp; Staff Management', false)
            ->assertSee('Renewals &amp; Subscriptions', false)
            ->assertSee('Communications')
            ->assertSee('SEO &amp; Marketing', false)
            ->assertSee('Reports &amp; Analytics', false)
            ->assertSee('System &amp; Settings', false);
    }

    public function test_project_create_and_edit_pages_render_services_using_title_column(): void
    {
        $admin = $this->makeUser('admin', 'admin-srv@techgoogly.com');
        $customer = Customer::create([
            'customer_code' => 'CUST-4099',
            'company_name' => 'Service Test Co',
            'contact_name' => 'Test Contact',
            'email' => 'srv-test@techgoogly.com',
            'status' => 'active',
            'approval_status' => 'approved',
        ]);

        $service = Service::create([
            'title' => 'Custom Software Engineering',
            'slug' => 'custom-software-engineering',
            'status' => 'published',
        ]);

        $this->actingAs($admin)
            ->get('/admin/projects/create')
            ->assertOk()
            ->assertSee('Custom Software Engineering');

        $this->actingAs($admin)
            ->post('/admin/projects', [
                'title' => 'Service Linked Project',
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'status' => 'planning',
            ])
            ->assertRedirect();

        $project = Project::where('title', 'Service Linked Project')->firstOrFail();
        $this->assertSame($service->id, (int) $project->service_id);

        $this->actingAs($admin)
            ->get("/admin/projects/{$project->id}/edit")
            ->assertOk()
            ->assertSee('Custom Software Engineering');
    }
}
