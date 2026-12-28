<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\ProjectMilestone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminProjectMilestoneController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'deliverables' => ['nullable', 'string', 'max:3000'],
            'due_date' => ['nullable', 'date'],
            'completion_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'in_progress', 'completed', 'delayed'])],
            'is_client_visible' => ['nullable', 'boolean'],
        ]);

        $status = $data['status'] ?? 'pending';
        $milestone = $project->milestones()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'deliverables' => $data['deliverables'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'completion_percent' => $status === 'completed' ? 100 : ($data['completion_percent'] ?? 0),
            'status' => $status,
            'is_client_visible' => $request->boolean('is_client_visible', true),
            'completed_at' => $status === 'completed' ? now() : null,
            'created_by' => $request->user()->id,
        ]);

        ActivityLog::record('milestone_created', 'projects', "Added milestone '{$milestone->title}' to {$project->project_code}", $project);

        return back()->with('success', "Milestone '{$milestone->title}' added.");
    }

    public function update(Request $request, ProjectMilestone $milestone)
    {
        $this->authorize('update', $milestone->project);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'deliverables' => ['nullable', 'string', 'max:3000'],
            'due_date' => ['nullable', 'date'],
            'completion_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed', 'delayed'])],
            'is_client_visible' => ['nullable', 'boolean'],
        ]);

        $prevStatus = $milestone->status;
        $milestone->update([
            'title' => $data['title'],
            'deliverables' => $data['deliverables'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'completion_percent' => $data['status'] === 'completed' ? 100 : $data['completion_percent'],
            'status' => $data['status'],
            'is_client_visible' => $request->boolean('is_client_visible'),
            'completed_at' => $data['status'] === 'completed' ? ($milestone->completed_at ?? now()) : null,
        ]);

        ActivityLog::record('milestone_updated', 'projects', "Updated milestone '{$milestone->title}'", $milestone->project);

        if ($data['status'] === 'completed' && $prevStatus !== 'completed') {
            $milestone->project->loadMissing('customer');
            if ($milestone->project->customer?->email) {
                app(\App\Services\Email\TransactionalEmailService::class)->queueEventEmail(
                    'milestone_completed',
                    $milestone->project->customer->email,
                    $milestone->project->customer->contact_name ?: ($milestone->project->customer->company_name ?? 'Customer'),
                    [
                        'milestone_title' => $milestone->title,
                        'project_title' => $milestone->project->title,
                        'cta_text' => 'View Project',
                        'cta_url' => route('client.projects.show', $milestone->project),
                    ],
                    'milestone-completed:' . $milestone->id,
                    $milestone
                );
            }
        }

        return back()->with('success', "Milestone '{$milestone->title}' updated.");
    }

    public function destroy(ProjectMilestone $milestone)
    {
        $this->authorize('update', $milestone->project);
        $title = $milestone->title;
        $project = $milestone->project;
        $milestone->delete();

        ActivityLog::record('milestone_deleted', 'projects', "Removed milestone '{$title}'", $project);

        return back()->with('success', "Milestone '{$title}' removed.");
    }
}
