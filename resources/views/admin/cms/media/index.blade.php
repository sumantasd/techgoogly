@extends('admin.layouts.app')
@section('title', 'Media Library')
@section('content')
<div class="space-y-6" x-data="{
    uploadOpen: false,
    editOpen: false,
    editMedia: null,
    
    openEdit(media) {
        this.editMedia = Object.assign({}, media);
        this.editOpen = true;
    }
}">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Central Media Library</h1>
            <p class="text-xs text-slate-500 mt-1">Upload once, reuse anywhere across Header, Footer, Services, Blog, Portfolio &amp; Pages.</p>
        </div>
        <button type="button" @click="uploadOpen = true" class="inline-flex items-center gap-2 px-4 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition shadow-xs">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>+ Upload Media</span>
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-2xl">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold rounded-2xl">{{ session('error') }}</div>
    @endif

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.cms.media.index') }}" method="GET" class="flex items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or alt text..." class="px-3.5 py-2 text-xs border rounded-xl w-full sm:w-64 font-mono">
            <select name="type" onchange="this.form.submit()" class="px-3 py-2 text-xs border rounded-xl">
                <option value="">All Types</option>
                <option value="image" {{ request('type') === 'image' ? 'selected' : '' }}>Raster Images</option>
                <option value="svg" {{ request('type') === 'svg' ? 'selected' : '' }}>Vectors (SVG)</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Search</button>
        </form>
        <span class="text-xs text-slate-500 font-mono">Total Files: {{ $mediaItems->total() }}</span>
    </div>

    <!-- Media Visual Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse($mediaItems as $media)
            <div class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:border-violet-300 hover:shadow-md transition flex flex-col justify-between">
                <div class="aspect-square bg-slate-50 overflow-hidden relative flex items-center justify-center border-b border-slate-100">
                    @if(str_contains($media->mime_type, 'image') || str_contains($media->mime_type, 'svg'))
                        <img src="{{ asset('storage/' . $media->path) }}" alt="{{ $media->alt_text }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <span class="text-xs font-mono uppercase text-slate-500">{{ pathinfo($media->file_name, PATHINFO_EXTENSION) }}</span>
                    @endif
                    <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                        <button type="button" @click="openEdit({{ json_encode($media) }})" class="p-2 bg-white text-slate-800 rounded-lg hover:bg-violet-600 hover:text-white transition" title="Edit Metadata">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 012.828 0L20.586 7a2 2 0 010 2.828l-8.586 8.586z"/></svg>
                        </button>
                        <form action="{{ route('admin.cms.media.destroy', $media) }}" method="POST" class="inline" onsubmit="return confirm('Delete this media file?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition" title="Delete">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="p-3">
                    <p class="text-xs font-bold text-slate-900 truncate" title="{{ $media->name }}">{{ $media->name }}</p>
                    <div class="flex items-center justify-between mt-1 text-[10px] font-mono text-slate-400">
                        <span>{{ round($media->size / 1024, 1) }} KB</span>
                        <span>{{ $media->created_at->format('M d') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-xs text-slate-400 bg-white rounded-2xl border border-slate-200">
                No media files uploaded yet. Click "+ Upload Media" above!
            </div>
        @endforelse
    </div>

    <div class="pt-4">
        {{ $mediaItems->links() }}
    </div>

    <!-- Upload Modal -->
    <div x-show="uploadOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-lg w-full p-6 space-y-4" @click.outside="uploadOpen = false">
            <div class="flex items-center justify-between border-b pb-3">
                <h3 class="text-base font-bold text-slate-900">Upload Media File</h3>
                <button type="button" @click="uploadOpen = false" class="text-slate-400 text-lg font-bold">&times;</button>
            </div>
            <form action="{{ route('admin.cms.media.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">File *</label>
                    <input type="file" name="file" required accept="image/*,.svg" class="w-full text-xs border p-2 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Alt Text</label>
                    <input type="text" name="alt_text" placeholder="Description for accessibility..." class="w-full px-3.5 py-2 text-xs border rounded-xl">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="uploadOpen = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-violet-600 text-white text-xs font-bold rounded-xl">Upload File</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Metadata Modal -->
    <div x-show="editOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-md w-full p-6 space-y-4" @click.outside="editOpen = false">
            <div class="flex items-center justify-between border-b pb-3">
                <h3 class="text-base font-bold text-slate-900">Edit Media Metadata</h3>
                <button type="button" @click="editOpen = false" class="text-slate-400 text-lg font-bold">&times;</button>
            </div>
            <form :action="'{{ url('admin/cms/media') }}/' + (editMedia ? editMedia.id : '')" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Media Name *</label>
                    <input type="text" name="name" x-model="editMedia.name" required class="w-full px-3.5 py-2 text-xs border rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Alt Text</label>
                    <input type="text" name="alt_text" x-model="editMedia.alt_text" class="w-full px-3.5 py-2 text-xs border rounded-xl">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editOpen = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-violet-600 text-white text-xs font-bold rounded-xl">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
