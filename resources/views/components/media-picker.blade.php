@props([
    'name' => 'image',
    'label' => 'Select Image',
    'value' => '',
    'id' => null,
])

@php
    $elementId = $id ?? 'media_picker_' . Str::slug($name) . '_' . Str::random(5);
    $initialPath = old($name, $value);
    $initialUrl = $initialPath ? (str_starts_with($initialPath, 'http') ? $initialPath : asset('storage/' . $initialPath)) : null;
@endphp

<div x-data="{
    open: false,
    selectedPath: '{{ $initialPath }}',
    selectedUrl: '{{ $initialUrl }}',
    items: [],
    loading: false,
    search: '',
    uploading: false,
    activeTab: 'library',
    
    init() {
        this.$watch('open', value => {
            if (value && this.items.length === 0) {
                this.fetchMedia();
            }
        });
    },

    fetchMedia() {
        this.loading = true;
        fetch('{{ route('admin.cms.media.api') }}?search=' + encodeURIComponent(this.search))
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.items = data.items;
                }
                this.loading = false;
            })
            .catch(() => { this.loading = false; });
    },

    selectMedia(item) {
        this.selectedPath = item.path;
        this.selectedUrl = item.url;
        this.open = false;
    },

    clearSelection() {
        this.selectedPath = '';
        this.selectedUrl = '';
    },

    uploadFile(event) {
        const file = event.target.files ? event.target.files[0] : (event.dataTransfer ? event.dataTransfer.files[0] : null);
        if (!file) return;

        this.uploading = true;
        const formData = new FormData();
        formData.append('file', file);
        formData.append('_token', '{{ csrf_token() }}');

        fetch('{{ route('admin.cms.media.store') }}', {
            method: 'POST',
            body: formData,
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            this.uploading = false;
            if (data.success) {
                this.items.unshift(data.media);
                this.selectMedia(data.media);
                this.activeTab = 'library';
            } else {
                alert(data.error || 'Upload failed');
            }
        })
        .catch(err => {
            this.uploading = false;
            alert('Upload error');
        });
    }
}" class="space-y-2">

    @if($label)
        <label class="block text-xs font-bold uppercase text-slate-700">{{ $label }}</label>
    @endif

    <input type="hidden" name="{{ $name }}" :value="selectedPath" id="{{ $elementId }}">

    <!-- Preview & Action Container -->
    <div class="flex items-center gap-4 bg-slate-50 p-3 rounded-2xl border border-slate-200 shadow-xs">
        <template x-if="selectedUrl">
            <div class="relative group w-16 h-16 rounded-xl overflow-hidden bg-white border border-slate-200 shrink-0 shadow-xs">
                <img :src="selectedUrl" alt="Selected Media" class="w-full h-full object-cover">
                <button type="button" @click="clearSelection()" class="absolute inset-0 bg-slate-900/60 text-white opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-xs font-bold">
                    Remove
                </button>
            </div>
        </template>
        <template x-if="!selectedUrl">
            <div class="w-16 h-16 rounded-xl bg-slate-200/70 border border-slate-300 border-dashed shrink-0 flex items-center justify-center text-slate-400">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </template>

        <div class="space-y-1">
            <button type="button" @click="open = true" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-300 hover:border-violet-400 text-slate-700 hover:text-violet-700 text-xs font-bold rounded-xl transition shadow-xs">
                <svg class="w-4 h-4 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Select from Media Library</span>
            </button>
            <p x-show="selectedPath" class="text-[10px] font-mono text-slate-400 truncate max-w-xs" x-text="selectedPath"></p>
        </div>
    </div>

    <!-- Media Picker Modal -->
    <div x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 sm:p-6 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-4xl w-full overflow-hidden flex flex-col max-h-[85vh]" @click.outside="open = false">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-4">
                    <h3 class="text-base font-bold text-slate-900">Select Media</h3>
                    <div class="flex items-center gap-1 bg-slate-200/80 p-1 rounded-xl">
                        <button type="button" @click="activeTab = 'library'" :class="activeTab === 'library' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-3 py-1 text-xs rounded-lg transition">
                            Media Library
                        </button>
                        <button type="button" @click="activeTab = 'upload'" :class="activeTab === 'upload' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-3 py-1 text-xs rounded-lg transition">
                            Upload New
                        </button>
                    </div>
                </div>
                <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>

            <!-- Modal Content -->
            <div class="p-6 overflow-y-auto flex-1">
                
                <!-- TAB 1: MEDIA LIBRARY -->
                <div x-show="activeTab === 'library'" class="space-y-4">
                    <div class="flex items-center justify-between gap-4">
                        <input type="text" x-model="search" @input.debounce.300ms="fetchMedia()" placeholder="Search media by filename or alt text..." class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                    </div>

                    <div x-show="loading" class="py-12 text-center text-xs text-slate-400 font-mono">Loading media library...</div>

                    <div x-show="!loading && items.length === 0" class="py-12 text-center text-xs text-slate-400">No media files found. Upload one to get started!</div>

                    <div x-show="!loading && items.length > 0" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                        <template x-for="item in items" :key="item.id">
                            <div @click="selectMedia(item)" :class="selectedPath === item.path ? 'ring-2 ring-violet-600 border-violet-600' : 'hover:border-slate-400'" class="group relative rounded-xl border border-slate-200 overflow-hidden bg-slate-50 cursor-pointer transition shadow-xs">
                                <div class="aspect-square w-full overflow-hidden bg-slate-100 flex items-center justify-center">
                                    <template x-if="item.mime_type.includes('image') || item.mime_type.includes('svg')">
                                        <img :src="item.url" :alt="item.alt_text" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    </template>
                                    <template x-if="!item.mime_type.includes('image') && !item.mime_type.includes('svg')">
                                        <span class="text-[10px] font-mono uppercase text-slate-500" x-text="item.mime_type.split('/')[1] || 'File'"></span>
                                    </template>
                                </div>
                                <div class="p-1.5 bg-white border-t border-slate-100">
                                    <p class="text-[10px] font-mono text-slate-700 truncate" x-text="item.name"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- TAB 2: UPLOAD NEW -->
                <div x-show="activeTab === 'upload'" class="py-8 space-y-4">
                    <div @dragover.prevent @drop.prevent="uploadFile($event)" class="border-2 border-dashed border-slate-300 hover:border-violet-400 rounded-3xl p-8 text-center bg-slate-50 hover:bg-violet-50/30 transition">
                        <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        <p class="text-xs font-bold text-slate-700">Drag &amp; drop your image file here</p>
                        <p class="text-[11px] text-slate-400 mt-1">Supports JPG, PNG, WEBP, SVG, GIF (Max 10MB)</p>
                        
                        <div class="mt-4">
                            <label class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl cursor-pointer transition shadow-xs inline-block">
                                <span>Browse Files</span>
                                <input type="file" @change="uploadFile($event)" accept="image/*,.svg" class="hidden">
                            </label>
                        </div>
                    </div>

                    <div x-show="uploading" class="text-center text-xs font-mono text-violet-700 animate-pulse">Uploading file to Media Library...</div>
                </div>

            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                <span>Select an item from the library to populate form.</span>
                <button type="button" @click="open = false" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold rounded-xl transition">Cancel</button>
            </div>

        </div>
    </div>

</div>
