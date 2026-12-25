<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FaqCategory;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class CmsFaqCategoryController extends Controller
{
    public function index()
    {
        $categories = FaqCategory::withCount('faqs')->orderBy('sort_order', 'asc')->paginate(15);
        return view('admin.cms.faq-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.cms.faq-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:faq_categories,slug',
            'sort_order' => 'integer',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $cat = FaqCategory::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created FAQ Category: {$cat->name}",
        ]);

        return redirect()->route('admin.cms.faq-categories.index')->with('success', 'FAQ Category created successfully.');
    }

    public function edit(FaqCategory $faqCategory)
    {
        return view('admin.cms.faq-categories.edit', compact('faqCategory'));
    }

    public function update(Request $request, FaqCategory $faqCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:faq_categories,slug,' . $faqCategory->id,
            'sort_order' => 'integer',
        ]);

        $faqCategory->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated FAQ Category: {$faqCategory->name}",
        ]);

        return redirect()->route('admin.cms.faq-categories.index')->with('success', 'FAQ Category updated successfully.');
    }

    public function destroy(FaqCategory $faqCategory)
    {
        if ($faqCategory->faqs()->count() > 0) {
            return redirect()->back()->with('error', "Cannot delete FAQ category '{$faqCategory->name}' because it contains active FAQs. Reassign FAQs first.");
        }

        $name = $faqCategory->name;
        $faqCategory->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted FAQ Category: {$name}",
        ]);

        return redirect()->route('admin.cms.faq-categories.index')->with('success', 'FAQ Category deleted successfully.');
    }
}
