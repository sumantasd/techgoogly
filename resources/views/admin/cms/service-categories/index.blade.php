@extends('admin.layouts.app')
@section('title', 'Service Categories CMS')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Service Categories</h1>
            <p class="text-xs text-slate-500 mt-1">Categories powering the public Services mega menu.</p>
        </div>
        <a href="{{ route('admin.cms.service-categories.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition shadow-xs">+ Create Category</a>
    </div>

    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold rounded-2xl">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                    <tr>
                        <th class="px-6 py-3.5">Category Name</th>
                        <th class="px-6 py-3.5">Slug</th>
                        <th class="px-6 py-3.5">Services Count</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $cat->name }}</td>
                            <td class="px-6 py-4 font-mono text-slate-500 text-[11px]">{{ $cat->slug }}</td>
                            <td class="px-6 py-4 font-mono text-slate-700 font-bold">{{ $cat->services_count }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.cms.service-categories.edit', $cat) }}" class="text-violet-600 font-bold hover:underline">Edit</a>
                                <form action="{{ route('admin.cms.service-categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('Delete category?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 font-bold hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">No categories found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
