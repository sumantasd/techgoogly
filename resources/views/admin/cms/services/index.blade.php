@extends('admin.layouts.app')
@section('title', 'Services Page & Manager CMS')
@section('content')
<div class="space-y-8" x-data="servicesCmsEditor(@js($servicesPageSection), @js($services), @js($categories), @js($allPortfolioProjects), @js($allServicesList))">

    <!-- Header / Navigation Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Services Page &amp; Service Manager CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Complete management for public Services landing page content, capability spectrum, unlimited database service entities, Media Library images, Service ↔ Portfolio relationships, and SEO metadata.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('services.index') }}" target="_blank" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl transition flex items-center gap-1.5 border border-slate-200">
                <span>View Public /services</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-2xl flex items-center justify-between shadow-xs">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold rounded-2xl space-y-1 shadow-xs">
            <div class="font-extrabold uppercase text-[11px]">Submission Error</div>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- SECTION 1: SERVICES LANDING PAGE CONTENT & SEO BANNER CARD -->
    <div class="bg-gradient-to-br from-violet-900 via-slate-900 to-violet-950 p-6 sm:p-8 rounded-3xl text-white shadow-xl space-y-4 border border-violet-800/60 relative overflow-hidden">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-violet-800/80 border border-violet-600/60 text-[10px] font-mono font-bold text-violet-300 uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>PUBLIC LANDING PAGE CONTROL</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-black">SERVICES PAGE CONTENT &amp; SEO EDITOR</h2>
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                    Manage the hero eyebrow, main heading, highlight phrase, description paragraph, primary/secondary CTAs, engineering excellence statement, tech ecosystem list, bottom conversion CTA, and SEO metadata for the public <code class="text-violet-300 font-mono">/services</code> page.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <button type="button" @click="pageModalOpen = true" class="px-5 py-3 bg-violet-600 hover:bg-violet-500 text-white text-xs font-extrabold rounded-xl transition shadow-lg shadow-violet-950/50 flex items-center gap-2 cursor-pointer border border-violet-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Edit Services Page Content</span>
                </button>
            </div>
        </div>
    </div>

    <!-- SECTION 2: SERVICE ENTITY MANAGER -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">SERVICE MANAGER (UNLIMITED SERVICE ENTITIES)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Manage individual service capabilities, features, technologies, cover images, and detail pages (<code class="text-violet-700 font-mono">/services/{slug}</code>). Creating a published service automatically displays it on <code class="text-violet-700 font-mono">/services</code>.</p>
            </div>
            <button type="button" @click="openCreateModal()" class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                <span>+ Add New Service</span>
            </button>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200/80">
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <input type="text" x-model="searchQuery" placeholder="Search service title, description..." class="w-full sm:w-72 px-3.5 py-2 text-xs border rounded-xl font-mono bg-white">
                
                <select x-model="selectedCategory" class="px-3 py-2 text-xs border rounded-xl font-bold bg-white text-slate-700">
                    <option value="All">All Categories</option>
                    <template x-for="cat in categories" :key="cat.id">
                        <option :value="cat.id" x-text="cat.name"></option>
                    </template>
                </select>

                <select x-model="selectedStatus" class="px-3 py-2 text-xs border rounded-xl font-bold bg-white text-slate-700">
                    <option value="All">All Statuses</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                    <option value="archived">Archived</option>
                </select>
            </div>

            <div class="text-xs font-mono text-slate-500">
                Total Services: <strong class="text-slate-900" x-text="filteredServices.length"></strong>
            </div>
        </div>

        <!-- Services Table -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                        <tr>
                            <th class="px-4 py-3.5">Sort</th>
                            <th class="px-4 py-3.5">Cover Image</th>
                            <th class="px-6 py-3.5">Service Name &amp; Slug</th>
                            <th class="px-4 py-3.5">Category</th>
                            <th class="px-4 py-3.5">Featured</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(srv, sIdx) in filteredServices" :key="srv.id">
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-4 font-mono text-[11px] text-slate-400 font-bold" x-text="srv.sort_order || (sIdx + 1)"></td>
                                <td class="px-4 py-4">
                                    <div class="w-14 h-10 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                        <template x-if="srv.effective_image_url || srv.featured_image || srv.card_image">
                                            <img :src="getImageUrl(srv.effective_image_url || srv.featured_image || srv.card_image)" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!srv.effective_image_url && !srv.featured_image && !srv.card_image">
                                            <span class="text-[9px] font-mono text-slate-400">No Image</span>
                                        </template>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-extrabold text-slate-900 text-sm" x-text="srv.title"></div>
                                    <div class="text-[10px] font-mono text-slate-400" x-text="'/services/' + srv.slug"></div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-mono bg-violet-50 text-violet-700 font-bold border border-violet-100" x-text="srv.category ? srv.category.name : 'General Services'"></span>
                                </td>
                                <td class="px-4 py-4">
                                    <form :action="'{{ url('admin/cms/services') }}/' + srv.id + '/toggle-featured'" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase transition cursor-pointer" :class="srv.is_featured ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-500'">
                                            <span x-text="srv.is_featured ? '★ Featured' : '☆ Standard'"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-4">
                                    <form :action="'{{ url('admin/cms/services') }}/' + srv.id + '/toggle-status'" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase transition cursor-pointer" :class="srv.status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700'">
                                            <span x-text="srv.status"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" @click="openEditModal(srv)" class="px-2.5 py-1 bg-violet-100 hover:bg-violet-200 text-violet-800 text-xs font-bold rounded-lg transition cursor-pointer">Edit</button>
                                        
                                        <form :action="'{{ url('admin/cms/services') }}/' + srv.id + '/duplicate'" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition cursor-pointer">Duplicate</button>
                                        </form>

                                        <form :action="'{{ url('admin/cms/services') }}/' + srv.id" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this service?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold rounded-lg transition cursor-pointer">&times; Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredServices.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 font-mono text-xs">No services match your search or filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- MODAL 1: SERVICES PAGE CONTENT & SEO EDITOR WITH LIVE PREVIEW -->
    <div x-show="pageModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-6xl w-full flex flex-col max-h-[92vh] overflow-hidden" @click.outside="pageModalOpen = false">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50 shrink-0">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Edit Public Services Landing Page Content &amp; SEO</h3>
                    <p class="text-[11px] text-slate-500 font-mono">Controls content visible on route: /services</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1 bg-slate-200 p-1 rounded-xl">
                        <button type="button" @click="previewDevice = 'desktop'" :class="previewDevice === 'desktop' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 text-[11px] rounded-lg transition">💻 Desktop</button>
                        <button type="button" @click="previewDevice = 'tablet'" :class="previewDevice === 'tablet' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 text-[11px] rounded-lg transition">📑 Tablet</button>
                        <button type="button" @click="previewDevice = 'mobile'" :class="previewDevice === 'mobile' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 text-[11px] rounded-lg transition">📱 Mobile</button>
                    </div>
                    <button type="button" @click="pageModalOpen = false" class="px-3 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">Close</button>
                </div>
            </div>

            <form action="{{ route('admin.cms.services.update-services-page') }}" method="POST" class="flex flex-col lg:flex-row flex-1 overflow-hidden">
                @csrf

                <div class="lg:w-1/2 p-6 overflow-y-auto border-b lg:border-b-0 lg:border-r border-slate-200 space-y-6">
                    <h3 class="text-xs font-extrabold uppercase text-violet-700 tracking-wider">01. Hero Section Content</h3>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Hero Eyebrow Badge</label>
                        <input type="text" name="content[hero_eyebrow]" x-model="servicesPage.content.hero_eyebrow" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Hero Main Heading</label>
                        <input type="text" name="content[hero_heading]" x-model="servicesPage.content.hero_heading" class="w-full px-3.5 py-2 text-xs border rounded-xl font-extrabold text-slate-900">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Heading Highlight Phrase</label>
                        <input type="text" name="content[hero_heading_highlight]" x-model="servicesPage.content.hero_heading_highlight" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold text-violet-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Hero Description</label>
                        <textarea name="content[hero_description]" rows="3" x-model="servicesPage.content.hero_description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Primary CTA Text</label>
                            <input type="text" name="content[hero_primary_cta_text]" x-model="servicesPage.content.hero_primary_cta_text" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Primary CTA Link</label>
                            <input type="text" name="content[hero_primary_cta_url]" x-model="servicesPage.content.hero_primary_cta_url" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                        </div>
                    </div>

                    <h3 class="text-xs font-extrabold uppercase text-violet-700 tracking-wider pt-4 border-t border-slate-100">02. Engineering Excellence Statement</h3>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Excellence Section Heading</label>
                        <input type="text" name="content[excellence_heading]" x-model="servicesPage.content.excellence_heading" class="w-full px-3.5 py-2 text-xs border rounded-xl font-extrabold text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Excellence Description</label>
                        <textarea name="content[excellence_description]" rows="2" x-model="servicesPage.content.excellence_description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <h3 class="text-xs font-extrabold uppercase text-violet-700 tracking-wider pt-4 border-t border-slate-100">03. Bottom Conversion CTA Section</h3>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Bottom CTA Heading</label>
                        <input type="text" name="content[cta_heading]" x-model="servicesPage.content.cta_heading" class="w-full px-3.5 py-2 text-xs border rounded-xl font-extrabold text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Bottom CTA Description</label>
                        <textarea name="content[cta_description]" rows="2" x-model="servicesPage.content.cta_description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <h3 class="text-xs font-extrabold uppercase text-violet-700 tracking-wider pt-4 border-t border-slate-100">04. SEO Metadata</h3>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">SEO Title Tag</label>
                        <input type="text" name="content[seo_title]" x-model="servicesPage.content.seo_title" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Meta Description</label>
                        <textarea name="content[seo_description]" rows="2" x-model="servicesPage.content.seo_description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="pageModalOpen = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl cursor-pointer">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition cursor-pointer shadow-xs">Save Services Page Changes</button>
                    </div>
                </div>

                <div class="lg:w-1/2 p-6 bg-slate-900 text-slate-100 overflow-y-auto flex flex-col justify-between space-y-6 border-t lg:border-t-0 border-slate-800">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                            <span class="text-xs font-mono font-bold text-violet-400 uppercase tracking-wider">REALTIME LIVE PREVIEW (/services)</span>
                            <span class="px-2 py-0.5 rounded bg-emerald-950 text-emerald-400 text-[10px] font-mono border border-emerald-800">● Live Viewport</span>
                        </div>

                        <div :class="previewDevice === 'mobile' ? 'max-w-xs mx-auto border-4 border-slate-700 rounded-3xl p-3 bg-white text-slate-900' : (previewDevice === 'tablet' ? 'max-w-md mx-auto border-2 border-slate-700 rounded-2xl p-4 bg-white text-slate-900' : 'w-full bg-white text-slate-900 rounded-2xl p-6 shadow-xl border border-slate-100')">
                            
                            <div class="space-y-4">
                                <span class="px-2.5 py-1 rounded-full bg-violet-50 text-violet-700 font-bold text-[10px] uppercase border border-violet-200" x-text="servicesPage.content?.hero_eyebrow || 'DIGITAL ENGINEERING'"></span>
                                <h2 class="text-xl font-extrabold text-slate-900 leading-tight" x-text="servicesPage.content?.hero_heading || ''"></h2>
                                <p class="text-xs text-slate-600 leading-relaxed" x-text="servicesPage.content?.hero_description || ''"></p>
                                <div class="flex items-center gap-2 pt-2">
                                    <span class="px-4 py-2 rounded-lg bg-violet-700 text-white font-bold text-xs" x-text="servicesPage.content?.hero_primary_cta_text || 'CTA'"></span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- MODAL 2: COMPLETE SERVICE ENTITY EDITOR -->
    <div x-show="serviceModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-4xl w-full flex flex-col max-h-[92vh] overflow-hidden" @click.outside="serviceModalOpen = false">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50 shrink-0">
                <div>
                    <h3 class="text-base font-bold text-slate-900" x-text="editingService.id ? 'Edit Service Entity: ' + editingService.title : 'Create New Service Entity'"></h3>
                    <p class="text-[11px] text-slate-500 font-mono">Full Service Capability &amp; Detail Page Editor (/services/{slug})</p>
                </div>
                <button type="button" @click="serviceModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>

            <!-- Tab Navigation for Service Editor -->
            <div class="px-6 py-2 bg-slate-100 border-b border-slate-200 flex items-center gap-2 overflow-x-auto text-xs font-bold shrink-0">
                <button type="button" @click="modalTab = 'basic'" :class="modalTab === 'basic' ? 'bg-white text-violet-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">A. Basic Info</button>
                <button type="button" @click="modalTab = 'content'" :class="modalTab === 'content' ? 'bg-white text-violet-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">B. Marketing Content</button>
                <button type="button" @click="modalTab = 'media'" :class="modalTab === 'media' ? 'bg-white text-violet-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">C. Media Library</button>
                <button type="button" @click="modalTab = 'tech'" :class="modalTab === 'tech' ? 'bg-white text-violet-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">D. Technologies &amp; Features</button>
                <button type="button" @click="modalTab = 'portfolio'" :class="modalTab === 'portfolio' ? 'bg-white text-violet-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">E. Related Portfolio</button>
                <button type="button" @click="modalTab = 'relservices'" :class="modalTab === 'relservices' ? 'bg-white text-violet-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">F. Related Services</button>
                <button type="button" @click="modalTab = 'seo'" :class="modalTab === 'seo' ? 'bg-white text-violet-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">G. SEO Settings</button>
                <button type="button" @click="modalTab = 'publishing'" :class="modalTab === 'publishing' ? 'bg-white text-violet-700 shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">H. Publishing</button>
            </div>

            <form :action="editingService.id ? '{{ url('admin/cms/services') }}/' + editingService.id : '{{ route('admin.cms.services.store') }}'" method="POST" class="p-6 overflow-y-auto space-y-6 flex-1">
                @csrf
                <template x-if="editingService.id">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <!-- TAB A: BASIC INFORMATION -->
                <div x-show="modalTab === 'basic'" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Service Title *</label>
                            <input type="text" name="title" x-model="editingService.title" @input="if(!editingService.id) editingService.slug = slugify($event.target.value)" required class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">URL Slug</label>
                            <input type="text" name="slug" x-model="editingService.slug" placeholder="cybersecurity-compliance" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Category</label>
                            <select name="category_id" x-model="editingService.category_id" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold bg-white">
                                <option value="">No Specific Category</option>
                                <template x-for="cat in categories" :key="cat.id">
                                    <option :value="cat.id" x-text="cat.name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Eyebrow Badge Text</label>
                            <input type="text" name="eyebrow" x-model="editingService.eyebrow" placeholder="CYBERSECURITY & RISK ENGINE" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Short Description (Card Copy)</label>
                        <textarea name="short_description" rows="2" x-model="editingService.short_description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Full Service Description &amp; Scope</label>
                        <textarea name="description" rows="4" x-model="editingService.description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>
                </div>

                <!-- TAB B: MARKETING CONTENT -->
                <div x-show="modalTab === 'content'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Heading Highlight Phrase</label>
                        <input type="text" name="heading_highlight" x-model="editingService.heading_highlight" placeholder="Risk & Zero Trust Security" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold text-violet-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Technical Approach &amp; Engineering Methodology</label>
                        <textarea name="technical_approach" rows="3" x-model="editingService.technical_approach" placeholder="Decoupled authentication pipelines utilizing JWT session management..." class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Business Value &amp; Commercial Impact</label>
                        <textarea name="business_value" rows="3" x-model="editingService.business_value" placeholder="Guarantees 100% compliance with SOC2 Type II and ISO 27001 benchmarks..." class="w-full px-3.5 py-2 text-xs border rounded-xl font-medium"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">CTA Button Text</label>
                            <input type="text" name="cta_text" x-model="editingService.cta_text" placeholder="Discuss Cybersecurity Roadmap →" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">CTA Button Destination Link</label>
                            <input type="text" name="cta_url" x-model="editingService.cta_url" placeholder="/contact" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                        </div>
                    </div>
                </div>

                <!-- TAB C: MEDIA LIBRARY -->
                <div x-show="modalTab === 'media'" class="space-y-4">
                    <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-4">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold uppercase text-slate-700">Main Cover Image (Central Media Library)</label>
                            <span class="text-[10px] font-mono text-violet-700 bg-violet-50 px-2.5 py-0.5 rounded-full border border-violet-200 font-bold">Central Media Library Picker</span>
                        </div>
                        <input type="hidden" name="image_media_id" x-model="editingService.image_media_id">
                        <input type="hidden" name="featured_image" x-model="editingService.featured_image">
                        
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                            <div class="w-40 h-28 rounded-2xl bg-white border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center shadow-xs relative">
                                <template x-if="editingService.featured_image || editingService.image_media_id">
                                    <img :src="getImageUrl(editingService.featured_image)" :alt="editingService.image_alt || editingService.title" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!editingService.featured_image && !editingService.image_media_id">
                                    <div class="text-center p-2">
                                        <svg class="w-7 h-7 text-slate-300 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-[10px] text-slate-400 font-mono block">No Image Assigned</span>
                                    </div>
                                </template>
                            </div>

                            <div class="space-y-2 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <button type="button" @click="openMediaPicker('featured_image')" class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span x-text="editingService.featured_image ? 'Replace Image' : 'Select Image from Media Library'"></span>
                                    </button>
                                    <button type="button" x-show="editingService.featured_image || editingService.image_media_id" @click="editingService.featured_image = ''; editingService.image_media_id = null;" class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold rounded-xl transition cursor-pointer">
                                        Remove Image
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-500 leading-relaxed">Select a high-resolution image from the Central Media Library. Zero raw text URL input required.</p>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-200/80">
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Image Alt Text (SEO Optimization)</label>
                            <input type="text" name="image_alt" x-model="editingService.image_alt" placeholder="e.g. Website Development & Platforms by Tech Googly" class="w-full px-3.5 py-2 text-xs border rounded-xl font-medium">
                            <p class="text-[10px] text-slate-400 mt-1 font-mono">Descriptive alt text improves accessibility and search engine indexing.</p>
                        </div>
                    </div>

                    <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                        <label class="block text-xs font-bold uppercase text-slate-700">Detail Page Banner Image (Central Media Library)</label>
                        <input type="hidden" name="banner_image" x-model="editingService.banner_image">
                        
                        <div class="flex items-center gap-4">
                            <div class="w-32 h-20 rounded-xl bg-white border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                <template x-if="editingService.banner_image">
                                    <img :src="getImageUrl(editingService.banner_image)" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!editingService.banner_image">
                                    <span class="text-[10px] text-slate-400 font-mono">No Banner</span>
                                </template>
                            </div>
                            <div class="space-y-1.5">
                                <button type="button" @click="openMediaPicker('banner_image')" class="px-3.5 py-1.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                                    <span>Choose Banner from Media Library</span>
                                </button>
                                <button type="button" x-show="editingService.banner_image" @click="editingService.banner_image = ''" class="text-[11px] font-bold text-rose-600 hover:underline block">Remove Banner</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB D: TECHNOLOGIES & FEATURES -->
                <div x-show="modalTab === 'tech'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Technology Stack Badges (Comma-separated)</label>
                        <input type="text" name="technologies" :value="Array.isArray(editingService.technologies) ? editingService.technologies.join(', ') : editingService.technologies" @input="editingService.technologies = $event.target.value" placeholder="Laravel 12, React, Redis, MySQL, AWS, Docker" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                    </div>

                    <div class="flex flex-wrap gap-2 pt-2">
                        <template x-for="techItem in (Array.isArray(editingService.technologies) ? editingService.technologies : (editingService.technologies || '').split(','))" :key="techItem">
                            <span x-show="techItem.trim()" class="px-3 py-1 bg-violet-50 text-violet-700 text-xs font-mono font-bold rounded-lg border border-violet-200" x-text="techItem.trim()"></span>
                        </template>
                    </div>
                </div>

                <!-- TAB E: RELATED PORTFOLIO (SERVICE ↔ PORTFOLIO RELATIONSHIP) -->
                <div x-show="modalTab === 'portfolio'" class="space-y-4">
                    <p class="text-xs text-slate-600">Select specific portfolio projects to feature on this Service's detail page. If left empty, related case studies are displayed automatically.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-56 overflow-y-auto p-3 border rounded-xl bg-slate-50">
                        <template x-for="rPrj in allPortfolioProjects" :key="rPrj.id">
                            <label class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200 text-xs cursor-pointer hover:border-violet-300">
                                <input type="checkbox" :value="rPrj.id" :checked="Array.isArray(editingService.related_portfolio_ids) && editingService.related_portfolio_ids.includes(rPrj.id)" @change="toggleRelatedPortfolio(rPrj.id)" class="w-4 h-4 text-violet-600 rounded">
                                <span class="font-bold text-slate-800 truncate" x-text="rPrj.title"></span>
                            </label>
                        </template>
                    </div>
                </div>

                <!-- TAB F: RELATED SERVICES -->
                <div x-show="modalTab === 'relservices'" class="space-y-4">
                    <p class="text-xs text-slate-600">Select specific related services to feature under "Explore Related Digital Capabilities". If left empty, random published services are displayed automatically.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-56 overflow-y-auto p-3 border rounded-xl bg-slate-50">
                        <template x-for="rSrv in allServicesList" :key="rSrv.id">
                            <label x-show="rSrv.id !== editingService.id" class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200 text-xs cursor-pointer hover:border-violet-300">
                                <input type="checkbox" :value="rSrv.id" :checked="Array.isArray(editingService.related_service_ids) && editingService.related_service_ids.includes(rSrv.id)" @change="toggleRelatedService(rSrv.id)" class="w-4 h-4 text-violet-600 rounded">
                                <span class="font-bold text-slate-800 truncate" x-text="rSrv.title"></span>
                            </label>
                        </template>
                    </div>
                </div>

                <!-- TAB G: SEO SETTINGS -->
                <div x-show="modalTab === 'seo'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">SEO Title Tag</label>
                        <input type="text" name="seo_title" x-model="editingService.seo_title" placeholder="Cybersecurity & Compliance Engineering Services | Tech Googly" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Meta Description</label>
                        <textarea name="seo_description" rows="3" x-model="editingService.seo_description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Focus Keyword</label>
                        <input type="text" name="focus_keyword" x-model="editingService.focus_keyword" placeholder="Custom Software Engineering" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                    </div>
                </div>

                <!-- TAB H: PUBLISHING -->
                <div x-show="modalTab === 'publishing'" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Publication Status</label>
                            <select name="status" x-model="editingService.status" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold bg-white">
                                <option value="published">Published (Automatically visible on /services)</option>
                                <option value="draft">Draft (Admin only)</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_featured" value="1" :checked="editingService.is_featured" @change="editingService.is_featured = $event.target.checked" class="w-4 h-4 text-violet-600 rounded">
                                <span class="text-xs font-bold text-slate-800">Mark as Featured Service</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                    <button type="button" @click="serviceModalOpen = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition cursor-pointer shadow-xs">Save Service Entity</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CENTRAL MEDIA LIBRARY PICKER MODAL -->
    <div x-show="mediaModalOpen" x-cloak class="fixed inset-0 z-[100] overflow-y-auto flex items-center justify-center p-4 sm:p-6 bg-slate-900/80 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-4xl w-full overflow-hidden flex flex-col max-h-[85vh]" @click.outside="mediaModalOpen = false">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <h3 class="text-base font-bold text-slate-900">Select Image from Central Media Library</h3>
                <button type="button" @click="mediaModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>

            <div class="p-6 overflow-y-auto flex-1 space-y-4">
                <input type="text" x-model="mediaSearch" @input.debounce.300ms="fetchMedia()" placeholder="Search media by name..." class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">

                <div x-show="mediaLoading" class="py-12 text-center text-xs text-slate-400 font-mono">Loading media items...</div>
                <div x-show="!mediaLoading && mediaItems.length === 0" class="py-12 text-center text-xs text-slate-400">No media found.</div>

                <div x-show="!mediaLoading && mediaItems.length > 0" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                    <template x-for="mItem in mediaItems" :key="mItem.id">
                        <div @click="selectMedia(mItem)" class="group relative rounded-xl border border-slate-200 overflow-hidden bg-slate-50 cursor-pointer hover:border-violet-600 hover:shadow-md transition">
                            <div class="aspect-square w-full overflow-hidden bg-slate-100 flex items-center justify-center">
                                <img :src="mItem.url" :alt="mItem.name" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            </div>
                            <div class="p-1.5 bg-white border-t border-slate-100">
                                <p class="text-[10px] font-mono text-slate-700 truncate" x-text="mItem.name"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
                <button type="button" @click="mediaModalOpen = false" class="px-4 py-2 bg-slate-200 text-slate-700 text-xs font-bold rounded-xl">Cancel</button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', function() {
    Alpine.data('servicesCmsEditor', function(initialServicesPage, initialServices, initialCategories, initialAllPortfolioProjects, initialAllServicesList) {
        return {
            pageModalOpen: false,
            serviceModalOpen: false,

            servicesPage: initialServicesPage,
            services: initialServices,
            categories: initialCategories,
            allPortfolioProjects: initialAllPortfolioProjects,
            allServicesList: initialAllServicesList,

            previewDevice: 'desktop',
            searchQuery: '',
            selectedCategory: 'All',
            selectedStatus: 'All',

            modalTab: 'basic',
            editingService: {},

            // Media Library Picker state
            mediaModalOpen: false,
            mediaTargetField: null,
            mediaItems: [],
            mediaLoading: false,
            mediaSearch: '',

            get filteredServices() {
                var self = this;
                return this.services.filter(function(srv) {
                    var matchSearch = !self.searchQuery || 
                        srv.title.toLowerCase().indexOf(self.searchQuery.toLowerCase()) > -1 ||
                        (srv.short_description && srv.short_description.toLowerCase().indexOf(self.searchQuery.toLowerCase()) > -1);
                    var matchCategory = self.selectedCategory === 'All' || (srv.category_id == self.selectedCategory);
                    var matchStatus = self.selectedStatus === 'All' || srv.status === self.selectedStatus;
                    return matchSearch && matchCategory && matchStatus;
                });
            },

            slugify: function(str) {
                return str.toLowerCase().replace(/[^\w ]+/g, '').replace(/ +/g, '-');
            },

            openCreateModal: function() {
                this.modalTab = 'basic';
                this.editingService = {
                    title: '',
                    slug: '',
                    category_id: '',
                    eyebrow: 'ENGINEERING CAPABILITY',
                    short_description: 'Custom engineering capability designed around high scalability and reliable infrastructure.',
                    description: 'Comprehensive software development capabilities tailored to meet complex business goals and technical benchmarks.',
                    heading_highlight: '',
                    technical_approach: 'Decoupled architecture featuring Swoole microservices and Redis queue workers.',
                    business_value: 'Delivers 99.99% uptime and accelerates transaction processing velocity by 65%.',
                    technologies: ['Laravel 12', 'React', 'Redis', 'MySQL'],
                    related_portfolio_ids: [],
                    related_service_ids: [],
                    image_media_id: null,
                    featured_image: '',
                    card_image: '',
                    intro_image: '',
                    banner_image: '',
                    image_alt: '',
                    cta_text: 'Discuss Engineering Roadmap →',
                    cta_url: '/contact',
                    status: 'published',
                    is_featured: false
                };
                this.serviceModalOpen = true;
            },

            openEditModal: function(service) {
                this.modalTab = 'basic';
                this.editingService = JSON.parse(JSON.stringify(service));
                if (!this.editingService.related_portfolio_ids) {
                    this.editingService.related_portfolio_ids = [];
                }
                if (!this.editingService.related_service_ids) {
                    this.editingService.related_service_ids = [];
                }
                this.serviceModalOpen = true;
            },

            toggleRelatedPortfolio: function(id) {
                if (!Array.isArray(this.editingService.related_portfolio_ids)) {
                    this.editingService.related_portfolio_ids = [];
                }
                var idx = this.editingService.related_portfolio_ids.indexOf(id);
                if (idx > -1) {
                    this.editingService.related_portfolio_ids.splice(idx, 1);
                } else {
                    this.editingService.related_portfolio_ids.push(id);
                }
            },

            toggleRelatedService: function(id) {
                if (!Array.isArray(this.editingService.related_service_ids)) {
                    this.editingService.related_service_ids = [];
                }
                var idx = this.editingService.related_service_ids.indexOf(id);
                if (idx > -1) {
                    this.editingService.related_service_ids.splice(idx, 1);
                } else {
                    this.editingService.related_service_ids.push(id);
                }
            },

            openMediaPicker: function(fieldKey) {
                this.mediaTargetField = fieldKey;
                this.mediaModalOpen = true;
                this.fetchMedia();
            },

            fetchMedia: function() {
                var self = this;
                self.mediaLoading = true;
                fetch('{{ route('admin.cms.media.api') }}?search=' + encodeURIComponent(self.mediaSearch))
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        if (data.success) {
                            self.mediaItems = data.items;
                        }
                        self.mediaLoading = false;
                    })
                    .catch(function() { self.mediaLoading = false; });
            },

            selectMedia: function(item) {
                if (this.mediaTargetField === 'featured_image' || this.mediaTargetField === 'image_media_id') {
                    this.editingService.featured_image = item.url || item.path;
                    this.editingService.image_media_id = item.id;
                    if (!this.editingService.image_alt) {
                        this.editingService.image_alt = item.alt_text || item.name;
                    }
                } else if (this.mediaTargetField && this.editingService) {
                    this.editingService[this.mediaTargetField] = item.url || item.path;
                }
                this.mediaModalOpen = false;
            },

            getImageUrl: function(path) {
                if (!path) return '';
                if (path.indexOf('http') === 0) return path;
                return '{{ asset('storage') }}/' + path;
            }
        };
    });
});
</script>
@endpush
