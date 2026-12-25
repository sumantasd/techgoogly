<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Models\ActivityLog;

class CmsTestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('sort_order', 'asc')->paginate(15);
        return view('admin.cms.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.cms.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'designation' => 'nullable|string',
            'company' => 'nullable|string',
            'testimonial' => 'required|string',
            'rating' => 'integer|min:1|max:5',
            'project' => 'nullable|string',
            'status' => 'required|in:published,draft',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $t = Testimonial::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Testimonial for: {$t->client_name}",
        ]);

        return redirect()->route('admin.cms.testimonials.index')->with('success', 'Testimonial created successfully.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.cms.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'designation' => 'nullable|string',
            'company' => 'nullable|string',
            'testimonial' => 'required|string',
            'rating' => 'integer|min:1|max:5',
            'project' => 'nullable|string',
            'status' => 'required|in:published,draft',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $testimonial->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Testimonial for: {$testimonial->client_name}",
        ]);

        return redirect()->route('admin.cms.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $name = $testimonial->client_name;
        $testimonial->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Testimonial for: {$name}",
        ]);

        return redirect()->route('admin.cms.testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }
}
