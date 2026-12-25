@extends('admin.layouts.app')

@section('title', 'Edit CMS Service')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Edit Service: {{ $service->title }}</h1>
        <a href="{{ route('admin.cms.services.index') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900">← Back to List</a>
    </div>

    <form action="{{ route('admin.cms.services.update', $service) }}" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Service Title *</label>
                <input type="text" name="title" required value="{{ old('title', $service->title) }}" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-violet-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">URL Slug</label>
                <input type="text" name="slug" required value="{{ old('slug', $service->slug) }}" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-violet-500 font-mono">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Category</label>
                <select name="category_id" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $service->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Status</label>
                <select name="status" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none">
                    <option value="published" {{ $service->status === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ $service->status === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ $service->status === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Short Description</label>
            <textarea name="short_description" rows="2" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none">{{ old('short_description', $service->short_description) }}</textarea>
        </div>

        <div>
            <x-media-picker name="featured_image" label="Featured Image" value="{{ old('featured_image', $service->featured_image) }}" />
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Full Detailed Description</label>
            <textarea name="description" rows="5" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none">{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
            <button type="submit" class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition">Update Service</button>
            <a href="{{ route('admin.cms.services.index') }}" class="px-4 py-2.5 text-xs text-slate-600 font-bold hover:text-slate-900">Cancel</a>
        </div>
    </form>
</div>
@endsection
