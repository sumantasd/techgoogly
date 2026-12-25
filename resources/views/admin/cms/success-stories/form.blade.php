@extends('admin.layouts.app')
@section('title', $story->exists ? 'Edit Success Story' : 'Add Success Story')
@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ $story->exists ? 'Edit Success Story' : 'Add Success Story' }}</h1>
            <p class="text-xs text-slate-500 mt-1">Manage customer transformation storytelling, verified results, and approved testimonials.</p>
        </div>
        <a href="{{ route('admin.cms.success-stories.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Back</a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ $story->exists ? route('admin.cms.success-stories.update', $story) : route('admin.cms.success-stories.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6">
        @csrf
        @if($story->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Story Title *</label>
                <input type="text" name="title" value="{{ old('title', $story->title) }}" required class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Slug (Optional)</label>
                <input type="text" name="slug" value="{{ old('slug', $story->slug) }}" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl font-mono">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Client / Company Name</label>
                <input type="text" name="client_name" value="{{ old('client_name', $story->client_name) }}" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Industry</label>
                <input type="text" name="industry" value="{{ old('industry', $story->industry) }}" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Hero / Cover Image Settings</div>
            @if($story->cover_url)
                <div class="flex items-center gap-4">
                    <img src="{{ $story->cover_url }}" alt="{{ $story->cover_image_alt ?: $story->title }}" class="w-32 h-20 rounded-xl object-cover border border-slate-200">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-rose-600 cursor-pointer">
                        <input type="checkbox" name="remove_cover_image" value="1" class="w-4 h-4 rounded">
                        <span>Remove Cover Image</span>
                    </label>
                </div>
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Upload Cover Image</label>
                    <input type="file" name="cover_image_file" accept=".png,.jpg,.jpeg,.webp" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-violet-50 file:text-violet-700">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Or Cover Image URL / Path</label>
                    <input type="text" name="cover_image" value="{{ old('cover_image', $story->cover_image) }}" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl font-mono bg-white">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Hero Image Alt Text (SEO)</label>
                    <input type="text" name="cover_image_alt" value="{{ old('cover_image_alt', $story->cover_image_alt) }}" placeholder="Descriptive alt text for the story hero image" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Hero Focal Position</label>
                    <select name="hero_focal_position" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white">
                        @foreach(['object-center' => 'Center', 'object-top' => 'Top', 'object-bottom' => 'Bottom', 'object-left' => 'Left', 'object-right' => 'Right'] as $posVal => $posLabel)
                            <option value="{{ $posVal }}" {{ old('hero_focal_position', $story->hero_focal_position ?? 'object-center') === $posVal ? 'selected' : '' }}>{{ $posLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Short Introduction</label>
            <textarea name="short_intro" rows="2" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">{{ old('short_intro', $story->short_intro) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Business Background</label>
                <textarea name="business_background" rows="3" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">{{ old('business_background', $story->business_background) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Initial Challenges</label>
                <textarea name="initial_challenges" rows="3" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">{{ old('initial_challenges', $story->initial_challenges) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Technology Strategy</label>
                <textarea name="technology_strategy" rows="3" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">{{ old('technology_strategy', $story->technology_strategy) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Solution Delivered</label>
                <textarea name="solution_delivered" rows="3" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">{{ old('solution_delivered', $story->solution_delivered) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Implementation Highlights (one per line)</label>
                <textarea name="implementation_highlights_text" rows="4" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">{{ old('implementation_highlights_text', is_array($story->implementation_highlights) ? implode("\n", $story->implementation_highlights) : '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Verified Results / Outcomes (one per line)</label>
                <textarea name="verified_results_text" rows="4" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">{{ old('verified_results_text', is_array($story->verified_results) ? implode("\n", $story->verified_results) : '') }}</textarea>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Approved Customer Testimonial (Optional)</div>
            <textarea name="testimonial_quote" rows="2" placeholder="Approved client quote..." class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white">{{ old('testimonial_quote', $story->testimonial_quote) }}</textarea>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" name="testimonial_author" value="{{ old('testimonial_author', $story->testimonial_author) }}" placeholder="Representative Name" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white">
                <input type="text" name="testimonial_designation" value="{{ old('testimonial_designation', $story->testimonial_designation) }}" placeholder="Designation" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Display Order</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $story->sort_order ?? 0) }}" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Status</label>
                <select name="status" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">
                    <option value="published" {{ old('status', $story->status) === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $story->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ old('status', $story->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">SEO Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $story->seo_title) }}" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">SEO Description</label>
                <input type="text" name="seo_description" value="{{ old('seo_description', $story->seo_description) }}" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl">
            </div>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold transition shadow-xs">
            {{ $story->exists ? 'Save Success Story' : 'Publish Success Story' }}
        </button>
    </form>
</div>
@endsection
