<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminProjectController extends Controller
{
    private function scopedProjectsQuery(User $user)
    {
        $query = Project::with(['customer', 'projectManager', 'service'])
            ->withCount(['tasks', 'milestones']);

        if (!$user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('project_manager_id', $user->id)
                    ->orWhere('created_by', $user->id)
                    ->orWhereHas('assignments', fn ($a) => $a->where('user_id', $user->id)->where('is_active', true))
                    ->orWhereHas('tasks', fn ($t) => $t->where('assigned_to_user_id', $user->id));
            });
        }

        return $query;
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $this->authorize('viewAny', Project::class);

        $accessibleProjectIds = $this->scopedProjectsQuery($user)->pluck('id');

        $totalProjects = $accessibleProjectIds->count();
        $activeProjects = Project::whereIn('id', $accessibleProjectIds)
            ->whereIn('status', ['planning', 'in_progress', 'on_hold', 'review'])
            ->count();
        $completedProjects = Project::whereIn('id', $accessibleProjectIds)
            ->where('status', 'completed')
            ->count();
        $delayedProjects = Project::whereIn('id', $accessibleProjectIds)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->whereNotNull('target_end_date')
            ->whereDate('target_end_date', '<', now()->toDateString())
            ->count();

        $pendingTasks = ProjectTask::whereIn('project_id', $accessibleProjectIds)
            ->whereIn('status', ['todo', 'in_progress'])
            ->count();
        $tasksAwaitingReview = ProjectTask::whereIn('project_id', $accessibleProjectIds)
            ->where('status', 'in_review')
            ->count();

        $staffWorkload = ProjectTask::select('assigned_to_user_id', DB::raw('COUNT(*) as active_count'))
            ->whereIn('project_id', $accessibleProjectIds)
            ->whereIn('status', ['todo', 'in_progress', 'in_review'])
            ->whereNotNull('assigned_to_user_id')
            ->groupBy('assigned_to_user_id')
            ->with('assignee:id,name,role')
            ->orderByDesc('active_count')
            ->take(8)
            ->get();

        $projects = Project::with(['customer', 'projectManager'])
            ->whereIn('id', $accessibleProjectIds)
            ->latest('id')
            ->take(8)
            ->get();

        return view('admin.projects.dashboard', compact(
            'totalProjects',
            'activeProjects',
            'completedProjects',
            'delayedProjects',
            'pendingTasks',
            'tasksAwaitingReview',
            'staffWorkload',
            'projects'
        ));
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Project::class);
        $user = $request->user();

        $query = $this->scopedProjectsQuery($user);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('project_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('company_name', 'like', "%{$search}%")->orWhere('contact_name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($type = $request->input('project_type')) {
            $query->where('project_type', $type);
        }

        $projects = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $this->authorize('create', Project::class);

        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $partners = ChannelPartner::where('status', 'active')->orderBy('company_name')->get(['id', 'partner_code', 'company_name']);
        $services = Service::orderBy('title')->get(['id', 'title']);
        $staffUsers = $this->internalStaffUsers();

        return view('admin.projects.create', compact('customers', 'partners', 'services', 'staffUsers'));
    }

    public function store(Request $request, \App\Services\Payments\ProjectMilestoneBillingService $milestoneService)
    {
        $this->authorize('create', Project::class);

        $data = $request->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')],
            'partner_id' => ['nullable', Rule::exists('channel_partners', 'id')],
            'commission_type' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'commission_rate' => ['nullable', 'numeric', 'min:0'],
            'commission_calculation_basis' => ['nullable', Rule::in(['invoice_total', 'collected_amount'])],
            'service_id' => ['nullable', Rule::exists('services', 'id')],
            'project_manager_id' => ['nullable', Rule::exists('users', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'project_type' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['planning', 'in_progress', 'on_hold', 'review', 'completed', 'cancelled'])],
            'progress_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'target_end_date' => ['nullable', 'date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', Rule::in(['INR', 'USD'])],
            'description' => ['nullable', 'string', 'max:5000'],
            'requirements' => ['nullable', 'string', 'max:8000'],
            'payment_schedule_enabled' => ['nullable', 'boolean'],
            'billing_mode' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'milestones' => ['nullable', 'array'],
            'milestones.*.title' => ['required_with:milestones', 'string', 'max:255'],
            'milestones.*.description' => ['nullable', 'string', 'max:1000'],
            'milestones.*.due_date' => ['nullable', 'date'],
            'milestones.*.billing_type' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'milestones.*.billing_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'milestones.*.billing_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $project = DB::transaction(function () use ($data, $request, $milestoneService) {
            $project = Project::create([
                'project_code' => Project::generateCode(),
                'customer_id' => $data['customer_id'],
                'partner_id' => $data['partner_id'] ?? null,
                'commission_type' => $data['commission_type'] ?? null,
                'commission_rate' => $data['commission_rate'] ?? null,
                'commission_calculation_basis' => $data['commission_calculation_basis'] ?? null,
                'service_id' => $data['service_id'] ?? null,
                'project_manager_id' => $data['project_manager_id'] ?? $request->user()->id,
                'title' => $data['title'],
                'project_type' => $data['project_type'] ?? null,
                'category' => $data['category'] ?? null,
                'status' => $data['status'],
                'progress_percent' => $data['progress_percent'] ?? 0,
                'start_date' => $data['start_date'] ?? null,
                'target_end_date' => $data['target_end_date'] ?? null,
                'completed_at' => $data['status'] === 'completed' ? now() : null,
                'budget' => $data['budget'] ?? null,
                'currency' => $data['currency'] ?? 'INR',
                'description' => $data['description'] ?? null,
                'requirements' => $data['requirements'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            if (!empty($project->project_manager_id)) {
                $project->assignments()->create([
                    'user_id' => $project->project_manager_id,
                    'assignment_role' => 'project_manager',
                    'is_active' => true,
                    'assigned_by' => $request->user()->id,
                    'assigned_at' => now(),
                ]);
            }

            if ($request->boolean('payment_schedule_enabled') && !empty($data['milestones'])) {
                $mode = $data['billing_mode'] ?? 'percentage';
                $rows = array_map(fn ($r) => [...$r, 'billing_type' => $mode], $data['milestones']);
                $milestoneService->syncMilestonesForProject($project, $rows, $request->user());
            }

            return $project;
        });

        ActivityLog::record('project_created', 'projects', "Created project {$project->project_code} ({$project->title})", $project);

        $emailSvc = app(\App\Services\Email\TransactionalEmailService::class);
        $project->loadMissing(['customer', 'partner', 'projectManager']);

        if ($project->partner?->email) {
            $emailSvc->queueEventEmail(
                'partner_project_assigned',
                $project->partner->email,
                $project->partner->contact_name ?: $project->partner->company_name,
                [
                    'project_title' => $project->title,
                    'project_code' => $project->project_code,
                    'cta_text' => 'View Project',
                    'cta_url' => route('partner.projects.show', $project),
                ],
                'partner-project-assigned:' . $project->id . ':' . $project->partner_id,
                $project
            );
        }

        if ($project->projectManager?->email) {
            $emailSvc->queueEventEmail(
                'project_assigned',
                $project->projectManager->email,
                $project->projectManager->name,
                [
                    'project_title' => $project->title,
                    'project_code' => $project->project_code,
                    'cta_text' => 'Open Project',
                    'cta_url' => route('admin.projects.show', $project),
                ],
                'project-assigned:' . $project->id . ':' . $project->project_manager_id,
                $project
            );
        }

        if ($project->status === 'in_progress' && $project->customer?->email) {
            $emailSvc->queueEventEmail(
                'project_started',
                $project->customer->email,
                $project->customer->contact_name ?: ($project->customer->company_name ?? 'Customer'),
                [
                    'project_title' => $project->title,
                    'cta_text' => 'Track Project',
                    'cta_url' => route('client.projects.show', $project),
                ],
                'project-started:' . $project->id,
                $project
            );
        }

        return redirect()->route('admin.projects.show', $project)->with('success', "Project {$project->project_code} created.");
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load([
            'customer',
            'partner',
            'service',
            'projectManager',
            'assignments.user',
            'milestones.tasks',
            'tasks.assignee',
            'tasks.milestone',
            'tasks.dependsOn',
            'tasks.subtasks',
            'tasks.comments.author',
            'businessNotes.author',
            'businessDocuments.uploader',
        ]);

        $staffUsers = $this->internalStaffUsers();

        $activities = ActivityLog::with('user')
            ->where('subject_type', $project->getMorphClass())
            ->where('subject_id', $project->id)
            ->latest()
            ->take(25)
            ->get();

        return view('admin.projects.show', compact('project', 'staffUsers', 'activities'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        $project->load(['milestones' => fn ($q) => $q->whereNotNull('billing_type')->orderBy('sort_order')->orderBy('id')]);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get(['id', 'customer_code', 'company_name', 'contact_name']);
        $partners = ChannelPartner::where('status', 'active')->orderBy('company_name')->get(['id', 'partner_code', 'company_name']);
        $services = Service::orderBy('title')->get(['id', 'title']);
        $staffUsers = $this->internalStaffUsers();

        return view('admin.projects.edit', compact('project', 'customers', 'partners', 'services', 'staffUsers'));
    }

    public function update(Request $request, Project $project, \App\Services\Payments\ProjectMilestoneBillingService $milestoneService)
    {
        $this->authorize('update', $project);

        $data = $request->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')],
            'partner_id' => ['nullable', Rule::exists('channel_partners', 'id')],
            'commission_type' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'commission_rate' => ['nullable', 'numeric', 'min:0'],
            'commission_calculation_basis' => ['nullable', Rule::in(['invoice_total', 'collected_amount'])],
            'service_id' => ['nullable', Rule::exists('services', 'id')],
            'project_manager_id' => ['nullable', Rule::exists('users', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'project_type' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['planning', 'in_progress', 'on_hold', 'review', 'completed', 'cancelled'])],
            'progress_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'target_end_date' => ['nullable', 'date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', Rule::in(['INR', 'USD'])],
            'description' => ['nullable', 'string', 'max:5000'],
            'requirements' => ['nullable', 'string', 'max:8000'],
            'payment_schedule_enabled' => ['nullable', 'boolean'],
            'billing_mode' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'milestones' => ['nullable', 'array'],
            'milestones.*.id' => ['nullable', 'integer'],
            'milestones.*.title' => ['required_with:milestones', 'string', 'max:255'],
            'milestones.*.description' => ['nullable', 'string', 'max:1000'],
            'milestones.*.due_date' => ['nullable', 'date'],
            'milestones.*.billing_type' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'milestones.*.billing_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'milestones.*.billing_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($data['status'] === 'completed' && !$project->completed_at) {
            $data['completed_at'] = now();
            $data['progress_percent'] = 100;
        } elseif ($data['status'] !== 'completed') {
            $data['completed_at'] = null;
        }

        $prevStatus = $project->status;
        $prevProgress = (int) $project->progress_percent;
        $prevPartnerId = $project->partner_id;
        $prevManagerId = $project->project_manager_id;

        DB::transaction(function () use ($project, $data, $request, $milestoneService) {
            $project->update($data);

            if ($request->boolean('payment_schedule_enabled') && !empty($data['milestones'])) {
                $mode = $data['billing_mode'] ?? 'percentage';
                $rows = array_map(fn ($r) => [...$r, 'billing_type' => $mode], $data['milestones']);
                $milestoneService->syncMilestonesForProject($project, $rows, $request->user());
            }
        });

        ActivityLog::record('project_updated', 'projects', "Updated project {$project->project_code}", $project);

        $project->refresh()->loadMissing(['customer', 'partner', 'projectManager']);
        $emailSvc = app(\App\Services\Email\TransactionalEmailService::class);

        if ($project->partner_id && (int) $project->partner_id !== (int) $prevPartnerId && $project->partner?->email) {
            $emailSvc->queueEventEmail(
                'partner_project_assigned',
                $project->partner->email,
                $project->partner->contact_name ?: $project->partner->company_name,
                [
                    'project_title' => $project->title,
                    'cta_text' => 'View Project',
                    'cta_url' => route('partner.projects.show', $project),
                ],
                'partner-project-assigned:' . $project->id . ':' . $project->partner_id,
                $project
            );
        }

        if ($project->project_manager_id && (int) $project->project_manager_id !== (int) $prevManagerId && $project->projectManager?->email) {
            $emailSvc->queueEventEmail(
                'project_assigned',
                $project->projectManager->email,
                $project->projectManager->name,
                [
                    'project_title' => $project->title,
                    'cta_text' => 'Open Project',
                    'cta_url' => route('admin.projects.show', $project),
                ],
                'project-assigned:' . $project->id . ':' . $project->project_manager_id,
                $project
            );
        }

        if ($project->customer?->email) {
            $custName = $project->customer->contact_name ?: ($project->customer->company_name ?? 'Customer');
            if ($project->status === 'in_progress' && $prevStatus !== 'in_progress') {
                $emailSvc->queueEventEmail('project_started', $project->customer->email, $custName, [
                    'project_title' => $project->title,
                    'cta_text' => 'Track Project',
                    'cta_url' => route('client.projects.show', $project),
                ], 'project-started:' . $project->id, $project);
            } elseif ($project->status === 'completed' && $prevStatus !== 'completed') {
                $emailSvc->queueEventEmail('project_completed', $project->customer->email, $custName, [
                    'project_title' => $project->title,
                    'cta_text' => 'View Project',
                    'cta_url' => route('client.projects.show', $project),
                ], 'project-completed:' . $project->id, $project);
            } elseif ((int) $project->progress_percent > $prevProgress) {
                $emailSvc->queueEventEmail('project_progress_update', $project->customer->email, $custName, [
                    'project_title' => $project->title,
                    'progress_percent' => (string) $project->progress_percent,
                    'cta_text' => 'Track Progress',
                    'cta_url' => route('client.projects.show', $project),
                ], 'project-progress:' . $project->id . ':' . $project->progress_percent, $project);
            }
        }

        if ($project->status === 'cancelled' && $prevStatus !== 'cancelled') {
            app(\App\Services\Partner\PartnerCommissionService::class)->adjustForRefundOrCancellation(
                null,
                $project,
                0,
                "Project {$project->project_code} cancelled",
                $request->user()
            );
        }

        return redirect()->route('admin.projects.show', $project)->with('success', 'Project details updated.');
    }

    public function assignTeam(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $data = $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')],
            'assignment_role' => ['required', Rule::in(['project_manager', 'lead', 'developer', 'designer', 'qa'])],
        ]);

        $project->assignments()->updateOrCreate(
            ['user_id' => $data['user_id'], 'is_active' => true],
            [
                'assignment_role' => $data['assignment_role'],
                'assigned_by' => $request->user()->id,
                'assigned_at' => now(),
                'revoked_at' => null,
            ]
        );

        ActivityLog::record('project_team_assigned', 'projects', "Assigned user #{$data['user_id']} ({$data['assignment_role']}) to {$project->project_code}", $project);

        return back()->with('success', 'Team member assigned to project.');
    }

    private function internalStaffUsers()
    {
        return User::where('is_active', true)
            ->whereHas('roles', fn ($q) => $q->whereNotIn('slug', ['partner', 'customer']))
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);
    }
}
