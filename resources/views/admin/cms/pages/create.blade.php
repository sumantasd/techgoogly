@extends('admin.layouts.app')
@section('title', 'Create Page')
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Create Page</h1>
        <a href="{{ route('admin.cms.pages.index') }}" class="text-xs font-bold text-slate-600">← Back</a>
    </div>

    <form action="{{ route('admin.cms.pages.store') }}" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase mb-1">Page Title *</label>
                <input type="text" name="title" required value="{{ old('title') }}" class="w-full px-3.5 py-2 text-xs border rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase mb-1">Slug</label>
                <input type="text" name="slug" value="{{ old('slug') }}" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase mb-1">Status</label>
            <select name="status" class="w-full px-3.5 py-2 text-xs border rounded-xl">
                <option value="published">Published</option>
                <option value="draft">Draft</option>
                <option value="archived">Archived</option>
            </select>
        </div>
        <div>
            <x-media-picker name="featured_image" label="Featured Image" value="{{ old('featured_image') }}" />
        </div>
        <div>
            <label class="block text-xs font-bold uppercase mb-1">Content</label>
            <textarea name="content" rows="6" class="w-full px-3.5 py-2 text-xs border rounded-xl">{{ old('content') }}</textarea>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-violet-600 text-white text-xs font-bold rounded-xl">Save Page</button>
    </form>
</div>
@endsection
