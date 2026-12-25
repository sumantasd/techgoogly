<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\JobApplication;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CmsCareerController extends Controller
{
    public function index()
    {
        $jobs = JobListing::withCount('applications')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(20);
        $recentApplicationsCount = JobApplication::count();

        return view('admin.cms.careers.index', compact('jobs', 'recentApplicationsCount'));
    }

    public function create()
    {
        return view('admin.cms.careers.form', [
            'job' => new JobListing(['is_active' => true, 'sort_order' => 0, 'employment_type' => 'Full-time']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'nullable|string|max:120',
            'employment_type' => 'required|string|max:80',
            'work_location' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'responsibilities' => 'nullable|string|max:5000',
            'required_skills' => 'nullable|string|max:2000',
            'experience_requirements' => 'nullable|string|max:255',
            'application_deadline' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $job = JobListing::create(array_merge($validated, [
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]));

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Added Career Opening: {$job->title}",
        ]);

        return redirect()->route('admin.cms.careers.index')
            ->with('success', 'Job listing created successfully.');
    }

    public function edit(JobListing $career)
    {
        return view('admin.cms.careers.form', ['job' => $career]);
    }

    public function update(Request $request, JobListing $career)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'nullable|string|max:120',
            'employment_type' => 'required|string|max:80',
            'work_location' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'responsibilities' => 'nullable|string|max:5000',
            'required_skills' => 'nullable|string|max:2000',
            'experience_requirements' => 'nullable|string|max:255',
            'application_deadline' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $career->update(array_merge($validated, [
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]));

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Career Opening: {$career->title}",
        ]);

        return redirect()->route('admin.cms.careers.index')
            ->with('success', 'Job listing updated successfully.');
    }

    public function toggle(JobListing $career)
    {
        $career->update(['is_active' => !$career->is_active]);

        return back()->with('success', 'Job listing status updated.');
    }

    public function destroy(JobListing $career)
    {
        $title = $career->title;
        $career->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Career Opening: {$title}",
        ]);

        return redirect()->route('admin.cms.careers.index')
            ->with('success', 'Job listing deleted.');
    }

    public function applications()
    {
        $applications = JobApplication::with('jobListing')->latest()->paginate(25);

        return view('admin.cms.careers.applications', compact('applications'));
    }

    public function downloadResume(JobApplication $application)
    {
        abort_unless($application->resume_path && Storage::disk('local')->exists($application->resume_path), 404);

        return Storage::disk('local')->download($application->resume_path);
    }
}
