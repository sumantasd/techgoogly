<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\ActivityLog;

class CmsFaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::with('category')->orderBy('sort_order', 'asc')->paginate(15);
        return view('admin.cms.faqs.index', compact('faqs'));
    }

    public function create()
    {
        $categories = FaqCategory::all();
        return view('admin.cms.faqs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'category_id' => 'nullable|exists:faq_categories,id',
            'status' => 'required|in:published,draft',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $faq = Faq::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created FAQ: {$faq->question}",
        ]);

        return redirect()->route('admin.cms.faqs.index')->with('success', 'FAQ created successfully.');
    }

    public function edit(Faq $faq)
    {
        $categories = FaqCategory::all();
        return view('admin.cms.faqs.edit', compact('faq', 'categories'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'category_id' => 'nullable|exists:faq_categories,id',
            'status' => 'required|in:published,draft',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $faq->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated FAQ: {$faq->question}",
        ]);

        return redirect()->route('admin.cms.faqs.index')->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq)
    {
        $q = $faq->question;
        $faq->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted FAQ: {$q}",
        ]);

        return redirect()->route('admin.cms.faqs.index')->with('success', 'FAQ deleted successfully.');
    }
}
