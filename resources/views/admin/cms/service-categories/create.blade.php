@extends('admin.layouts.app')
@section('title', 'Create Service Category')
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Create Service Category</h1>
        <a href="{{ route('admin.cms.service-categories.index') }}" class="text-xs font-bold text-slate-600">← Back</a>
    </div>

    <form action="{{ route('admin.cms.service-categories.store') }}" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase mb-1">Category Name *</label>
                <input type="text" name="name" required value="{{ old('name') }}" class="w-full px-3.5 py-2 text-xs border rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase mb-1">Slug</label>
                <input type="text" name="slug" value="{{ old('slug') }}" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full px-3.5 py-2 text-xs border rounded-xl">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-violet-600 text-white text-xs font-bold rounded-xl">Save Category</button>
    </form>
</div>
@endsection
