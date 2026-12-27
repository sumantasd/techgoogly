@extends('admin.layouts.app')
@section('title', 'Work Page & Portfolio CMS Management')
@section('content')
<div class="space-y-8" x-data="portfolioCmsEditor(@js($workPageSection), @js($projects), @js($allProjectsList), @js($categories), @js($industries))">

    <!-- Header / Navigation Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Work Page &amp; Portfolio CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Complete management for public Work page content, filter categories, portfolio projects, case study details, Media Library images, and SEO metadata.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('work.index') }}" target="_blank" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl transition flex items-center gap-1.5 border border-slate-200">
                <span>View Public Work Page</span>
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

    <!-- SECTION 1: DEDICATED WORK PAGE CONTENT & SEO BANNER CARD -->
    <div class="bg-gradient-to-br from-[#0B1F3A] via-slate-900 to-[#071A38] p-6 sm:p-8 rounded-3xl text-white shadow-xl space-y-4 border border-violet-800/60 relative overflow-hidden">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#0B1F3A]/80 border border-[#F4511E]/60 text-[10px] font-mono font-bold text-[#FF8A65] uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>PUBLIC LANDING PAGE CONTROL</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-black">WORK PAGE CONTENT &amp; SEO EDITOR</h2>
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                    Manage the hero eyebrow, main heading, highlight text, description paragraph, primary/secondary CTAs, capability strip cards, bottom CTA, and search engine metadata for the public <code class="text-[#FF8A65] font-mono">/work</code> page.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <button type="button" @click="workPageModalOpen = true" class="px-5 py-3 bg-[#F4511E] hover:bg-orange-500 text-white text-xs font-extrabold rounded-xl transition shadow-lg shadow-violet-950/50 flex items-center gap-2 cursor-pointer border border-[#F4511E]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Edit Work Page Content</span>
                </button>
            </div>
        </div>
    </div>

    <!-- SECTION 2: PORTFOLIO PROJECTS MANAGER -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">PORTFOLIO PROJECTS MANAGER</h2>
                <p class="text-xs text-slate-500 mt-0.5">Manage individual case studies, challenge &amp; solution breakdowns, tech stacks, cover images, and project URLs for <code class="text-[#F4511E] font-mono">/work/{slug}</code>. Creating a published project automatically displays it on <code class="text-[#F4511E] font-mono">/work</code>.</p>
            </div>
            <button type="button" @click="openCreateModal()" class="px-4 py-2 bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold rounded-xl transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                <span>+ Add New Portfolio Project</span>
            </button>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200/80">
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <input type="text" x-model="searchQuery" placeholder="Search project title, client, description..." class="w-full sm:w-72 px-3.5 py-2 text-xs border rounded-xl font-mono bg-white">
                
                <select x-model="selectedCategory" class="px-3 py-2 text-xs border rounded-xl font-bold bg-white text-slate-700">
                    <template x-for="cat in categories" :key="cat">
                        <option :value="cat" x-text="cat"></option>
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
                Total Projects: <strong class="text-slate-900" x-text="filteredProjects.length"></strong>
            </div>
        </div>

        <!-- Projects Table -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                        <tr>
                            <th class="px-4 py-3.5">Sort</th>
                            <th class="px-4 py-3.5">Cover Image</th>
                            <th class="px-6 py-3.5">Project Title &amp; Slug</th>
                            <th class="px-4 py-3.5">Category</th>
                            <th class="px-4 py-3.5">Industry</th>
                            <th class="px-4 py-3.5">Featured</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(prj, pIdx) in filteredProjects" :key="prj.id">
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-4 font-mono text-[11px] text-slate-400 font-bold" x-text="prj.sort_order || (pIdx + 1)"></td>
                                <td class="px-4 py-4">
                                    <div class="w-14 h-10 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                        <template x-if="prj.featured_image">
                                            <img :src="getImageUrl(prj.featured_image)" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!prj.featured_image">
                                            <span class="text-[9px] font-mono text-slate-400">No Image</span>
                                        </template>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-extrabold text-slate-900 text-sm" x-text="prj.title"></div>
                                    <div class="text-[10px] font-mono text-slate-400" x-text="'/work/' + prj.slug"></div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-mono bg-orange-50 text-[#F4511E] font-bold border border-orange-100" x-text="prj.category"></span>
                                </td>
                                <td class="px-4 py-4 text-slate-600 font-semibold" x-text="prj.industry || 'Enterprise'"></td>
                                <td class="px-4 py-4">
                                    <form :action="'{{ url('admin/cms/portfolio') }}/' + prj.id + '/toggle-featured'" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase transition cursor-pointer" :class="prj.is_featured ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-500'">
                                            <span x-text="prj.is_featured ? '★ Featured' : '☆ Standard'"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-4">
                                    <form :action="'{{ url('admin/cms/portfolio') }}/' + prj.id + '/toggle-status'" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase transition cursor-pointer" :class="prj.status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700'">
                                            <span x-text="prj.status"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" @click="openEditModal(prj)" class="px-2.5 py-1 bg-orange-100 hover:bg-violet-200 text-[#0B1F3A] text-xs font-bold rounded-lg transition cursor-pointer">Edit</button>
                                        
                                        <form :action="'{{ url('admin/cms/portfolio') }}/' + prj.id + '/duplicate'" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition cursor-pointer">Duplicate</button>
                                        </form>

                                        <form :action="'{{ url('admin/cms/portfolio') }}/' + prj.id" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this portfolio project?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold rounded-lg transition cursor-pointer">&times; Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredProjects.length === 0">
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400 font-mono text-xs">No portfolio projects match your filters.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- MODAL 1: WORK PAGE CONTENT & SEO EDITOR WITH LIVE PREVIEW -->
    <div x-show="workPageModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-6xl w-full flex flex-col max-h-[92vh] overflow-hidden" @click.outside="workPageModalOpen = false">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50 shrink-0">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Edit Public Work Page Content &amp; SEO</h3>
                    <p class="text-[11px] text-slate-500 font-mono">Controls content visible on route: /work</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1 bg-slate-200 p-1 rounded-xl">
                        <button type="button" @click="previewDevice = 'desktop'" :class="previewDevice === 'desktop' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 text-[11px] rounded-lg transition">💻 Desktop</button>
                        <button type="button" @click="previewDevice = 'tablet'" :class="previewDevice === 'tablet' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 text-[11px] rounded-lg transition">📑 Tablet</button>
                        <button type="button" @click="previewDevice = 'mobile'" :class="previewDevice === 'mobile' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 text-[11px] rounded-lg transition">📱 Mobile</button>
                    </div>
                    <button type="button" @click="workPageModalOpen = false" class="px-3 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">Close</button>
                </div>
            </div>

            <form action="{{ route('admin.cms.portfolio.update-work-page') }}" method="POST" class="flex flex-col lg:flex-row flex-1 overflow-hidden">
                @csrf

                <div class="lg:w-1/2 p-6 overflow-y-auto border-b lg:border-b-0 lg:border-r border-slate-200 space-y-6">
                    <h3 class="text-xs font-extrabold uppercase text-[#F4511E] tracking-wider">01. Hero Section Content</h3>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Eyebrow Badge Text</label>
                        <input type="text" name="content[eyebrow]" x-model="workPage.content.eyebrow" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Main Heading</label>
                        <input type="text" name="content[heading]" x-model="workPage.content.heading" class="w-full px-3.5 py-2 text-xs border rounded-xl font-extrabold text-slate-900">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Heading Highlight Phrase</label>
                        <input type="text" name="content[heading_highlight]" x-model="workPage.content.heading_highlight" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold text-[#F4511E]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Description Paragraph</label>
                        <textarea name="content[description]" rows="3" x-model="workPage.content.description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Primary CTA Text</label>
                            <input type="text" name="content[primary_cta_text]" x-model="workPage.content.primary_cta_text" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Primary CTA Link</label>
                            <input type="text" name="content[primary_cta_url]" x-model="workPage.content.primary_cta_url" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Secondary CTA Text</label>
                            <input type="text" name="content[secondary_cta_text]" x-model="workPage.content.secondary_cta_text" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Secondary CTA Link</label>
                            <input type="text" name="content[secondary_cta_url]" x-model="workPage.content.secondary_cta_url" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                        </div>
                    </div>

                    <h3 class="text-xs font-extrabold uppercase text-[#F4511E] tracking-wider pt-4 border-t border-slate-100">Listing Page Hero Images (Portfolio, Featured Projects, Success Stories)</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                            <div class="text-[11px] font-extrabold uppercase text-slate-700">Portfolio Hero</div>
                            <input type="text" name="content[portfolio_hero_image]" x-model="workPage.content.portfolio_hero_image" placeholder="Image path or URL" class="w-full px-2.5 py-1.5 text-xs border rounded-lg font-mono bg-white">
                            <input type="text" name="content[portfolio_hero_alt]" x-model="workPage.content.portfolio_hero_alt" placeholder="Alt text" class="w-full px-2.5 py-1.5 text-xs border rounded-lg bg-white">
                            <select name="content[portfolio_hero_focal]" x-model="workPage.content.portfolio_hero_focal" class="w-full px-2.5 py-1.5 text-xs border rounded-lg bg-white">
                                <option value="object-center">Focal: Center</option>
                                <option value="object-top">Focal: Top</option>
                                <option value="object-bottom">Focal: Bottom</option>
                                <option value="object-left">Focal: Left</option>
                                <option value="object-right">Focal: Right</option>
                            </select>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                            <div class="text-[11px] font-extrabold uppercase text-slate-700">Featured Projects Hero</div>
                            <input type="text" name="content[featured_hero_image]" x-model="workPage.content.featured_hero_image" placeholder="Image path or URL" class="w-full px-2.5 py-1.5 text-xs border rounded-lg font-mono bg-white">
                            <input type="text" name="content[featured_hero_alt]" x-model="workPage.content.featured_hero_alt" placeholder="Alt text" class="w-full px-2.5 py-1.5 text-xs border rounded-lg bg-white">
                            <select name="content[featured_hero_focal]" x-model="workPage.content.featured_hero_focal" class="w-full px-2.5 py-1.5 text-xs border rounded-lg bg-white">
                                <option value="object-center">Focal: Center</option>
                                <option value="object-top">Focal: Top</option>
                                <option value="object-bottom">Focal: Bottom</option>
                                <option value="object-left">Focal: Left</option>
                                <option value="object-right">Focal: Right</option>
                            </select>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                            <div class="text-[11px] font-extrabold uppercase text-slate-700">Success Stories Hero</div>
                            <input type="text" name="content[stories_hero_image]" x-model="workPage.content.stories_hero_image" placeholder="Image path or URL" class="w-full px-2.5 py-1.5 text-xs border rounded-lg font-mono bg-white">
                            <input type="text" name="content[stories_hero_alt]" x-model="workPage.content.stories_hero_alt" placeholder="Alt text" class="w-full px-2.5 py-1.5 text-xs border rounded-lg bg-white">
                            <select name="content[stories_hero_focal]" x-model="workPage.content.stories_hero_focal" class="w-full px-2.5 py-1.5 text-xs border rounded-lg bg-white">
                                <option value="object-center">Focal: Center</option>
                                <option value="object-top">Focal: Top</option>
                                <option value="object-bottom">Focal: Bottom</option>
                                <option value="object-left">Focal: Left</option>
                                <option value="object-right">Focal: Right</option>
                            </select>
                        </div>
                    </div>

                    <h3 class="text-xs font-extrabold uppercase text-[#F4511E] tracking-wider pt-4 border-t border-slate-100">02. Capability Strip Cards</h3>

                    <div class="space-y-3">
                        <label class="block text-xs font-bold uppercase text-slate-700">Capability Strip Cards (Repeater)</label>
                        <div class="space-y-2">
                            <template x-for="(card, cIdx) in workPage.content.cards || []" :key="cIdx">
                                <div class="p-2.5 border rounded-xl bg-slate-50 grid grid-cols-2 gap-2">
                                    <input type="text" :name="'content[cards][' + cIdx + '][title]'" x-model="card.title" placeholder="Title" class="px-2 py-1 text-xs border rounded font-bold">
                                    <input type="text" :name="'content[cards][' + cIdx + '][subtitle]'" x-model="card.subtitle" placeholder="Subtitle" class="px-2 py-1 text-xs border rounded">
                                </div>
                            </template>
                        </div>
                    </div>

                    <h3 class="text-xs font-extrabold uppercase text-[#F4511E] tracking-wider pt-4 border-t border-slate-100">03. Bottom Conversion CTA Section</h3>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Bottom CTA Heading</label>
                        <input type="text" name="content[cta_heading]" x-model="workPage.content.cta_heading" placeholder="Have a custom software or AI requirement?" class="w-full px-3.5 py-2 text-xs border rounded-xl font-extrabold text-slate-900">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Bottom CTA Description</label>
                        <textarea name="content[cta_description]" rows="2" x-model="workPage.content.cta_description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">CTA Button Text</label>
                            <input type="text" name="content[cta_button_text]" x-model="workPage.content.cta_button_text" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">CTA Button Destination Link</label>
                            <input type="text" name="content[cta_button_url]" x-model="workPage.content.cta_button_url" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                        </div>
                    </div>

                    <h3 class="text-xs font-extrabold uppercase text-[#F4511E] tracking-wider pt-4 border-t border-slate-100">04. SEO &amp; Social Metadata</h3>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">SEO Title Tag</label>
                        <input type="text" name="content[seo_title]" x-model="workPage.content.seo_title" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Meta Description</label>
                        <textarea name="content[seo_description]" rows="2" x-model="workPage.content.seo_description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Canonical URL</label>
                        <input type="text" name="content[canonical_url]" x-model="workPage.content.canonical_url" placeholder="https://techgoogly.com/work" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="workPageModalOpen = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl cursor-pointer">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold rounded-xl transition cursor-pointer shadow-xs">Save Work Page Changes</button>
                    </div>
                </div>

                <div class="lg:w-1/2 p-6 bg-slate-900 text-slate-100 overflow-y-auto flex flex-col justify-between space-y-6 border-t lg:border-t-0 border-slate-800">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                            <span class="text-xs font-mono font-bold text-[#FF8A65] uppercase tracking-wider">REALTIME LIVE PREVIEW (/work)</span>
                            <span class="px-2 py-0.5 rounded bg-emerald-950 text-emerald-400 text-[10px] font-mono border border-emerald-800">● Live Viewport</span>
                        </div>

                        <div :class="previewDevice === 'mobile' ? 'max-w-xs mx-auto border-4 border-slate-700 rounded-3xl p-3 bg-white text-slate-900' : (previewDevice === 'tablet' ? 'max-w-md mx-auto border-2 border-slate-700 rounded-2xl p-4 bg-white text-slate-900' : 'w-full bg-white text-slate-900 rounded-2xl p-6 shadow-xl border border-slate-100')">
                            
                            <div class="space-y-4">
                                <span class="px-2.5 py-1 rounded-full bg-orange-50 text-[#F4511E] font-bold text-[10px] uppercase border border-orange-200" x-text="workPage.content?.eyebrow || 'PORTFOLIO'"></span>
                                <h2 class="text-xl font-extrabold text-slate-900 leading-tight" x-text="workPage.content?.heading || ''"></h2>
                                <p class="text-xs text-slate-600 leading-relaxed" x-text="workPage.content?.description || ''"></p>
                                <div class="flex items-center gap-2 pt-2">
                                    <span class="px-4 py-2 rounded-lg bg-[#F4511E] text-white font-bold text-xs" x-text="workPage.content?.primary_cta_text || 'CTA'"></span>
                                    <span class="px-4 py-2 rounded-lg bg-slate-100 text-slate-800 font-bold text-xs border border-slate-200" x-text="workPage.content?.secondary_cta_text || 'CTA'"></span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- MODAL 2: COMPLETE PORTFOLIO CASE STUDY EDITOR -->
    <div x-show="projectModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-4xl w-full flex flex-col max-h-[92vh] overflow-hidden" @click.outside="projectModalOpen = false">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50 shrink-0">
                <div>
                    <h3 class="text-base font-bold text-slate-900" x-text="editingProject.id ? 'Edit Portfolio Case Study: ' + editingProject.title : 'Create New Portfolio Case Study'"></h3>
                    <p class="text-[11px] text-slate-500 font-mono">Full Case Study CMS Editor (/work/{slug})</p>
                </div>
                <button type="button" @click="projectModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>

            <!-- Tab Navigation for Portfolio Editor -->
            <div class="px-6 py-2 bg-slate-100 border-b border-slate-200 flex items-center gap-2 overflow-x-auto text-xs font-bold shrink-0">
                <button type="button" @click="modalTab = 'basic'" :class="modalTab === 'basic' ? 'bg-white text-[#F4511E] shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">A. Basic Info</button>
                <button type="button" @click="modalTab = 'hero'" :class="modalTab === 'hero' ? 'bg-white text-[#F4511E] shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">B. Hero &amp; Media</button>
                <button type="button" @click="modalTab = 'tech'" :class="modalTab === 'tech' ? 'bg-white text-[#F4511E] shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">C. Tech Stack</button>
                <button type="button" @click="modalTab = 'challenge'" :class="modalTab === 'challenge' ? 'bg-white text-[#F4511E] shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">D. Challenge Section</button>
                <button type="button" @click="modalTab = 'solution'" :class="modalTab === 'solution' ? 'bg-white text-[#F4511E] shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">E. Solution &amp; Value</button>
                <button type="button" @click="modalTab = 'related'" :class="modalTab === 'related' ? 'bg-white text-[#F4511E] shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">F. Related Projects</button>
                <button type="button" @click="modalTab = 'seo'" :class="modalTab === 'seo' ? 'bg-white text-[#F4511E] shadow-xs' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">G. SEO</button>
            </div>

            <form :action="editingProject.id ? '{{ url('admin/cms/portfolio') }}/' + editingProject.id : '{{ route('admin.cms.portfolio.store') }}'" method="POST" class="p-6 overflow-y-auto space-y-6 flex-1">
                @csrf
                <template x-if="editingProject.id">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <!-- TAB A: BASIC INFORMATION -->
                <div x-show="modalTab === 'basic'" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Project Title *</label>
                            <input type="text" name="title" x-model="editingProject.title" @input="if(!editingProject.id) editingProject.slug = slugify($event.target.value)" required class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">URL Slug</label>
                            <input type="text" name="slug" x-model="editingProject.slug" placeholder="fintech-wealth-analytics-platform" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Category *</label>
                            <select name="category" x-model="editingProject.category" required class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold bg-white">
                                <option value="Web & Platforms">Web &amp; Platforms</option>
                                <option value="Mobile Apps">Mobile Apps</option>
                                <option value="AI & Automation">AI &amp; Automation</option>
                                <option value="SaaS & Enterprise">SaaS &amp; Enterprise</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Industry Sector</label>
                            <input type="text" name="industry" x-model="editingProject.industry" placeholder="Finance & FinTech" class="w-full px-3.5 py-2 text-xs border rounded-xl">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Client / System Name</label>
                            <input type="text" name="client_name" x-model="editingProject.client_name" placeholder="Apex Wealth Global" class="w-full px-3.5 py-2 text-xs border rounded-xl">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Short Description (Summary Card Copy)</label>
                        <textarea name="short_description" rows="2" x-model="editingProject.short_description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Publication Status</label>
                            <select name="status" x-model="editingProject.status" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold bg-white">
                                <option value="published">Published (Automatically visible on /work)</option>
                                <option value="draft">Draft (Admin only)</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_featured" value="1" :checked="editingProject.is_featured" @change="editingProject.is_featured = $event.target.checked" class="w-4 h-4 text-[#F4511E] rounded">
                                <span class="text-xs font-bold text-slate-800">Mark as Featured Project</span>
                            </label>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-orange-50/70 border border-orange-200/80 space-y-2.5">
                        <div class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A]">Display This Project On:</div>
                        <div class="flex flex-wrap items-center gap-5">
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="show_on_case_studies" value="1" :checked="editingProject.show_on_case_studies" @change="editingProject.show_on_case_studies = $event.target.checked" class="w-4 h-4 text-[#F4511E] rounded">
                                <span class="text-xs font-bold text-slate-800">Case Studies</span>
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="show_on_portfolio" value="1" :checked="editingProject.show_on_portfolio" @change="editingProject.show_on_portfolio = $event.target.checked" class="w-4 h-4 text-[#F4511E] rounded">
                                <span class="text-xs font-bold text-slate-800">Portfolio</span>
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="show_on_featured" value="1" :checked="editingProject.show_on_featured" @change="editingProject.show_on_featured = $event.target.checked" class="w-4 h-4 text-[#F4511E] rounded">
                                <span class="text-xs font-bold text-slate-800">Featured Projects</span>
                            </label>
                        </div>
                        <p class="text-[11px] text-slate-500">Only published projects checked for a destination appear on that public Work page.</p>
                    </div>
                </div>

                <!-- TAB B: HERO & MEDIA -->
                <div x-show="modalTab === 'hero'" class="space-y-4">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                        <label class="block text-xs font-bold uppercase text-slate-700">Main Cover Image (Central Media Library Only)</label>
                        <input type="hidden" name="featured_image" x-model="editingProject.featured_image">
                        
                        <div class="flex items-center gap-4">
                            <div class="w-28 h-20 rounded-xl bg-white border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                <template x-if="editingProject.featured_image">
                                    <img :src="getImageUrl(editingProject.featured_image)" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!editingProject.featured_image">
                                    <span class="text-[10px] text-slate-400 font-mono">No Image</span>
                                </template>
                            </div>
                            <div class="space-y-1.5">
                                <button type="button" @click="openMediaPicker('featured_image')" class="px-3.5 py-1.5 bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold rounded-xl transition shadow-xs flex items-center gap-1.5">
                                    <span>Choose from Central Media Library</span>
                                </button>
                                <button type="button" x-show="editingProject.featured_image" @click="editingProject.featured_image = ''" class="text-[11px] font-bold text-rose-600 hover:underline block">Remove Image</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-600 mb-0.5">Image Alt Text (SEO)</label>
                                <input type="text" name="image_alt" x-model="editingProject.image_alt" placeholder="FinTech Wealth Analytics Platform Dashboard engineered by Tech Googly" class="w-full px-3 py-1.5 text-xs border rounded-lg">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-600 mb-0.5">Hero Focal Position</label>
                                <select name="hero_focal_position" x-model="editingProject.hero_focal_position" class="w-full px-3 py-1.5 text-xs border rounded-lg bg-white">
                                    <option value="object-center">Center</option>
                                    <option value="object-top">Top</option>
                                    <option value="object-bottom">Bottom</option>
                                    <option value="object-left">Left</option>
                                    <option value="object-right">Right</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Hero CTA Button Text</label>
                            <input type="text" name="hero_cta_text" x-model="editingProject.hero_cta_text" placeholder="Discuss a Similar Project →" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Completion Date</label>
                            <input type="date" name="completion_date" x-model="editingProject.completion_date" class="w-full px-3.5 py-2 text-xs border rounded-xl">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-200">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-600 mb-1">Thumbnail Image Path</label>
                            <div class="flex gap-1.5">
                                <input type="text" name="thumbnail_image" x-model="editingProject.thumbnail_image" placeholder="uploads/cms/..." class="w-full px-2.5 py-1.5 text-xs border rounded-lg bg-white">
                                <button type="button" @click="openMediaPicker('thumbnail_image')" class="px-2.5 py-1.5 bg-[#0B1F3A] text-white text-[10px] font-bold rounded-lg shrink-0">Pick</button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-600 mb-1">Banner Image Path</label>
                            <div class="flex gap-1.5">
                                <input type="text" name="banner_image" x-model="editingProject.banner_image" placeholder="uploads/cms/..." class="w-full px-2.5 py-1.5 text-xs border rounded-lg bg-white">
                                <button type="button" @click="openMediaPicker('banner_image')" class="px-2.5 py-1.5 bg-[#0B1F3A] text-white text-[10px] font-bold rounded-lg shrink-0">Pick</button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-600 mb-1">Client Logo Path</label>
                            <div class="flex gap-1.5">
                                <input type="text" name="client_logo" x-model="editingProject.client_logo" placeholder="uploads/cms/..." class="w-full px-2.5 py-1.5 text-xs border rounded-lg bg-white">
                                <button type="button" @click="openMediaPicker('client_logo')" class="px-2.5 py-1.5 bg-[#0B1F3A] text-white text-[10px] font-bold rounded-lg shrink-0">Pick</button>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">App Store URL</label>
                            <input type="url" name="app_store_url" x-model="editingProject.app_store_url" placeholder="https://apps.apple.com/..." class="w-full px-3.5 py-2 text-xs border rounded-xl">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Play Store URL</label>
                            <input type="url" name="play_store_url" x-model="editingProject.play_store_url" placeholder="https://play.google.com/..." class="w-full px-3.5 py-2 text-xs border rounded-xl">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Featured Priority</label>
                            <input type="number" name="featured_priority" x-model="editingProject.featured_priority" class="w-full px-3.5 py-2 text-xs border rounded-xl">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Services Provided (comma-separated)</label>
                            <input type="text" name="services" x-model="editingProject.services" placeholder="Custom Software, UI/UX Design, Cloud DevOps" class="w-full px-3.5 py-2 text-xs border rounded-xl">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Gallery Image Paths (one per line or comma-separated)</label>
                            <textarea name="gallery" x-model="editingProject.gallery" rows="2" placeholder="uploads/cms/portfolio/gallery-1.webp" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 hidden">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Hero CTA Button Link</label>
                            <input type="text" name="hero_cta_url" x-model="editingProject.hero_cta_url" placeholder="/contact" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                        </div>
                    </div>
                </div>

                <!-- TAB C: TECH STACK -->
                <div x-show="modalTab === 'tech'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Technology Stack Badges (Comma-separated)</label>
                        <input type="text" name="technologies" :value="Array.isArray(editingProject.technologies) ? editingProject.technologies.join(', ') : editingProject.technologies" @input="editingProject.technologies = $event.target.value" placeholder="Laravel 12, React, Redis, MySQL, REST API" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                    </div>
                    <div class="flex flex-wrap gap-2 pt-2">
                        <template x-for="techItem in (Array.isArray(editingProject.technologies) ? editingProject.technologies : (editingProject.technologies || '').split(','))" :key="techItem">
                            <span x-show="techItem.trim()" class="px-3 py-1 bg-orange-50 text-[#F4511E] text-xs font-mono font-bold rounded-lg border border-orange-200" x-text="techItem.trim()"></span>
                        </template>
                    </div>
                </div>

                <!-- TAB D: TECHNICAL CHALLENGE -->
                <div x-show="modalTab === 'challenge'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Challenge Section Heading</label>
                        <input type="text" name="challenge_heading" x-model="editingProject.challenge_heading" placeholder="Addressing Complex Enterprise Constraints" class="w-full px-3.5 py-2 text-xs border rounded-xl font-extrabold text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Challenge Description Paragraph</label>
                        <textarea name="challenge" rows="3" x-model="editingProject.challenge" placeholder="Financial advisors required instantaneous portfolio valuation summaries across multi-currency asset classes..." class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <div class="space-y-3 pt-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold uppercase text-slate-700">Problem &amp; Bottleneck Analysis Cards (Repeater)</label>
                            <button type="button" @click="addChallengeCard()" class="px-2.5 py-1 bg-orange-100 hover:bg-violet-200 text-[#0B1F3A] text-xs font-bold rounded-lg transition">+ Add Card</button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(cCard, cIdx) in editingProject.challenge_cards || []" :key="cIdx">
                                <div class="p-3 border rounded-xl bg-slate-50 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <input type="text" :name="'challenge_cards[' + cIdx + '][title]'" x-model="cCard.title" placeholder="Card Title (e.g. Scalability & Latency)" class="w-full px-3 py-1.5 text-xs border rounded-lg font-bold">
                                        <button type="button" @click="removeChallengeCard(cIdx)" class="ml-2 text-rose-600 font-bold text-xs hover:underline">&times;</button>
                                    </div>
                                    <textarea :name="'challenge_cards[' + cIdx + '][description]'" rows="2" x-model="cCard.description" placeholder="Card Description copy..." class="w-full px-3 py-1.5 text-xs border rounded-lg"></textarea>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- TAB E: SOLUTION & VALUE -->
                <div x-show="modalTab === 'solution'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Solution Section Heading</label>
                        <input type="text" name="solution_heading" x-model="editingProject.solution_heading" placeholder="Designed Around Core Business Workflows" class="w-full px-3.5 py-2 text-xs border rounded-xl font-extrabold text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Solution Description Paragraph</label>
                        <textarea name="solution" rows="3" x-model="editingProject.solution" placeholder="Decoupled architecture featuring Redis cache layers for price feeds, indexed MySQL database schemas..." class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Business Value &amp; Outcomes (Highlighted Box)</label>
                        <textarea name="business_value" rows="3" x-model="editingProject.business_value" placeholder="Achieved 99.99% uptime and sub-200ms page load times across 100,000+ daily active advisor sessions." class="w-full px-3.5 py-2 text-xs border rounded-xl font-medium"></textarea>
                    </div>
                </div>

                <!-- TAB F: RELATED CASE STUDIES -->
                <div x-show="modalTab === 'related'" class="space-y-4">
                    <p class="text-xs text-slate-600">Select specific portfolio case studies to feature at the bottom of this detail page. If left empty, related case studies from the same category are displayed automatically.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-56 overflow-y-auto p-3 border rounded-xl bg-slate-50">
                        <template x-for="rPrj in allProjectsList" :key="rPrj.id">
                            <label x-show="rPrj.id !== editingProject.id" class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200 text-xs cursor-pointer hover:border-orange-200">
                                <input type="checkbox" :value="rPrj.id" :checked="Array.isArray(editingProject.related_project_ids) && editingProject.related_project_ids.includes(rPrj.id)" @change="toggleRelatedProject(rPrj.id)" class="w-4 h-4 text-[#F4511E] rounded">
                                <span class="font-bold text-slate-800 truncate" x-text="rPrj.title"></span>
                            </label>
                        </template>
                    </div>
                </div>

                <!-- TAB G: SEO SETTINGS -->
                <div x-show="modalTab === 'seo'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">SEO Title Tag</label>
                        <input type="text" name="seo_title" x-model="editingProject.seo_title" placeholder="FinTech Wealth Analytics Platform | Tech Googly Case Study" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Meta Description</label>
                        <textarea name="seo_description" rows="3" x-model="editingProject.seo_description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                    <button type="button" @click="projectModalOpen = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold rounded-xl transition cursor-pointer shadow-xs">Save Case Study</button>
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
                        <div @click="selectMedia(mItem)" class="group relative rounded-xl border border-slate-200 overflow-hidden bg-slate-50 cursor-pointer hover:border-[#F4511E] hover:shadow-md transition">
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
    Alpine.data('portfolioCmsEditor', function(initialWorkPage, initialProjects, initialAllProjectsList, initialCategories, initialIndustries) {
        return {
            workPageModalOpen: false,
            projectModalOpen: false,

            workPage: initialWorkPage,
            projects: initialProjects,
            allProjectsList: initialAllProjectsList,
            categories: initialCategories,
            industries: initialIndustries,

            previewDevice: 'desktop',
            searchQuery: '',
            selectedCategory: 'All',
            selectedStatus: 'All',

            modalTab: 'basic',
            editingProject: {},

            // Media Library Picker state
            mediaModalOpen: false,
            mediaTargetField: null,
            mediaItems: [],
            mediaLoading: false,
            mediaSearch: '',

            get filteredProjects() {
                var self = this;
                return this.projects.filter(function(prj) {
                    var matchSearch = !self.searchQuery || 
                        prj.title.toLowerCase().indexOf(self.searchQuery.toLowerCase()) > -1 ||
                        (prj.client_name && prj.client_name.toLowerCase().indexOf(self.searchQuery.toLowerCase()) > -1);
                    var matchCategory = self.selectedCategory === 'All' || prj.category === self.selectedCategory;
                    var matchStatus = self.selectedStatus === 'All' || prj.status === self.selectedStatus;
                    return matchSearch && matchCategory && matchStatus;
                });
            },

            slugify: function(str) {
                return str.toLowerCase().replace(/[^\w ]+/g, '').replace(/ +/g, '-');
            },

            openCreateModal: function() {
                this.modalTab = 'basic';
                this.editingProject = {
                    title: '',
                    slug: '',
                    category: 'Web & Platforms',
                    industry: 'Finance & FinTech',
                    client_name: 'Apex Wealth Global',
                    short_description: 'High-concurrency wealth reporting platform concept engineered with Laravel 12 and React.',
                    description: '',
                    challenge_heading: 'Addressing Complex Enterprise Constraints',
                    challenge: 'Financial advisors required instantaneous portfolio valuation summaries across multi-currency asset classes without experiencing database locks during peak market open hours.',
                    challenge_cards: [
                        { title: 'Scalability & Latency', description: 'Eliminating database bottlenecks, optimizing query execution, and ensuring zero downtime.' },
                        { title: 'Security & Compliance', description: 'End-to-end data encryption across dynamic API endpoints, webhooks, and storage nodes.' }
                    ],
                    solution_heading: 'Designed Around Core Business Workflows',
                    solution: 'Decoupled architecture featuring Redis cache layers for price feeds, indexed MySQL database schemas, and background queue workers handling dynamic PDF statement rendering.',
                    technical_approach: '',
                    results: '',
                    business_value: 'Achieved 99.99% uptime and sub-200ms page load times across 100,000+ daily active advisor sessions.',
                    technologies: ['Laravel 12', 'React', 'Redis', 'MySQL', 'REST API'],
                    related_project_ids: [],
                    featured_image: '',
                    thumbnail_image: '',
                    banner_image: '',
                    client_logo: '',
                    app_store_url: '',
                    play_store_url: '',
                    completion_date: '',
                    featured_priority: 0,
                    services: '',
                    gallery: '',
                    image_alt: '',
                    hero_focal_position: 'object-center',
                    hero_cta_text: 'Discuss a Similar Project →',
                    hero_cta_url: '/contact',
                    status: 'published',
                    is_featured: false,
                    show_on_case_studies: false,
                    show_on_portfolio: true,
                    show_on_featured: false
                };
                this.projectModalOpen = true;
            },

            openEditModal: function(project) {
                this.modalTab = 'basic';
                this.editingProject = JSON.parse(JSON.stringify(project));
                if (!this.editingProject.challenge_cards) {
                    this.editingProject.challenge_cards = [
                        { title: 'Scalability & Latency', description: 'Eliminating database bottlenecks, optimizing query execution, and ensuring zero downtime.' },
                        { title: 'Security & Compliance', description: 'End-to-end data encryption across dynamic API endpoints, webhooks, and storage nodes.' }
                    ];
                }
                if (!this.editingProject.related_project_ids) {
                    this.editingProject.related_project_ids = [];
                }
                if (Array.isArray(this.editingProject.services)) {
                    this.editingProject.services = this.editingProject.services.join(', ');
                }
                if (Array.isArray(this.editingProject.gallery)) {
                    this.editingProject.gallery = this.editingProject.gallery.join("\n");
                }
                if (this.editingProject.completion_date && this.editingProject.completion_date.length > 10) {
                    this.editingProject.completion_date = this.editingProject.completion_date.slice(0, 10);
                }
                this.projectModalOpen = true;
            },

            addChallengeCard: function() {
                if (!this.editingProject.challenge_cards) {
                    this.editingProject.challenge_cards = [];
                }
                this.editingProject.challenge_cards.push({ title: '', description: '' });
            },

            removeChallengeCard: function(index) {
                this.editingProject.challenge_cards.splice(index, 1);
            },

            toggleRelatedProject: function(id) {
                if (!Array.isArray(this.editingProject.related_project_ids)) {
                    this.editingProject.related_project_ids = [];
                }
                var idx = this.editingProject.related_project_ids.indexOf(id);
                if (idx > -1) {
                    this.editingProject.related_project_ids.splice(idx, 1);
                } else {
                    this.editingProject.related_project_ids.push(id);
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
                if (this.mediaTargetField && this.editingProject) {
                    this.editingProject[this.mediaTargetField] = item.path;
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
