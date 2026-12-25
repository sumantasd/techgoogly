<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsPartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(24);

        return view('admin.cms.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.cms.partners.form', [
            'partner' => new Partner(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:120',
            'relationship_type' => 'required|in:Official Partner,Integration Partner,Technology Ecosystem,Business Ecosystem',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|file|mimes:png,jpg,jpeg,webp,svg|max:4096',
            'badge' => 'nullable|file|mimes:png,jpg,jpeg,webp,svg|max:4096',
            'website_url' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'is_verified' => 'nullable|boolean',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = Str::slug($validated['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $logoPath = $file->storeAs('uploads/cms/partners', $filename, 'public');
        }

        $badgePath = null;
        if ($request->hasFile('badge')) {
            $file = $request->file('badge');
            $filename = Str::slug($validated['name']) . '-badge-' . time() . '.' . $file->getClientOriginalExtension();
            $badgePath = $file->storeAs('uploads/cms/partners/badges', $filename, 'public');
        }

        $partner = Partner::create([
            'name' => $validated['name'],
            'category' => $validated['category'] ?? null,
            'relationship_type' => $validated['relationship_type'],
            'description' => $validated['description'] ?? null,
            'logo_path' => $logoPath,
            'badge_path' => $badgePath,
            'website_url' => $validated['website_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
            'is_verified' => $request->boolean('is_verified', false),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Added Partner: {$partner->name}",
        ]);

        return redirect()->route('admin.cms.partners.index')
            ->with('success', 'Partner added successfully.');
    }

    public function edit(Partner $partner)
    {
        return view('admin.cms.partners.form', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:120',
            'relationship_type' => 'required|in:Official Partner,Integration Partner,Technology Ecosystem,Business Ecosystem',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|file|mimes:png,jpg,jpeg,webp,svg|max:4096',
            'badge' => 'nullable|file|mimes:png,jpg,jpeg,webp,svg|max:4096',
            'website_url' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'is_verified' => 'nullable|boolean',
        ]);

        $logoPath = $partner->logo_path;
        if ($request->hasFile('logo')) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }
            $file = $request->file('logo');
            $filename = Str::slug($validated['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $logoPath = $file->storeAs('uploads/cms/partners', $filename, 'public');
        }

        $badgePath = $partner->badge_path;
        if ($request->hasFile('badge')) {
            if ($badgePath && Storage::disk('public')->exists($badgePath)) {
                Storage::disk('public')->delete($badgePath);
            }
            $file = $request->file('badge');
            $filename = Str::slug($validated['name']) . '-badge-' . time() . '.' . $file->getClientOriginalExtension();
            $badgePath = $file->storeAs('uploads/cms/partners/badges', $filename, 'public');
        }

        $partner->update([
            'name' => $validated['name'],
            'category' => $validated['category'] ?? null,
            'relationship_type' => $validated['relationship_type'],
            'description' => $validated['description'] ?? null,
            'logo_path' => $logoPath,
            'badge_path' => $badgePath,
            'website_url' => $validated['website_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'is_verified' => $request->boolean('is_verified'),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Partner: {$partner->name}",
        ]);

        return redirect()->route('admin.cms.partners.index')
            ->with('success', 'Partner updated successfully.');
    }

    public function toggle(Partner $partner)
    {
        $partner->update(['is_active' => !$partner->is_active]);

        return back()->with('success', 'Partner status updated.');
    }

    public function destroy(Partner $partner)
    {
        if ($partner->logo_path && Storage::disk('public')->exists($partner->logo_path)) {
            Storage::disk('public')->delete($partner->logo_path);
        }
        $name = $partner->name;
        $partner->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Partner: {$name}",
        ]);

        return redirect()->route('admin.cms.partners.index')
            ->with('success', 'Partner deleted.');
    }
}
