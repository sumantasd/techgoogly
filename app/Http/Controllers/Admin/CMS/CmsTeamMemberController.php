<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsTeamMemberController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(24);

        return view('admin.cms.team-members.index', compact('teamMembers'));
    }

    public function create()
    {
        return view('admin.cms.team-members.form', [
            'teamMember' => new TeamMember(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'linkedin_url' => 'nullable|url|max:500',
            'facebook_url' => 'nullable|url|max:500',
            'instagram_url' => 'nullable|url|max:500',
            'x_url' => 'nullable|url|max:500',
            'social_url' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = Str::slug($validated['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $photoPath = $file->storeAs('uploads/cms/team-members', $filename, 'public');
        }

        $member = TeamMember::create([
            'name' => $validated['name'],
            'designation' => $validated['designation'],
            'bio' => $validated['bio'] ?? null,
            'photo_path' => $photoPath,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'facebook_url' => $validated['facebook_url'] ?? null,
            'instagram_url' => $validated['instagram_url'] ?? null,
            'x_url' => $validated['x_url'] ?? null,
            'social_url' => $validated['social_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Added Team Member: {$member->name}",
        ]);

        return redirect()->route('admin.cms.team-members.index')
            ->with('success', 'Team member added successfully.');
    }

    public function edit(TeamMember $teamMember)
    {
        return view('admin.cms.team-members.form', compact('teamMember'));
    }

    public function update(Request $request, TeamMember $teamMember)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'linkedin_url' => 'nullable|url|max:500',
            'facebook_url' => 'nullable|url|max:500',
            'instagram_url' => 'nullable|url|max:500',
            'x_url' => 'nullable|url|max:500',
            'social_url' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $photoPath = $teamMember->photo_path;

        if ($request->hasFile('photo')) {
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $file = $request->file('photo');
            $filename = Str::slug($validated['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $photoPath = $file->storeAs('uploads/cms/team-members', $filename, 'public');
        }

        $teamMember->update([
            'name' => $validated['name'],
            'designation' => $validated['designation'],
            'bio' => $validated['bio'] ?? null,
            'photo_path' => $photoPath,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'facebook_url' => $validated['facebook_url'] ?? null,
            'instagram_url' => $validated['instagram_url'] ?? null,
            'x_url' => $validated['x_url'] ?? null,
            'social_url' => $validated['social_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Team Member: {$teamMember->name}",
        ]);

        return redirect()->route('admin.cms.team-members.index')
            ->with('success', 'Team member updated successfully.');
    }

    public function toggle(TeamMember $teamMember)
    {
        $teamMember->update(['is_active' => !$teamMember->is_active]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => ($teamMember->is_active ? 'Enabled' : 'Disabled') . " Team Member: {$teamMember->name}",
        ]);

        return back()->with('success', 'Team member status updated.');
    }

    public function destroy(TeamMember $teamMember)
    {
        if ($teamMember->photo_path && Storage::disk('public')->exists($teamMember->photo_path)) {
            Storage::disk('public')->delete($teamMember->photo_path);
        }

        $name = $teamMember->name;
        $teamMember->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Team Member: {$name}",
        ]);

        return redirect()->route('admin.cms.team-members.index')
            ->with('success', 'Team member deleted successfully.');
    }
}
