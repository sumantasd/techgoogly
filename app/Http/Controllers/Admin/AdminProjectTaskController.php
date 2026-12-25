<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\ProjectTask;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminProjectTaskController extends Controller
{
    public function kanban(Request $request)
    {
        $this->authorize('viewAny', Project::class);
        $user = $request->user();

        $projectQuery = Project::query();
        if (!$user->isAdmin()) {
            $projectQuery->where(function ($q) use ($user) {
                $q->where('project_manager_id', $user->id)
                    ->orWhere('created_by', $user->id)
                    ->orWhereHas('assignments', fn ($a) => $a->where('user_id', $user->id)->where('is_active', true))
                    ->orWhereHas('tasks', fn ($t) => $t->where('assigned_to_user_id', $user->id));
            });
        }

        $projects = $projectQuery->orderBy('title')->get(['id', 'project_code', 'title']);
        $selectedProjectId = $request->input('project_id');

        $taskQuery = ProjectTask::with(['project:id,project_code,title', 'assignee:id,name', 'milestone:id,title', 'dependsOn:id,task_code,status'])
            ->whereIn('project_id', $projects->pluck('id'));

        if ($selectedProjectId) {
            $taskQuery->where('project_id', $selectedProjectId);
        }

        $tasks = $taskQuery->orderBy('priority')->orderBy('due_date')->get();

        $columns = [
            'todo' => $tasks->where('status', 'todo'),
            'in_progress' => $tasks->where('status', 'in_progress'),
            'in_review' => $tasks->where('status', 'in_review'),
            'completed' => $tasks->where('status', 'completed'),
        ];

        return view('admin.projects.kanban', compact('projects', 'selectedProjectId', 'columns'));
    }

    public function store(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:4000'],
            'milestone_id' => ['nullable', Rule::exists('project_milestones', 'id')->where('project_id', $project->id)],
            'parent_task_id' => ['nullable', Rule::exists('project_tasks', 'id')->where('project_id', $project->id)],
            'depends_on_task_id' => ['nullable', Rule::exists('project_tasks', 'id')->where('project_id', $project->id)],
            'assigned_to_user_id' => ['nullable', Rule::exists('users', 'id')],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'due_date' => ['nullable', 'date'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0', 'max:9999'],
        ]);

        $task = $project->tasks()->create([
            'task_code' => ProjectTask::generateCode(),
            'milestone_id' => $data['milestone_id'] ?? null,
            'parent_task_id' => $data['parent_task_id'] ?? null,
            'depends_on_task_id' => $data['depends_on_task_id'] ?? null,
            'assigned_to_user_id' => $data['assigned_to_user_id'] ?? null,
            'created_by' => $request->user()->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'priority' => $data['priority'],
            'status' => 'todo',
            'due_date' => $data['due_date'] ?? null,
            'estimated_hours' => $data['estimated_hours'] ?? null,
        ]);

        ActivityLog::record('task_created', 'projects', "Created task {$task->task_code}: {$task->title}", $project, ['task_id' => $task->id]);

        return back()->with('success', "Task {$task->task_code} created.");
    }

    public function update(Request $request, ProjectTask $task)
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:4000'],
            'assigned_to_user_id' => ['nullable', Rule::exists('users', 'id')],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'due_date' => ['nullable', 'date'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'actual_hours' => ['nullable', 'numeric', 'min:0', 'max:9999'],
        ]);

        $task->update($data);

        ActivityLog::record('task_updated', 'projects', "Updated task {$task->task_code}", $task->project, ['task_id' => $task->id]);

        return back()->with('success', "Task {$task->task_code} updated.");
    }

    public function updateStatus(Request $request, ProjectTask $task)
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'status' => ['required', Rule::in(['todo', 'in_progress', 'in_review', 'completed'])],
            'actual_hours' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $newStatus = $data['status'];

        if (in_array($newStatus, ['in_progress', 'in_review', 'completed'], true) && $task->isBlockedByDependency()) {
            return back()->with('error', "Task {$task->task_code} is blocked until dependency {$task->dependsOn->task_code} is completed.");
        }

        if ($newStatus === 'completed' && !$request->user()->can('review', $task)) {
            return back()->with('error', 'Only a Project Manager or Admin can approve and mark a task Completed.');
        }

        $updates = ['status' => $newStatus];
        if (array_key_exists('actual_hours', $data) && $data['actual_hours'] !== null) {
            $updates['actual_hours'] = $data['actual_hours'];
        }
        if ($newStatus === 'completed') {
            $updates['reviewed_by'] = $request->user()->id;
            $updates['reviewed_at'] = now();
            $updates['completed_at'] = now();
            if (!empty($data['review_notes'])) {
                $updates['review_notes'] = $data['review_notes'];
            }
        } else {
            $updates['completed_at'] = null;
        }

        $task->update($updates);
        $this->syncProjectProgress($task->project);

        ActivityLog::record('task_status_changed', 'projects', "Moved task {$task->task_code} to {$newStatus}", $task->project, ['task_id' => $task->id, 'status' => $newStatus]);

        return back()->with('success', "Task {$task->task_code} moved to " . str_replace('_', ' ', $newStatus) . '.');
    }

    public function addComment(Request $request, ProjectTask $task)
    {
        $this->authorize('view', $task);

        $data = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
            'is_internal' => ['nullable', 'boolean'],
        ]);

        $task->comments()->create([
            'user_id' => $request->user()->id,
            'comment' => $data['comment'],
            'is_internal' => $request->boolean('is_internal', true),
        ]);

        ActivityLog::record('task_comment_added', 'projects', "Commented on task {$task->task_code}", $task->project, ['task_id' => $task->id]);

        return back()->with('success', 'Comment added.');
    }

    private function syncProjectProgress(Project $project): void
    {
        $total = $project->tasks()->count();
        if ($total === 0) {
            return;
        }
        $done = $project->tasks()->where('status', 'completed')->count();
        $percent = (int) round(($done / $total) * 100);
        $project->update(['progress_percent' => $percent]);
    }
}
