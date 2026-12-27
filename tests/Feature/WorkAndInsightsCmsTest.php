<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\PortfolioProject;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WorkAndInsightsCmsTest extends TestCase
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
            'name' => $role->name . ' User',
            'email' => $email,
            'role' => $role->name,
            'status' => 'active',
            'is_active' => true,
            'password' => Hash::make('Secret123!'),
        ]);
        $user->roles()->sync([$role->id]);
        return $user;
    }

    public function test_work_unified_project_classifications_and_public_visibility(): void
    {
        $admin = $this->makeUser('admin', 'admin-work@techgoogly.test');

        // 1. Create a draft project
        $this->actingAs($admin)->post(route('admin.cms.portfolio.store'), [
            'title' => 'Enterprise Telemetry Hub',
            'slug' => 'enterprise-telemetry-hub',
            'category' => 'SaaS & Enterprise',
            'industry' => 'Logistics',
            'short_description' => 'Unified telemetry platform.',
            'status' => 'draft',
            'show_on_portfolio' => 1,
            'show_on_case_studies' => 1,
            'show_on_featured' => 0,
            'technologies' => 'Laravel, Vue, Redis',
            'services' => 'Custom Software, Cloud DevOps',
        ])->assertRedirect(route('admin.cms.portfolio.index'));

        $project = PortfolioProject::where('slug', 'enterprise-telemetry-hub')->firstOrFail();
        $this->assertSame('draft', $project->status);
        $this->assertSame(['Laravel', 'Vue', 'Redis'], $project->technologies);
        $this->assertSame(['Custom Software', 'Cloud DevOps'], $project->services);

        // Draft must not be publicly visible (404), but admin preview works
        $this->get(route('work.show', $project->slug))->assertStatus(404);
        $this->actingAs($admin)->get(route('admin.cms.portfolio.preview', $project))->assertOk();

        // 2. Publish and toggle featured — single record appears across all 3 Work sections
        $this->actingAs($admin)->put(route('admin.cms.portfolio.update', $project), [
            'title' => 'Enterprise Telemetry Hub',
            'slug' => 'enterprise-telemetry-hub',
            'category' => 'SaaS & Enterprise',
            'industry' => 'Logistics',
            'short_description' => 'Unified telemetry platform.',
            'status' => 'published',
            'show_on_portfolio' => 1,
            'show_on_case_studies' => 1,
            'show_on_featured' => 1,
            'is_featured' => 1,
        ])->assertRedirect(route('admin.cms.portfolio.index'));

        $this->assertSame(1, PortfolioProject::where('slug', 'enterprise-telemetry-hub')->count());

        $this->get(route('work.index'))->assertOk()->assertSee('Enterprise Telemetry Hub');
        $this->get(route('work.portfolio'))->assertOk()->assertSee('Enterprise Telemetry Hub');
        $this->get(route('work.case-studies'))->assertOk()->assertSee('Enterprise Telemetry Hub');
        $this->get(route('work.featured-projects'))->assertOk()->assertSee('Enterprise Telemetry Hub');
        $this->get(route('work.show', $project->slug))->assertOk()->assertSee('Enterprise Telemetry Hub');

        // 3. Unfeature removes from featured-projects without deleting portfolio/case-study
        $this->actingAs($admin)->post(route('admin.cms.portfolio.toggle-featured', $project))->assertRedirect();
        $this->get(route('work.featured-projects'))->assertOk()->assertDontSee('Enterprise Telemetry Hub');
        $this->get(route('work.portfolio'))->assertOk()->assertSee('Enterprise Telemetry Hub');

        // Admin Work Dashboard & Featured & Taxonomy pages
        $this->actingAs($admin)->get(route('admin.cms.work.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cms.work.featured'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cms.work.taxonomy'))->assertOk();
    }

    public function test_insights_lifecycle_scheduling_xss_sanitization_and_filtering(): void
    {
        $admin = $this->makeUser('admin', 'admin-blog@techgoogly.test');
        $category = BlogCategory::create([
            'name' => 'Artificial Intelligence',
            'slug' => 'artificial-intelligence',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        // 1. Create scheduled post with XSS payload — must be sanitized & hidden until due
        $future = now()->addDays(2);
        $this->actingAs($admin)->post(route('admin.cms.blog-posts.store'), [
            'title' => 'Autonomous RAG Pipelines',
            'slug' => 'autonomous-rag-pipelines',
            'category_id' => $category->id,
            'excerpt' => 'Practical RAG architecture.',
            'content' => '<h2>Architecture</h2><p onclick="alert(1)">Clean content</p><script>alert("xss")</script>',
            'status' => 'scheduled',
            'scheduled_at' => $future->format('Y-m-d H:i:s'),
            'tags_input' => 'RAG, Laravel',
            'is_featured' => 1,
        ])->assertRedirect(route('admin.cms.blog-posts.index'));

        $post = BlogPost::where('slug', 'autonomous-rag-pipelines')->firstOrFail();
        $this->assertStringNotContainsString('<script>', $post->content);
        $this->assertStringNotContainsString('onclick', $post->content);
        $this->assertStringContainsString('<h2>Architecture</h2>', $post->content);
        $this->assertSame(2, BlogTag::count());

        // Scheduled future article must NOT be public
        $this->get(route('insights.show', $post->slug))->assertStatus(404);
        $this->get(route('insights.journal'))->assertOk()->assertDontSee('Autonomous RAG Pipelines');
        $this->actingAs($admin)->get(route('admin.cms.blog-posts.preview', $post))->assertOk();

        // 2. When scheduled time arrives, scheduler command publishes it
        $post->update(['scheduled_at' => now()->subMinute(), 'published_at' => now()->subMinute()]);
        $this->artisan('insights:publish-scheduled')->assertExitCode(0);
        $this->assertSame('published', $post->fresh()->status);

        $this->get(route('insights.show', $post->slug))->assertOk()->assertSee('Autonomous RAG Pipelines');
        $this->get(route('insights.journal', ['category' => 'artificial-intelligence']))->assertOk()->assertSee('Autonomous RAG Pipelines');
        $this->get(route('insights.journal', ['tag' => 'rag']))->assertOk()->assertSee('Autonomous RAG Pipelines');
        $this->get(route('insights.journal', ['q' => 'Autonomous']))->assertOk()->assertSee('Autonomous RAG Pipelines');

        // Sitemap includes published article
        $this->get('/sitemap.xml')->assertOk()->assertSee('autonomous-rag-pipelines');

        // Admin Journal pages
        $this->actingAs($admin)->get(route('admin.cms.journal.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cms.blog-posts.scheduled'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cms.blog-tags.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cms.blog-authors.index'))->assertOk();
    }

    public function test_work_and_insights_cms_rbac_enforcement(): void
    {
        $customer = $this->makeUser('customer', 'cust-cms@techgoogly.test');
        $marketing = $this->makeUser('marketing_executive', 'mkt-cms@techgoogly.test');

        $this->actingAs($customer)->get(route('admin.cms.work.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.cms.journal.dashboard'))->assertForbidden();

        $this->actingAs($marketing)->get(route('admin.cms.work.dashboard'))->assertOk();
        $this->actingAs($marketing)->get(route('admin.cms.journal.dashboard'))->assertOk();
    }
}
