<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ClientLogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsClientLogoController extends Controller
{
    public function index()
    {
        $clientLogos = ClientLogo::orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(24);

        return view('admin.cms.client-logos.index', compact('clientLogos'));
    }

    public function create()
    {
        return view('admin.cms.client-logos.form', ['clientLogo' => new ClientLogo(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|file|mimes:png,jpg,jpeg,webp,svg|max:4096',
            'website_url' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $file = $request->file('logo');
        $filename = Str::slug($validated['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('uploads/cms/client-logos', $filename, 'public');

        $logo = ClientLogo::create([
            'name' => $validated['name'],
            'logo_path' => $path,
            'website_url' => $validated['website_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Added Client Logo: {$logo->name}",
        ]);

        return redirect()->route('admin.cms.client-logos.index')
            ->with('success', 'Client logo added successfully.');
    }

    public function edit(ClientLogo $clientLogo)
    {
        return view('admin.cms.client-logos.form', compact('clientLogo'));
    }

    public function update(Request $request, ClientLogo $clientLogo)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|file|mimes:png,jpg,jpeg,webp,svg|max:4096',
            'website_url' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $logoPath = $clientLogo->logo_path;

        if ($request->hasFile('logo')) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }
            $file = $request->file('logo');
            $filename = Str::slug($validated['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $logoPath = $file->storeAs('uploads/cms/client-logos', $filename, 'public');
        }

        $clientLogo->update([
            'name' => $validated['name'],
            'logo_path' => $logoPath,
            'website_url' => $validated['website_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Client Logo: {$clientLogo->name}",
        ]);

        return redirect()->route('admin.cms.client-logos.index')
            ->with('success', 'Client logo updated successfully.');
    }

    public function toggle(ClientLogo $clientLogo)
    {
        $clientLogo->update(['is_active' => !$clientLogo->is_active]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => ($clientLogo->is_active ? 'Enabled' : 'Disabled') . " Client Logo: {$clientLogo->name}",
        ]);

        return redirect()->route('admin.cms.client-logos.index')
            ->with('success', 'Client logo visibility updated.');
    }

    public function destroy(ClientLogo $clientLogo)
    {
        $name = $clientLogo->name;
        if ($clientLogo->logo_path && Storage::disk('public')->exists($clientLogo->logo_path)) {
            Storage::disk('public')->delete($clientLogo->logo_path);
        }
        $clientLogo->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Client Logo: {$name}",
        ]);

        return redirect()->route('admin.cms.client-logos.index')
            ->with('success', 'Client logo deleted successfully.');
    }
}
