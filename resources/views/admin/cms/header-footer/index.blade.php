@extends('admin.layouts.app')
@section('title', 'Header & Footer CMS Management')
@section('content')
<div class="space-y-8" x-data="{
    tab: 'footer_menu',
    showColumnModal: false,
    columnForm: { id: null, label: '', sort_order: 10, status: 'published', action: '{{ route('admin.cms.header-footer.store-column') }}', method: 'POST' },
    showItemModal: false,
    itemForm: {
        id: null,
        parent_id: '',
        label: '',
        link_type: 'internal_route',
        linkable_type: '',
        linkable_id: '',
        url: '',
        route_name: '',
        target: '_self',
        sort_order: 10,
        status: 'published',
        action: '{{ route('admin.cms.header-footer.store-item') }}',
        method: 'POST'
    },
    openAddColumn() {
        this.columnForm = { id: null, label: '', sort_order: 10, status: 'published', action: '{{ route('admin.cms.header-footer.store-column') }}', method: 'POST' };
        this.showColumnModal = true;
    },
    openEditColumn(col) {
        this.columnForm = {
            id: col.id,
            label: col.label,
            sort_order: col.sort_order,
            status: col.status,
            action: '{{ url('admin/cms/header-footer/footer-column') }}/' + col.id,
            method: 'PUT'
        };
        this.showColumnModal = true;
    },
    openAddItem(columnId) {
        this.itemForm = {
            id: null,
            parent_id: columnId,
            label: '',
            link_type: 'internal_route',
            linkable_type: '',
            linkable_id: '',
            url: '',
            route_name: '',
            target: '_self',
            sort_order: 10,
            status: 'published',
            action: '{{ route('admin.cms.header-footer.store-item') }}',
            method: 'POST'
        };
        this.showItemModal = true;
    },
    openEditItem(item) {
        this.itemForm = {
            id: item.id,
            parent_id: item.parent_id,
            label: item.label,
            link_type: item.link_type || 'internal_route',
            linkable_type: item.linkable_type || '',
            linkable_id: item.linkable_id || '',
            url: item.url || '',
            route_name: item.route_name || '',
            target: item.target || '_self',
            sort_order: item.sort_order || 10,
            status: item.status || 'published',
            action: '{{ url('admin/cms/header-footer/footer-item') }}/' + item.id,
            method: 'PUT'
        };
        this.showItemModal = true;
    },
    onLinkTypeChange() {
        if (this.itemForm.link_type === 'service') this.itemForm.linkable_type = 'App\\Models\\Service';
        else if (this.itemForm.link_type === 'ai_solution') this.itemForm.linkable_type = 'App\\Models\\AiSolution';
        else if (this.itemForm.link_type === 'solution') this.itemForm.linkable_type = 'App\\Models\\Solution';
        else if (this.itemForm.link_type === 'industry') this.itemForm.linkable_type = 'App\\Models\\Industry';
        else if (this.itemForm.link_type === 'cms_page') this.itemForm.linkable_type = 'App\\Models\\Page';
        else if (this.itemForm.link_type === 'blog') this.itemForm.linkable_type = 'App\\Models\\BlogPost';
        else if (this.itemForm.link_type === 'portfolio') this.itemForm.linkable_type = 'App\\Models\\PortfolioProject';
        else if (this.itemForm.link_type === 'pricing') this.itemForm.linkable_type = 'App\\Models\\PricingPlan';
        else if (this.itemForm.link_type === 'faq') this.itemForm.linkable_type = 'App\\Models\\Faq';
        else { this.itemForm.linkable_type = ''; this.itemForm.linkable_id = ''; }
    }
}">

    <!-- Header / Title Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Header, Footer &amp; Navigation CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Manage header settings, top menu, complete 5-column Footer navigation, branding, and contact details.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <button @click="tab = 'header'" :class="tab === 'header' ? 'bg-violet-600 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3.5 py-2 text-xs rounded-xl transition shadow-xs">
                Header Settings
            </button>
            <button @click="tab = 'navigation'" :class="tab === 'navigation' ? 'bg-violet-600 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3.5 py-2 text-xs rounded-xl transition shadow-xs">
                Header Navigation
            </button>
            <button @click="tab = 'footer_menu'" :class="tab === 'footer_menu' ? 'bg-violet-600 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3.5 py-2 text-xs rounded-xl transition shadow-xs">
                Footer Menu Management
            </button>
            <button @click="tab = 'footer'" :class="tab === 'footer' ? 'bg-violet-600 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3.5 py-2 text-xs rounded-xl transition shadow-xs">
                Footer Settings &amp; Branding
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-2xl flex items-center justify-between shadow-xs">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- TAB 1: HEADER SETTINGS -->
    <div x-show="tab === 'header'" class="space-y-6">
        <form action="{{ route('admin.cms.header-footer.update-settings') }}" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6">
            @csrf
            <h2 class="text-sm font-extrabold uppercase text-slate-800 tracking-wider pb-3 border-b border-slate-100">Header Branding &amp; Call To Action</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-media-picker name="header_logo" label="Header Logo Image" value="{{ old('header_logo', $settings['header_logo']) }}" />
                    <p class="text-[11px] text-slate-400 mt-1">Leave empty to use official Tech Googly logo component.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Header Logo Alt Text</label>
                    <input type="text" name="header_logo_alt" value="{{ old('header_logo_alt', $settings['header_logo_alt']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Header CTA Button Text</label>
                    <input type="text" name="header_cta_text" value="{{ old('header_cta_text', $settings['header_cta_text']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Header CTA Target Link</label>
                    <input type="text" name="header_cta_url" value="{{ old('header_cta_url', $settings['header_cta_url']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl font-mono">
                </div>
                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="header_cta_enabled" value="1" {{ $settings['header_cta_enabled'] ? 'checked' : '' }} class="w-4 h-4 text-violet-600 rounded">
                        <span class="text-xs font-bold text-slate-800">Show Header CTA Button</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition shadow-xs">Save Header Settings</button>
        </form>
    </div>

    <!-- TAB 2: HEADER NAVIGATION -->
    <div x-show="tab === 'navigation'" class="space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-extrabold uppercase text-slate-800 tracking-wider">Top-Level Header Menu Items</h2>
                    <p class="text-xs text-slate-500 mt-1">Manage header navigation items (Work, Services, AI Solutions, Solutions, Industries, Company, Insights, Pricing).</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                        <tr>
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Label</th>
                            <th class="px-4 py-3">Route / URL</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($headerNav as $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3 font-mono font-bold text-violet-700">{{ $item->sort_order }}</td>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $item->label }}</td>
                                <td class="px-4 py-3 font-mono text-slate-500 text-[11px]">{{ $item->url ?? $item->route_name }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $item->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">{{ $item->status }}</span>
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <form action="{{ route('admin.cms.header-footer.destroy-nav-item', $item) }}" method="POST" class="inline" onsubmit="return confirm('Delete navigation item?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 font-bold hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">No header navigation items. Default fallback active.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Add Nav Item Form -->
            <form action="{{ route('admin.cms.header-footer.store-nav-item') }}" method="POST" class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-5 gap-3">
                @csrf
                <input type="hidden" name="menu_location" value="header">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Label *</label>
                    <input type="text" name="label" required placeholder="e.g. Careers" class="w-full px-3 py-1.5 text-xs border rounded-lg">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">URL Path</label>
                    <input type="text" name="url" placeholder="e.g. /careers" class="w-full px-3 py-1.5 text-xs border rounded-lg font-mono">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Route Name</label>
                    <input type="text" name="route_name" placeholder="e.g. company.index" class="w-full px-3 py-1.5 text-xs border rounded-lg font-mono">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Order</label>
                    <input type="number" name="sort_order" value="10" class="w-full px-3 py-1.5 text-xs border rounded-lg font-mono">
                </div>
                <div class="flex items-end">
                    <input type="hidden" name="status" value="published">
                    <button type="submit" class="w-full px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-lg transition">+ Add Header Item</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB 3: FOOTER MENU MANAGEMENT -->
    <div x-show="tab === 'footer_menu'" class="space-y-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-sm font-extrabold uppercase text-slate-800 tracking-wider">Footer Menu &amp; Columns Management</h2>
                    <p class="text-xs text-slate-500 mt-1">Manage the 5 dynamic footer columns (Company, Services, AI &amp; Solutions, Industries, Explore) and all internal/CMS menu items.</p>
                </div>
                <div>
                    <button @click="openAddColumn()" class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition flex items-center gap-2 shadow-xs">
                        <span>+ Add Footer Column</span>
                    </button>
                </div>
            </div>

            <!-- Footer Columns Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                @forelse($footerColumns as $col)
                    <div class="bg-slate-50/80 p-4 rounded-2xl border border-slate-200 space-y-4 flex flex-col justify-between">
                        <div>
                            <!-- Column Header -->
                            <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-200">
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-1.5 py-0.5 rounded bg-violet-100 text-violet-800 font-mono text-[10px] font-bold">#{{ $col->sort_order }}</span>
                                        <h3 class="font-extrabold text-slate-900 text-sm tracking-tight">{{ $col->label }}</h3>
                                    </div>
                                    <span class="inline-block text-[10px] font-bold uppercase px-1.5 py-0.5 rounded {{ $col->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $col->status }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button @click='openEditColumn(@json($col))' title="Edit Column Title & Order" class="p-1 text-slate-400 hover:text-violet-600 transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.cms.header-footer.destroy-column', $col) }}" method="POST" onsubmit="return confirm('Delete this footer column and all its menu items?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" title="Delete Column" class="p-1 text-slate-400 hover:text-rose-600 transition">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Menu Items List inside Column -->
                            <div class="py-3 space-y-2">
                                @forelse($col->children as $item)
                                    <div class="p-2.5 bg-white rounded-xl border border-slate-200 shadow-2xs space-y-1 hover:border-violet-300 transition">
                                        <div class="flex items-center justify-between gap-1">
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-[10px] font-mono font-bold text-slate-400">#{{ $item->sort_order }}</span>
                                                <span class="font-bold text-xs text-slate-900">{{ $item->label }}</span>
                                                @if($item->target === '_blank')
                                                    <span class="text-[9px] px-1 rounded bg-slate-100 text-slate-500 font-mono">↗</span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <button @click='openEditItem(@json($item))' title="Edit Item" class="text-slate-400 hover:text-violet-600 transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                </button>
                                                <form action="{{ route('admin.cms.header-footer.destroy-item', $item) }}" method="POST" onsubmit="return confirm('Delete this menu item?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" title="Delete Item" class="text-slate-400 hover:text-rose-600 transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        
                                        <!-- Link info badge -->
                                        <div class="flex items-center justify-between text-[10px] text-slate-500">
                                            <span class="truncate max-w-[120px] font-mono text-slate-400" title="{{ $item->resolved_url }}">
                                                {{ Str::limit($item->resolved_url, 18) }}
                                            </span>
                                            <span class="px-1.5 py-0.2 rounded font-bold uppercase text-[9px] {{ $item->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                                {{ $item->link_type ?? 'link' }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-3 bg-white rounded-xl border border-dashed border-slate-200 text-center text-slate-400 text-[11px]">
                                        No menu items.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Add Item Button for Column -->
                        <div class="pt-2 border-t border-slate-200">
                            <button @click="openAddItem({{ $col->id }})" class="w-full py-1.5 bg-white hover:bg-violet-50 text-violet-700 border border-slate-200 hover:border-violet-300 text-xs font-bold rounded-xl transition text-center">
                                + Add Menu Item
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-5 p-8 bg-slate-50 rounded-2xl text-center border border-dashed border-slate-300 text-slate-500 text-xs">
                        No Footer columns available. Click "+ Add Footer Column" above to seed columns.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- TAB 4: FOOTER SETTINGS & BRANDING -->
    <div x-show="tab === 'footer'" class="space-y-6">
        <form action="{{ route('admin.cms.header-footer.update-settings') }}" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6">
            @csrf
            <h2 class="text-sm font-extrabold uppercase text-slate-800 tracking-wider pb-3 border-b border-slate-100">Footer Branding &amp; Content</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <x-media-picker name="footer_logo" label="Footer Logo Image" value="{{ old('footer_logo', $settings['footer_logo']) }}" />
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Footer Tagline</label>
                    <input type="text" name="footer_tagline" value="{{ old('footer_tagline', $settings['footer_tagline']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Live Status Badge Text</label>
                    <input type="text" name="footer_status_text" value="{{ old('footer_status_text', $settings['footer_status_text']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Footer About Description</label>
                <textarea name="footer_about" rows="3" class="w-full px-3.5 py-2.5 text-xs border rounded-xl">{{ old('footer_about', $settings['footer_about']) }}</textarea>
            </div>

            <!-- Footer CTA -->
            <h2 class="text-sm font-extrabold uppercase text-slate-800 tracking-wider pt-4 pb-3 border-b border-t border-slate-100">Footer CTA Block</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">CTA Headline Title</label>
                    <input type="text" name="footer_cta_title" value="{{ old('footer_cta_title', $settings['footer_cta_title']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">CTA Description Paragraph</label>
                    <input type="text" name="footer_cta_desc" value="{{ old('footer_cta_desc', $settings['footer_cta_desc']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">CTA Button Text</label>
                    <input type="text" name="footer_cta_text" value="{{ old('footer_cta_text', $settings['footer_cta_text']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">CTA Button Link</label>
                    <input type="text" name="footer_cta_url" value="{{ old('footer_cta_url', $settings['footer_cta_url']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl font-mono">
                </div>
                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="footer_cta_enabled" value="1" {{ $settings['footer_cta_enabled'] ? 'checked' : '' }} class="w-4 h-4 text-violet-600 rounded">
                        <span class="text-xs font-bold text-slate-800">Show Footer CTA Block</span>
                    </label>
                </div>
            </div>

            <!-- Contact & Social -->
            <h2 class="text-sm font-extrabold uppercase text-slate-800 tracking-wider pt-4 pb-3 border-b border-t border-slate-100">Contact &amp; Social Links</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Contact Phone</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl font-mono">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">LinkedIn URL</label>
                    <input type="url" name="social_linkedin" value="{{ old('social_linkedin', $settings['social_linkedin']) }}" class="w-full px-3 py-2 text-xs border rounded-xl font-mono">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">YouTube URL</label>
                    <input type="url" name="social_youtube" value="{{ old('social_youtube', $settings['social_youtube']) }}" class="w-full px-3 py-2 text-xs border rounded-xl font-mono">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Instagram URL</label>
                    <input type="url" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram']) }}" class="w-full px-3 py-2 text-xs border rounded-xl font-mono">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Facebook URL</label>
                    <input type="url" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook']) }}" class="w-full px-3 py-2 text-xs border rounded-xl font-mono">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">X / Twitter URL</label>
                    <input type="url" name="social_twitter" value="{{ old('social_twitter', $settings['social_twitter']) }}" class="w-full px-3 py-2 text-xs border rounded-xl font-mono">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Google Play Developer URL</label>
                    <input type="url" name="google_play_url" value="{{ old('google_play_url', $settings['google_play_url']) }}" class="w-full px-3 py-2 text-xs border rounded-xl font-mono">
                </div>
            </div>

            <!-- Legal & Copyright -->
            <h2 class="text-sm font-extrabold uppercase text-slate-800 tracking-wider pt-4 pb-3 border-b border-t border-slate-100">Copyright Bar</h2>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Copyright Template String</label>
                <input type="text" name="footer_copyright" value="{{ old('footer_copyright', $settings['footer_copyright']) }}" class="w-full px-3.5 py-2.5 text-xs border rounded-xl">
                <p class="text-[11px] text-slate-400 mt-1">Use <code class="bg-slate-100 px-1 py-0.5 rounded">{year}</code> for automatic current year replacement.</p>
            </div>

            <button type="submit" class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition shadow-xs">Save Footer Settings</button>
        </form>
    </div>

    <!-- MODAL 1: FOOTER COLUMN FORM -->
    <div x-show="showColumnModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full p-6 space-y-6" @click.away="showColumnModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-900 text-base" x-text="columnForm.id ? 'Edit Footer Column' : 'Add Footer Column'"></h3>
                <button @click="showColumnModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form :action="columnForm.action" method="POST" class="space-y-4">
                @csrf
                <template x-if="columnForm.method === 'PUT'">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Column Title *</label>
                    <input type="text" name="label" x-model="columnForm.label" required placeholder="e.g. Services" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Sort Order *</label>
                        <input type="number" name="sort_order" x-model="columnForm.sort_order" required class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Status *</label>
                        <select name="status" x-model="columnForm.status" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                            <option value="published">Published (Visible)</option>
                            <option value="draft">Draft (Hidden)</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="showColumnModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition">Save Column</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: FOOTER MENU ITEM FORM -->
    <div x-show="showItemModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full p-6 space-y-6" @click.away="showItemModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-900 text-base" x-text="itemForm.id ? 'Edit Footer Menu Item' : 'Add Footer Menu Item'"></h3>
                <button @click="showItemModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form :action="itemForm.action" method="POST" class="space-y-4">
                @csrf
                <template x-if="itemForm.method === 'PUT'">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Footer Column *</label>
                        <select name="parent_id" x-model="itemForm.parent_id" required class="w-full px-3 py-2 text-xs border rounded-xl font-bold">
                            @foreach($footerColumns as $c)
                                <option value="{{ $c->id }}">{{ $c->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Menu Label *</label>
                        <input type="text" name="label" x-model="itemForm.label" required placeholder="e.g. Web Development" class="w-full px-3 py-2 text-xs border rounded-xl font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Link Type *</label>
                        <select name="link_type" x-model="itemForm.link_type" @change="onLinkTypeChange()" class="w-full px-3 py-2 text-xs border rounded-xl">
                            <option value="service">Service CMS Record</option>
                            <option value="ai_solution">AI Solution CMS Record</option>
                            <option value="solution">Solution CMS Record</option>
                            <option value="industry">Industry CMS Record</option>
                            <option value="cms_page">CMS Page</option>
                            <option value="blog">Blog / Insight</option>
                            <option value="portfolio">Portfolio / Work</option>
                            <option value="pricing">Pricing Plan</option>
                            <option value="faq">FAQ</option>
                            <option value="internal_route">Internal Route / Anchor</option>
                            <option value="external_url">External URL</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Target Window</label>
                        <select name="target" x-model="itemForm.target" class="w-full px-3 py-2 text-xs border rounded-xl">
                            <option value="_self">Same Tab (_self)</option>
                            <option value="_blank">New Tab (_blank)</option>
                        </select>
                    </div>
                </div>

                <!-- CMS Entity Dropdown -->
                <input type="hidden" name="linkable_type" :value="itemForm.linkable_type">
                
                <div x-show="['service','ai_solution','solution','industry','cms_page','blog','portfolio','pricing','faq'].includes(itemForm.link_type)">
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Select CMS Entity *</label>
                    
                    <!-- Service Select -->
                    <template x-if="itemForm.link_type === 'service'">
                        <select name="linkable_id" x-model="itemForm.linkable_id" class="w-full px-3 py-2 text-xs border rounded-xl font-medium">
                            <option value="">-- Select Service --</option>
                            @foreach($cmsEntities['services'] as $s)
                                <option value="{{ $s->id }}">{{ $s->title }} ({{ $s->slug }})</option>
                            @endforeach
                        </select>
                    </template>

                    <!-- AI Solution Select -->
                    <template x-if="itemForm.link_type === 'ai_solution'">
                        <select name="linkable_id" x-model="itemForm.linkable_id" class="w-full px-3 py-2 text-xs border rounded-xl font-medium">
                            <option value="">-- Select AI Solution --</option>
                            @foreach($cmsEntities['aiSolutions'] as $ai)
                                <option value="{{ $ai->id }}">{{ $ai->title }} ({{ $ai->slug }})</option>
                            @endforeach
                        </select>
                    </template>

                    <!-- Solution Select -->
                    <template x-if="itemForm.link_type === 'solution'">
                        <select name="linkable_id" x-model="itemForm.linkable_id" class="w-full px-3 py-2 text-xs border rounded-xl font-medium">
                            <option value="">-- Select Solution --</option>
                            @foreach($cmsEntities['solutions'] as $sol)
                                <option value="{{ $sol->id }}">{{ $sol->title }} ({{ $sol->slug }})</option>
                            @endforeach
                        </select>
                    </template>

                    <!-- Industry Select -->
                    <template x-if="itemForm.link_type === 'industry'">
                        <select name="linkable_id" x-model="itemForm.linkable_id" class="w-full px-3 py-2 text-xs border rounded-xl font-medium">
                            <option value="">-- Select Industry --</option>
                            @foreach($cmsEntities['industries'] as $ind)
                                <option value="{{ $ind->id }}">{{ $ind->title }} ({{ $ind->slug }})</option>
                            @endforeach
                        </select>
                    </template>

                    <!-- Page Select -->
                    <template x-if="itemForm.link_type === 'cms_page'">
                        <select name="linkable_id" x-model="itemForm.linkable_id" class="w-full px-3 py-2 text-xs border rounded-xl font-medium">
                            <option value="">-- Select Page --</option>
                            @foreach($cmsEntities['pages'] as $p)
                                <option value="{{ $p->id }}">{{ $p->title }} ({{ $p->slug }})</option>
                            @endforeach
                        </select>
                    </template>

                    <!-- Blog Select -->
                    <template x-if="itemForm.link_type === 'blog'">
                        <select name="linkable_id" x-model="itemForm.linkable_id" class="w-full px-3 py-2 text-xs border rounded-xl font-medium">
                            <option value="">-- Select Blog Post --</option>
                            @foreach($cmsEntities['blogPosts'] as $bp)
                                <option value="{{ $bp->id }}">{{ $bp->title }} ({{ $bp->slug }})</option>
                            @endforeach
                        </select>
                    </template>

                    <!-- Portfolio Select -->
                    <template x-if="itemForm.link_type === 'portfolio'">
                        <select name="linkable_id" x-model="itemForm.linkable_id" class="w-full px-3 py-2 text-xs border rounded-xl font-medium">
                            <option value="">-- Select Portfolio Project --</option>
                            @foreach($cmsEntities['portfolioProjects'] as $pp)
                                <option value="{{ $pp->id }}">{{ $pp->title }} ({{ $pp->slug }})</option>
                            @endforeach
                        </select>
                    </template>
                </div>

                <!-- Custom URL / Route Name Inputs -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Destination URL Path</label>
                        <input type="text" name="url" x-model="itemForm.url" placeholder="e.g. /company#approach or https://..." class="w-full px-3 py-2 text-xs border rounded-xl font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Route Name (optional)</label>
                        <input type="text" name="route_name" x-model="itemForm.route_name" placeholder="e.g. contact.index" class="w-full px-3 py-2 text-xs border rounded-xl font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Sort Order *</label>
                        <input type="number" name="sort_order" x-model="itemForm.sort_order" required class="w-full px-3 py-2 text-xs border rounded-xl font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Status *</label>
                        <select name="status" x-model="itemForm.status" class="w-full px-3 py-2 text-xs border rounded-xl font-bold">
                            <option value="published">Published (Visible)</option>
                            <option value="draft">Draft (Hidden)</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="showItemModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition">Save Menu Item</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
