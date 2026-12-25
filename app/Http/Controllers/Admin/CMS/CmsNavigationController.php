<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NavigationItem;
use App\Models\ActivityLog;

class CmsNavigationController extends Controller
{
    public function index()
    {
        $items = NavigationItem::with('children')->whereNull('parent_id')->orderBy('sort_order', 'asc')->get();
        return view('admin.cms.navigation.index', compact('items'));
    }

    public function create()
    {
        $parents = NavigationItem::whereNull('parent_id')->get();
        return view('admin.cms.navigation.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'nullable|string',
            'route_name' => 'nullable|string',
            'menu_location' => 'required|string',
            'parent_id' => 'nullable|exists:navigation_items,id',
            'sort_order' => 'integer',
            'status' => 'required|in:published,draft',
        ]);

        $item = NavigationItem::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Navigation Item: {$item->label}",
        ]);

        return redirect()->route('admin.cms.navigation.index')->with('success', 'Navigation item created successfully.');
    }

    public function edit(NavigationItem $navigation)
    {
        $parents = NavigationItem::whereNull('parent_id')->where('id', '!=', $navigation->id)->get();
        return view('admin.cms.navigation.edit', compact('navigation', 'parents'));
    }

    public function update(Request $request, NavigationItem $navigation)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'nullable|string',
            'route_name' => 'nullable|string',
            'menu_location' => 'required|string',
            'parent_id' => 'nullable|exists:navigation_items,id',
            'sort_order' => 'integer',
            'status' => 'required|in:published,draft',
        ]);

        $navigation->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Navigation Item: {$navigation->label}",
        ]);

        return redirect()->route('admin.cms.navigation.index')->with('success', 'Navigation item updated successfully.');
    }

    public function destroy(NavigationItem $navigation)
    {
        $label = $navigation->label;
        $navigation->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Navigation Item: {$label}",
        ]);

        return redirect()->route('admin.cms.navigation.index')->with('success', 'Navigation item deleted successfully.');
    }
}
