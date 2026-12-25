@extends('admin.layouts.app')
@section('title', 'Homepage CMS Management')
@section('content')
<div class="space-y-8" x-data="homepageCmsEditor(@js($sections), @js($entities))">

    <!-- Header / Title -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Homepage CMS Management</h1>
            <p class="text-xs text-slate-500 mt-1">Full content-level management, repeaters, Media Library image pickers, entity relationships, and responsive live section preview for all 16 homepage sections.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-xs">
                <span>Preview Public Homepage</span>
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

    <!-- Homepage Sections Cards List -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-extrabold uppercase text-slate-800 tracking-wider">Homepage Sections (Render Order)</h2>
            <span class="text-xs text-slate-400 font-mono">16 Sections Total</span>
        </div>

        <div class="space-y-3">
            @foreach($sections as $index => $sec)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 hover:bg-slate-50 transition flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-violet-100 text-violet-800 font-mono font-extrabold text-xs flex items-center justify-center shrink-0">
                            {{ $sec->sort_order }}
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-extrabold text-slate-900 text-sm">{{ $sec->title }}</h3>
                                <span class="font-mono text-[10px] text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">[{{ $sec->section_key }}]</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5 truncate max-w-lg">
                                {{ $sec->getField('heading', $sec->getField('title', 'Homepage content section')) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto justify-between sm:justify-end">
                        <!-- Toggle Status -->
                        <form action="{{ route('admin.cms.homepage.toggle', $sec) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 rounded text-[11px] font-bold uppercase transition {{ $sec->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}">
                                {{ $sec->is_active ? '● Active' : '○ Hidden' }}
                            </button>
                        </form>

                        <!-- Edit Content Button -->
                        <button type="button" @click="openModal({{ $sec->id }})" class="px-3.5 py-1.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-lg transition shadow-xs cursor-pointer flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>Edit Content</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- SIDE-BY-SIDE SPLIT EDIT & RESPONSIVE LIVE PREVIEW MODAL -->
    <div x-show="activeModalSection !== null" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-6xl w-full flex flex-col max-h-[92vh] overflow-hidden" @click.away="closeModal()">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50 shrink-0">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-violet-600 text-white font-mono font-bold text-xs flex items-center justify-center" x-text="activeModalSection ? activeModalSection.sort_order : ''"></span>
                    <div>
                        <h3 class="text-base font-bold text-slate-900" x-text="activeModalSection ? 'Edit Section: ' + activeModalSection.title : ''"></h3>
                        <span class="text-[10px] font-mono text-slate-400" x-text="activeModalSection ? 'Section Key: ' + activeModalSection.section_key : ''"></span>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <!-- Responsive Viewport Mode Toggle -->
                    <div class="flex items-center gap-1 bg-slate-200 p-1 rounded-xl">
                        <button type="button" @click="previewDevice = 'desktop'" :class="previewDevice === 'desktop' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 text-[11px] rounded-lg transition">💻 Desktop</button>
                        <button type="button" @click="previewDevice = 'tablet'" :class="previewDevice === 'tablet' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 text-[11px] rounded-lg transition">📑 Tablet</button>
                        <button type="button" @click="previewDevice = 'mobile'" :class="previewDevice === 'mobile' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 text-[11px] rounded-lg transition">📱 Mobile</button>
                    </div>
                    <button type="button" @click="closeModal()" class="px-3 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">Close</button>
                </div>
            </div>

            <!-- Modal Body Split Grid (Left: Editor Form | Right: Instant Live Section Preview) -->
            <template x-if="activeModalSection !== null">
                <form :action="'{{ url('admin/cms/homepage') }}/' + activeModalSection.id" method="POST" class="flex flex-col lg:flex-row flex-1 overflow-hidden">
                    @csrf
                    @method('PUT')

                    <!-- LEFT COLUMN: FORM EDITOR (50% WIDTH) -->
                    <div class="lg:w-1/2 p-6 overflow-y-auto border-b lg:border-b-0 lg:border-r border-slate-200 space-y-6">
                        
                        <div class="grid grid-cols-3 gap-4 pb-4 border-b border-slate-100">
                            <div class="col-span-2">
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Section Title *</label>
                                <input type="text" name="title" x-model="activeModalSection.title" required class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Visibility</label>
                                <label class="inline-flex items-center gap-2 pt-2 cursor-pointer">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" :checked="activeModalSection.is_active" @change="activeModalSection.is_active = $event.target.checked" class="w-4 h-4 text-violet-600 rounded">
                                    <span class="text-xs font-bold text-slate-800">Visible</span>
                                </label>
                            </div>
                        </div>

                        <!-- 01 HERO SECTION FORM -->
                        <template x-if="activeModalSection.section_key === 'hero'">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Eyebrow Badge Text</label>
                                    <input type="text" name="content[eyebrow]" x-model="activeModalSection.content.eyebrow" class="w-full px-3.5 py-2 text-xs border rounded-xl">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Main Heading</label>
                                    <input type="text" name="content[heading]" x-model="activeModalSection.content.heading" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Heading Highlight Phrase</label>
                                    <input type="text" name="content[heading_highlight]" x-model="activeModalSection.content.heading_highlight" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold text-violet-700">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Description Paragraph</label>
                                    <textarea name="content[description]" rows="3" x-model="activeModalSection.content.description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Primary CTA Label</label>
                                        <input type="text" name="content[primary_cta_text]" x-model="activeModalSection.content.primary_cta_text" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Primary CTA Destination</label>
                                        <input type="text" name="content[primary_cta_url]" x-model="activeModalSection.content.primary_cta_url" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Secondary CTA Label</label>
                                        <input type="text" name="content[secondary_cta_text]" x-model="activeModalSection.content.secondary_cta_text" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Secondary CTA Destination</label>
                                        <input type="text" name="content[secondary_cta_url]" x-model="activeModalSection.content.secondary_cta_url" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                                    </div>
                                </div>

                                <!-- HERO MOCKUP CARD LABELS -->
                                <div class="p-3 bg-slate-50 border rounded-xl space-y-3">
                                    <label class="block text-xs font-bold uppercase text-slate-700">Hero Mockup & Visual Card Controls</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="text" name="content[mockup_title]" x-model="activeModalSection.content.mockup_title" placeholder="Mockup Title" class="px-2.5 py-1.5 text-xs border rounded-lg">
                                        <input type="text" name="content[mockup_badge]" x-model="activeModalSection.content.mockup_badge" placeholder="Mockup Badge" class="px-2.5 py-1.5 text-xs border rounded-lg">
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="text" name="content[mobile_title]" x-model="activeModalSection.content.mobile_title" placeholder="Mobile Portal Title" class="px-2.5 py-1.5 text-xs border rounded-lg">
                                        <input type="text" name="content[mobile_alert]" x-model="activeModalSection.content.mobile_alert" placeholder="Mobile Push Alert" class="px-2.5 py-1.5 text-xs border rounded-lg">
                                    </div>
                                </div>

                                <!-- HERO TRUST ITEMS REPEATER -->
                                <div class="space-y-3 pt-3 border-t border-slate-100">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-xs font-bold uppercase text-slate-700">Hero Bottom Trust Items (Repeater)</label>
                                        <button type="button" @click="addRepeater('trust_items', {title: 'New Trust Item'})" class="px-2.5 py-1 bg-violet-100 hover:bg-violet-200 text-violet-800 text-[11px] font-bold rounded-lg transition">+ Add Trust Item</button>
                                    </div>
                                    <div class="space-y-2">
                                        <template x-for="(tItem, tIdx) in activeModalSection.content.trust_items || []" :key="tIdx">
                                            <div class="p-2.5 border rounded-xl bg-slate-50 flex items-center gap-2">
                                                <input type="text" :name="'content[trust_items][' + tIdx + '][title]'" x-model="tItem.title" placeholder="Trust Statement Title" class="w-full px-2.5 py-1.5 text-xs border rounded-lg font-bold">
                                                <button type="button" @click="removeRepeater('trust_items', tIdx)" class="text-rose-600 hover:text-rose-800 text-xs font-bold shrink-0">&times; Delete</button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- 02 CAPABILITY STRIP REPEATER FORM -->
                        <template x-if="activeModalSection.section_key === 'capability_strip'">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-bold uppercase text-slate-700">Capability Cards Repeater</label>
                                    <button type="button" @click="addRepeater('cards', {title: 'New Card', subtitle: 'Subtitle', color: 'violet'})" class="px-2.5 py-1 bg-violet-100 hover:bg-violet-200 text-violet-800 text-[11px] font-bold rounded-lg transition">+ Add Card</button>
                                </div>
                                <div class="space-y-3">
                                    <template x-for="(card, cIdx) in activeModalSection.content.cards || []" :key="cIdx">
                                        <div class="p-3 border rounded-xl bg-slate-50 space-y-2 relative group">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[10px] font-mono font-bold text-slate-500" x-text="'Card #' + (cIdx + 1)"></span>
                                                <button type="button" @click="removeRepeater('cards', cIdx)" class="text-rose-600 hover:text-rose-800 text-xs font-bold">&times; Delete</button>
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <input type="text" :name="'content[cards][' + cIdx + '][title]'" x-model="card.title" placeholder="Card Title" class="px-2.5 py-1.5 text-xs border rounded-lg font-bold">
                                                <input type="text" :name="'content[cards][' + cIdx + '][subtitle]'" x-model="card.subtitle" placeholder="Subtitle" class="px-2.5 py-1.5 text-xs border rounded-lg">
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <!-- 03 EDITORIAL BANNER & WHY US (MEDIA PICKER + REPEATER) -->
                        <template x-if="activeModalSection.section_key === 'editorial_banner' || activeModalSection.section_key === 'why_us'">
                            <div class="space-y-4">
                                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                                    <label class="block text-xs font-bold uppercase text-slate-700">Section Image (Media Library Only)</label>
                                    <input type="hidden" name="content[image]" x-model="activeModalSection.content.image">
                                    
                                    <div class="flex items-center gap-4">
                                        <div class="w-20 h-20 rounded-xl bg-white border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                            <template x-if="activeModalSection.content?.image">
                                                <img :src="getImageUrl(activeModalSection.content.image)" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!activeModalSection.content?.image">
                                                <span class="text-[10px] text-slate-400 font-mono">No Image</span>
                                            </template>
                                        </div>
                                        <div class="space-y-1.5">
                                            <button type="button" @click="openMediaPicker('image')" class="px-3.5 py-1.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition shadow-xs flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <span>Choose from Media Library</span>
                                            </button>
                                            <button type="button" x-show="activeModalSection.content?.image" @click="activeModalSection.content.image = ''" class="text-[11px] font-bold text-rose-600 hover:underline block">Remove Image</button>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Main Heading</label>
                                    <input type="text" name="content[heading]" x-model="activeModalSection.content.heading" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Description</label>
                                    <textarea name="content[description]" rows="3" x-model="activeModalSection.content.description" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                                </div>
                            </div>
                        </template>

                        <!-- FEATURED ENTERPRISE WORK (CASE STUDIES REPEATER + MEDIA PICKER) -->
                        <template x-if="activeModalSection.section_key === 'featured_work'">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Section Pill</label>
                                    <input type="text" name="content[pill]" x-model="activeModalSection.content.pill" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Section Heading</label>
                                    <input type="text" name="content[heading]" x-model="activeModalSection.content.heading" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Section Subtitle</label>
                                    <textarea name="content[subtitle]" rows="2" x-model="activeModalSection.content.subtitle" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                                </div>

                                <div class="space-y-3 pt-3 border-t border-slate-100">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-xs font-extrabold uppercase text-slate-800">Case Studies Cards (Repeater)</label>
                                        <button type="button" @click="addRepeater('items', {title: 'New Case Study', category: 'Enterprise Solution', description: 'Description', tech_stack: 'Laravel / React', image: '', cta_text: 'Read Technical Case Study →', url: '/work'})" class="px-3 py-1 bg-violet-600 hover:bg-violet-700 text-white text-[11px] font-bold rounded-lg transition">+ Add Case Study</button>
                                    </div>
                                    
                                    <div class="space-y-4">
                                        <template x-for="(cItem, csIdx) in activeModalSection.content.items || []" :key="csIdx">
                                            <div class="p-4 border rounded-2xl bg-slate-50 space-y-3 relative group">
                                                <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                                                    <span class="text-xs font-mono font-bold text-violet-700" x-text="'Case Study #' + (csIdx + 1)"></span>
                                                    <div class="flex items-center gap-2">
                                                        <button type="button" x-show="csIdx > 0" @click="moveRepeater('items', csIdx, csIdx - 1)" class="text-[11px] text-slate-600 hover:text-slate-900 font-bold">&uarr; Up</button>
                                                        <button type="button" x-show="csIdx < (activeModalSection.content.items.length - 1)" @click="moveRepeater('items', csIdx, csIdx + 1)" class="text-[11px] text-slate-600 hover:text-slate-900 font-bold">&darr; Down</button>
                                                        <button type="button" @click="removeRepeater('items', csIdx)" class="text-rose-600 hover:text-rose-800 text-xs font-bold ml-2">&times; Delete</button>
                                                    </div>
                                                </div>

                                                <!-- IMAGE PICKER FOR CASE STUDY ITEM -->
                                                <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-2">
                                                    <label class="block text-[11px] font-bold uppercase text-slate-700">Case Study Image (Media Library Only)</label>
                                                    <input type="hidden" :name="'content[items][' + csIdx + '][image]'" x-model="cItem.image">
                                                    
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-16 h-16 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                                            <template x-if="cItem.image">
                                                                <img :src="getImageUrl(cItem.image)" class="w-full h-full object-cover">
                                                            </template>
                                                            <template x-if="!cItem.image">
                                                                <span class="text-[9px] text-slate-400 font-mono text-center px-1">No Image</span>
                                                            </template>
                                                        </div>
                                                        <div class="space-y-1">
                                                            <button type="button" @click="openMediaPicker('image', 'items', csIdx)" class="px-2.5 py-1 bg-violet-100 hover:bg-violet-200 text-violet-800 text-xs font-bold rounded-lg transition flex items-center gap-1">
                                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                                <span>Select Image</span>
                                                            </button>
                                                            <button type="button" x-show="cItem.image" @click="cItem.image = ''" class="text-[10px] font-bold text-rose-600 hover:underline block">Remove</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-600 mb-0.5">Project Title</label>
                                                        <input type="text" :name="'content[items][' + csIdx + '][title]'" x-model="cItem.title" placeholder="Title" class="w-full px-2.5 py-1.5 text-xs border rounded-lg font-bold">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-600 mb-0.5">Category / Industry</label>
                                                        <input type="text" :name="'content[items][' + csIdx + '][category]'" x-model="cItem.category" placeholder="Category" class="w-full px-2.5 py-1.5 text-xs border rounded-lg">
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="block text-[10px] font-bold uppercase text-slate-600 mb-0.5">Description</label>
                                                    <textarea :name="'content[items][' + csIdx + '][description]'" rows="2" x-model="cItem.description" placeholder="Description" class="w-full px-2.5 py-1.5 text-xs border rounded-lg"></textarea>
                                                </div>

                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-600 mb-0.5">Tech Stack</label>
                                                        <input type="text" :name="'content[items][' + csIdx + '][tech_stack]'" x-model="cItem.tech_stack" placeholder="Laravel / React" class="w-full px-2.5 py-1.5 text-xs border rounded-lg font-mono">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-600 mb-0.5">Image Alt Text</label>
                                                        <input type="text" :name="'content[items][' + csIdx + '][image_alt]'" x-model="cItem.image_alt" placeholder="Alt description" class="w-full px-2.5 py-1.5 text-xs border rounded-lg">
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-600 mb-0.5">CTA Text</label>
                                                        <input type="text" :name="'content[items][' + csIdx + '][cta_text]'" x-model="cItem.cta_text" placeholder="Read Technical Case Study →" class="w-full px-2.5 py-1.5 text-xs border rounded-lg font-bold">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-600 mb-0.5">Destination URL</label>
                                                        <input type="text" :name="'content[items][' + csIdx + '][url]'" x-model="cItem.url" placeholder="/work/slug" class="w-full px-2.5 py-1.5 text-xs border rounded-lg font-mono">
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- CTA SECTION FORM -->
                        <template x-if="activeModalSection.section_key === 'cta'">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Heading Title</label>
                                    <input type="text" name="content[heading]" x-model="activeModalSection.content.heading" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Heading Highlight</label>
                                    <input type="text" name="content[heading_highlight]" x-model="activeModalSection.content.heading_highlight" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold text-violet-700">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Subtitle Paragraph</label>
                                    <textarea name="content[subtitle]" rows="2" x-model="activeModalSection.content.subtitle" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Button Text</label>
                                        <input type="text" name="content[button_text]" x-model="activeModalSection.content.button_text" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Button Destination URL</label>
                                        <input type="text" name="content[button_url]" x-model="activeModalSection.content.button_url" class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- GENERIC FALLBACK CONTENT FIELDS -->
                        <template x-if="!['hero','capability_strip','editorial_banner','why_us','services','capabilities_matrix','blueprint','featured_work','cta'].includes(activeModalSection.section_key)">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Pill Label</label>
                                    <input type="text" name="content[pill]" x-model="activeModalSection.content.pill" class="w-full px-3.5 py-2 text-xs border rounded-xl">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Heading</label>
                                    <input type="text" name="content[heading]" x-model="activeModalSection.content.heading" class="w-full px-3.5 py-2 text-xs border rounded-xl font-bold">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Subtitle</label>
                                    <textarea name="content[subtitle]" rows="2" x-model="activeModalSection.content.subtitle" class="w-full px-3.5 py-2 text-xs border rounded-xl"></textarea>
                                </div>
                            </div>
                        </template>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                            <button type="button" @click="closeModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl cursor-pointer">Cancel</button>
                            <button type="submit" class="px-5 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition cursor-pointer shadow-xs">Save Section Changes</button>
                        </div>

                    </div>

                    <!-- RIGHT COLUMN: RESPONSIVE REALTIME INSTANT LIVE PREVIEW (50% WIDTH) -->
                    <div class="lg:w-1/2 p-6 bg-slate-900 text-slate-100 overflow-y-auto flex flex-col justify-between space-y-6 border-t lg:border-t-0 border-slate-800">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                                <span class="text-xs font-mono font-bold text-violet-400 uppercase tracking-wider">INSTANT LIVE PREVIEW</span>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-emerald-950 text-emerald-400 text-[10px] font-mono border border-emerald-800">● Live State</span>
                                </div>
                            </div>

                            <!-- VIEWPORT CONTAINER CONTAINER -->
                            <div :class="previewDevice === 'mobile' ? 'max-w-xs mx-auto border-4 border-slate-700 rounded-3xl p-3 bg-white text-slate-900' : (previewDevice === 'tablet' ? 'max-w-md mx-auto border-2 border-slate-700 rounded-2xl p-4 bg-white text-slate-900' : 'w-full')">
                                
                                <!-- LIVE HERO PREVIEW -->
                                <template x-if="activeModalSection.section_key === 'hero'">
                                    <div class="bg-white text-slate-900 rounded-2xl p-6 space-y-4 shadow-xl border border-slate-100">
                                        <span class="px-2.5 py-1 rounded-full bg-violet-50 text-violet-700 font-bold text-[10px] uppercase" x-text="activeModalSection.content?.eyebrow || ''"></span>
                                        <h2 class="text-xl font-extrabold leading-tight" x-text="activeModalSection.content?.heading || ''"></h2>
                                        <p class="text-xs text-slate-600 leading-relaxed" x-text="activeModalSection.content?.description || ''"></p>
                                        <div class="flex items-center gap-2 pt-2">
                                            <span class="px-4 py-2 rounded-lg bg-violet-700 text-white font-bold text-xs" x-text="activeModalSection.content?.primary_cta_text || 'CTA'"></span>
                                            <span class="px-4 py-2 rounded-lg bg-slate-100 text-slate-800 font-bold text-xs" x-text="activeModalSection.content?.secondary_cta_text || 'CTA'"></span>
                                        </div>
                                    </div>
                                </template>

                                <!-- LIVE FEATURED WORK PREVIEW -->
                                <template x-if="activeModalSection.section_key === 'featured_work'">
                                    <div class="bg-slate-950 text-white p-4 rounded-2xl space-y-3 border border-slate-800">
                                        <span class="px-2.5 py-1 rounded-full bg-violet-900/60 text-violet-300 font-bold text-[10px] uppercase" x-text="activeModalSection.content?.pill || 'Featured Work'"></span>
                                        <h3 class="text-lg font-bold text-white" x-text="activeModalSection.content?.heading || ''"></h3>
                                        <div class="grid grid-cols-1 gap-3">
                                            <template x-for="(item, iIdx) in activeModalSection.content.items || []" :key="iIdx">
                                                <div class="p-3 bg-slate-900 rounded-xl border border-slate-800 flex gap-3 items-center">
                                                    <div class="w-14 h-14 bg-slate-800 rounded-lg overflow-hidden shrink-0 flex items-center justify-center">
                                                        <template x-if="item.image">
                                                            <img :src="getImageUrl(item.image)" class="w-full h-full object-cover">
                                                        </template>
                                                        <template x-if="!item.image">
                                                            <span class="text-[9px] text-slate-500 font-mono">No Image</span>
                                                        </template>
                                                    </div>
                                                    <div class="space-y-0.5 min-w-0">
                                                        <div class="text-[10px] font-bold text-violet-400 uppercase truncate" x-text="item.category"></div>
                                                        <div class="text-xs font-bold text-white truncate" x-text="item.title"></div>
                                                        <div class="text-[10px] text-slate-400 truncate" x-text="item.description"></div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <!-- LIVE CAPABILITY STRIP PREVIEW -->
                                <template x-if="activeModalSection.section_key === 'capability_strip'">
                                    <div class="bg-slate-100 rounded-2xl p-4 grid grid-cols-2 gap-2">
                                        <template x-for="(card, cIdx) in activeModalSection.content.cards || []" :key="cIdx">
                                            <div class="p-3 bg-white rounded-xl text-center border border-slate-200 shadow-xs">
                                                <div class="font-extrabold text-slate-900 text-xs" x-text="card.title"></div>
                                                <div class="text-[10px] font-bold text-violet-700 uppercase" x-text="card.subtitle"></div>
                                            </div>
                                        </template>
                                    </div>
                                </template>

                                <!-- LIVE EDITORIAL / WHY US PREVIEW -->
                                <template x-if="activeModalSection.section_key === 'editorial_banner' || activeModalSection.section_key === 'why_us'">
                                    <div class="rounded-2xl overflow-hidden bg-slate-800 border border-slate-700 shadow-xl space-y-3 p-4">
                                        <div class="h-40 rounded-xl overflow-hidden bg-slate-950 flex items-center justify-center">
                                            <template x-if="activeModalSection.content?.image">
                                                <img :src="getImageUrl(activeModalSection.content.image)" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!activeModalSection.content?.image">
                                                <span class="text-xs text-slate-500 font-mono">No Image Selected</span>
                                            </template>
                                        </div>
                                        <h3 class="text-lg font-bold text-white" x-text="activeModalSection.content?.heading || ''"></h3>
                                        <p class="text-xs text-slate-300 leading-relaxed" x-text="activeModalSection.content?.description || ''"></p>
                                    </div>
                                </template>

                                <!-- LIVE GENERIC PREVIEW -->
                                <template x-if="!['hero','capability_strip','editorial_banner','why_us','featured_work'].includes(activeModalSection.section_key)">
                                    <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700 space-y-3">
                                        <span class="px-2.5 py-1 rounded-full bg-violet-900/60 text-violet-300 font-bold text-[10px] uppercase" x-text="activeModalSection.content?.pill || 'PILL BADGE'"></span>
                                        <h3 class="text-xl font-extrabold text-white" x-text="activeModalSection.content?.heading || activeModalSection.title"></h3>
                                        <p class="text-xs text-slate-300 leading-relaxed" x-text="activeModalSection.content?.subtitle || ''"></p>
                                    </div>
                                </template>

                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-800 text-[11px] font-mono text-slate-500 flex justify-between items-center">
                            <span>Changes render in real time on save.</span>
                            <span x-text="'Sort Order: ' + activeModalSection.sort_order"></span>
                        </div>
                    </div>

                </form>
            </template>
        </div>
    </div>

    <!-- CENTRAL MEDIA LIBRARY PICKER MODAL -->
    <div x-show="mediaModalOpen" x-cloak class="fixed inset-0 z-[100] overflow-y-auto flex items-center justify-center p-4 sm:p-6 bg-slate-900/80 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-4xl w-full overflow-hidden flex flex-col max-h-[85vh]" @click.outside="mediaModalOpen = false">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-4">
                    <h3 class="text-base font-bold text-slate-900">Select Image from Media Library</h3>
                    <div class="flex items-center gap-1 bg-slate-200/80 p-1 rounded-xl">
                        <button type="button" @click="mediaTab = 'library'" :class="mediaTab === 'library' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-3 py-1 text-xs rounded-lg transition">Library</button>
                        <button type="button" @click="mediaTab = 'upload'" :class="mediaTab === 'upload' ? 'bg-white font-bold text-slate-900 shadow-xs' : 'text-slate-600'" class="px-3 py-1 text-xs rounded-lg transition">Upload New</button>
                    </div>
                </div>
                <button type="button" @click="mediaModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>

            <div class="p-6 overflow-y-auto flex-1">
                <!-- LIBRARY TAB -->
                <div x-show="mediaTab === 'library'" class="space-y-4">
                    <input type="text" x-model="mediaSearch" @input.debounce.300ms="fetchMedia()" placeholder="Search media by name..." class="w-full px-3.5 py-2 text-xs border rounded-xl font-mono">

                    <div x-show="mediaLoading" class="py-12 text-center text-xs text-slate-400 font-mono">Loading media library items...</div>

                    <div x-show="!mediaLoading && mediaItems.length === 0" class="py-12 text-center text-xs text-slate-400">No media found in Central Media Library.</div>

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

                <!-- UPLOAD TAB -->
                <div x-show="mediaTab === 'upload'" class="py-8 space-y-4">
                    <div class="border-2 border-dashed border-slate-300 hover:border-violet-400 rounded-3xl p-8 text-center bg-slate-50 transition">
                        <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        <p class="text-xs font-bold text-slate-700">Upload New Media File</p>
                        <div class="mt-4">
                            <label class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl cursor-pointer transition shadow-xs inline-block">
                                <span>Browse Image File</span>
                                <input type="file" @change="uploadMediaFile($event)" accept="image/*,.svg" class="hidden">
                            </label>
                        </div>
                    </div>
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
    Alpine.data('homepageCmsEditor', function(initialSections, entitiesData) {
        return {
            activeModalSection: null,
            sections: initialSections,
            entities: entitiesData,
            previewDevice: 'desktop',
            
            // Media Library Picker state
            mediaModalOpen: false,
            mediaTargetField: null,
            mediaRepeaterKey: null,
            mediaRepeaterIndex: null,
            mediaItems: [],
            mediaLoading: false,
            mediaSearch: '',
            mediaTab: 'library',

            openModal: function(sectionId) {
                var self = this;
                var sec = this.sections.find(function(s) {
                    return s.id === sectionId;
                });
                if (sec) {
                    self.activeModalSection = JSON.parse(JSON.stringify(sec));
                    if (!self.activeModalSection.content) {
                        self.activeModalSection.content = {};
                    }
                    if (!Array.isArray(self.activeModalSection.entity_ids)) {
                        self.activeModalSection.entity_ids = [];
                    }
                }
            },
            closeModal: function() {
                this.activeModalSection = null;
            },
            toggleEntity: function(id) {
                if (!Array.isArray(this.activeModalSection.entity_ids)) {
                    this.activeModalSection.entity_ids = [];
                }
                var idx = this.activeModalSection.entity_ids.indexOf(id);
                if (idx > -1) {
                    this.activeModalSection.entity_ids.splice(idx, 1);
                } else {
                    this.activeModalSection.entity_ids.push(id);
                }
            },
            addRepeater: function(key, defaultObj) {
                if (!this.activeModalSection.content[key]) {
                    this.activeModalSection.content[key] = [];
                }
                this.activeModalSection.content[key].push(JSON.parse(JSON.stringify(defaultObj)));
            },
            removeRepeater: function(key, index) {
                if (Array.isArray(this.activeModalSection.content[key])) {
                    this.activeModalSection.content[key].splice(index, 1);
                }
            },
            moveRepeater: function(key, fromIdx, toIdx) {
                if (Array.isArray(this.activeModalSection.content[key])) {
                    var arr = this.activeModalSection.content[key];
                    if (toIdx >= 0 && toIdx < arr.length) {
                        var item = arr.splice(fromIdx, 1)[0];
                        arr.splice(toIdx, 0, item);
                    }
                }
            },
            openMediaPicker: function(fieldKey, repeaterKey, index) {
                this.mediaTargetField = fieldKey;
                this.mediaRepeaterKey = repeaterKey || null;
                this.mediaRepeaterIndex = (index !== undefined) ? index : null;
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
                if (this.activeModalSection) {
                    if (this.mediaRepeaterKey !== null && this.mediaRepeaterIndex !== null) {
                        if (Array.isArray(this.activeModalSection.content[this.mediaRepeaterKey]) && this.activeModalSection.content[this.mediaRepeaterKey][this.mediaRepeaterIndex]) {
                            this.activeModalSection.content[this.mediaRepeaterKey][this.mediaRepeaterIndex][this.mediaTargetField] = item.path;
                        }
                    } else if (this.mediaTargetField) {
                        this.activeModalSection.content[this.mediaTargetField] = item.path;
                    }
                }
                this.mediaModalOpen = false;
            },
            uploadMediaFile: function(event) {
                var self = this;
                var file = event.target.files ? event.target.files[0] : null;
                if (!file) return;

                var formData = new FormData();
                formData.append('file', file);
                formData.append('_token', '{{ csrf_token() }}');

                fetch('{{ route('admin.cms.media.store') }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data.success) {
                        self.mediaItems.unshift(data.media);
                        self.selectMedia(data.media);
                        self.mediaTab = 'library';
                    } else {
                        alert(data.error || 'Upload failed');
                    }
                })
                .catch(function() { alert('Upload error'); });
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
