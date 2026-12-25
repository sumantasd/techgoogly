<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\SuccessStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsSuccessStoryController extends Controller
{
    public function index()
    {
        $stories = SuccessStory::orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('admin.cms.success-stories.index', compact('stories'));
    }

    public function create()
    {
        return view('admin.cms.success-stories.form', [
            'story' => new SuccessStory(['status' => 'published', 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateStory($request);
        $data = $this->prepareData($request, $validated);

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        $story = SuccessStory::create($data);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => "Created Success Story: {$story->title}",
        ]);

        return redirect()->route('admin.cms.success-stories.index')
            ->with('success', 'Success story created successfully.');
    }

    public function edit(SuccessStory $successStory)
    {
        return view('admin.cms.success-stories.form', ['story' => $successStory]);
    }

    public function update(Request $request, SuccessStory $successStory)
    {
        $validated = $this->validateStory($request, $successStory->id);
        $data = $this->prepareData($request, $validated, $successStory);

        if ($data['status'] === 'published' && !$successStory->published_at) {
            $data['published_at'] = now();
        }

        $successStory->update($data);
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => "Updated Success Story: {$successStory->title}",
        ]);

        return redirect()->route('admin.cms.success-stories.index')
            ->with('success', 'Success story updated successfully.');
    }

    public function toggleStatus(SuccessStory $successStory)
    {
        $nextStatus = $successStory->status === 'published' ? 'draft' : 'published';
        $successStory->update([
            'status' => $nextStatus,
            'published_at' => $nextStatus === 'published' ? ($successStory->published_at ?? now()) : $successStory->published_at,
        ]);
        Cache::flush();

        return redirect()->route('admin.cms.success-stories.index')
            ->with('success', "Success story status changed to {$nextStatus}.");
    }

    public function destroy(SuccessStory $successStory)
    {
        $title = $successStory->title;
        if ($successStory->cover_image && !Str::startsWith($successStory->cover_image, ['http://', 'https://', '/']) && Storage::disk('public')->exists($successStory->cover_image)) {
            Storage::disk('public')->delete($successStory->cover_image);
        }
        $successStory->delete();
        Cache::flush();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => "Deleted Success Story: {$title}",
        ]);

        return redirect()->route('admin.cms.success-stories.index')
            ->with('success', 'Success story deleted successfully.');
    }

    private function validateStory(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:success_stories,slug' . ($ignoreId ? ",{$ignoreId}" : ''),
            'client_name' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'cover_image_file' => 'nullable|file|mimes:png,jpg,jpeg,webp|max:4096',
            'cover_image' => 'nullable|string|max:500',
            'cover_image_alt' => 'nullable|string|max:255',
            'hero_focal_position' => 'nullable|string|max:40',
            'remove_cover_image' => 'nullable|boolean',
            'short_intro' => 'nullable|string',
            'business_background' => 'nullable|string',
            'initial_challenges' => 'nullable|string',
            'technology_strategy' => 'nullable|string',
            'solution_delivered' => 'nullable|string',
            'implementation_highlights_text' => 'nullable|string',
            'verified_results_text' => 'nullable|string',
            'testimonial_quote' => 'nullable|string',
            'testimonial_author' => 'nullable|string|max:255',
            'testimonial_designation' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,published,archived',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
        ]);
    }

    private function prepareData(Request $request, array $validated, ?SuccessStory $existing = null): array
    {
        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $coverPath = $validated['cover_image'] ?? $existing?->cover_image;

        if ($request->boolean('remove_cover_image')) {
            if ($existing?->cover_image && !Str::startsWith($existing->cover_image, ['http://', 'https://', '/']) && Storage::disk('public')->exists($existing->cover_image)) {
                Storage::disk('public')->delete($existing->cover_image);
            }
            $coverPath = null;
        }

        if ($request->hasFile('cover_image_file')) {
            if ($existing?->cover_image && !Str::startsWith($existing->cover_image, ['http://', 'https://', '/']) && Storage::disk('public')->exists($existing->cover_image)) {
                Storage::disk('public')->delete($existing->cover_image);
            }
            $file = $request->file('cover_image_file');
            $filename = $slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $coverPath = $file->storeAs('uploads/cms/success-stories', $filename, 'public');
        }

        $highlights = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($validated['implementation_highlights_text'] ?? '')))));
        $results = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($validated['verified_results_text'] ?? '')))));

        return [
            'title' => $validated['title'],
            'slug' => $slug,
            'client_name' => $validated['client_name'] ?? null,
            'industry' => $validated['industry'] ?? null,
            'cover_image' => $coverPath,
            'cover_image_alt' => $validated['cover_image_alt'] ?? null,
            'hero_focal_position' => $validated['hero_focal_position'] ?? 'object-center',
            'short_intro' => $validated['short_intro'] ?? null,
            'business_background' => $validated['business_background'] ?? null,
            'initial_challenges' => $validated['initial_challenges'] ?? null,
            'technology_strategy' => $validated['technology_strategy'] ?? null,
            'solution_delivered' => $validated['solution_delivered'] ?? null,
            'implementation_highlights' => $highlights,
            'verified_results' => $results,
            'testimonial_quote' => $validated['testimonial_quote'] ?? null,
            'testimonial_author' => $validated['testimonial_author'] ?? null,
            'testimonial_designation' => $validated['testimonial_designation'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
            'seo_title' => $validated['seo_title'] ?? null,
            'seo_description' => $validated['seo_description'] ?? null,
        ];
    }
}
