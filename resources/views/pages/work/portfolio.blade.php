<x-app-layout>
    <x-slot:title>{{ $seo['title'] ?? 'Portfolio | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>

    @php
        $heroImg = $workSection ? $workSection->getField('portfolio_hero_image', 'uploads/cms/mega-menu/menu-services.webp') : 'uploads/cms/mega-menu/menu-services.webp';
        $heroAlt = $workSection ? $workSection->getField('portfolio_hero_alt', 'Tech Googly digital product engineering and software portfolio showcase') : 'Tech Googly digital product engineering and software portfolio showcase';
        $heroFocal = $workSection ? $workSection->getField('portfolio_hero_focal', 'object-center') : 'object-center';
    @endphp

    <x-split-hero
        eyebrow="OUR WORK • PORTFOLIO"
        title="A Collection of Digital Products"
        highlight="We've Brought to Life."
        subtitle="Explore websites, mobile applications, custom enterprise software, e-commerce platforms, and AI automation systems engineered by Tech Googly."
        :breadcrumbs="[['label' => 'Work', 'url' => route('work.index')], ['label' => 'Portfolio']]"
        primaryText="Start Your Project"
        :primaryUrl="route('contact.index')"
        secondaryText="View Case Studies"
        :secondaryUrl="route('work.case-studies')"
        :image="$heroImg"
        :imageAlt="$heroAlt"
        :focalClass="$heroFocal"
        badgeLabel="Digital Product Gallery"
        badgeTitle="Websites • Mobile Apps • SaaS • AI"
    />

    <section class="py-16 sm:py-20 bg-white" x-data="{ activeCat: 'all' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            {{-- Category Filter Bar --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button"
                        @click="activeCat = 'all'"
                        :class="activeCat === 'all' ? 'bg-[#F4511E] text-white border-[#F4511E]' : 'bg-white text-[#0B1D3A] border-slate-200 hover:border-[#F4511E]'"
                        class="px-5 py-2 rounded-full border text-xs font-bold transition-colors cursor-pointer">
                    All Projects
                </button>
                @foreach($categories as $cat)
                    @php $catSlug = \Illuminate\Support\Str::slug($cat); @endphp
                    <button type="button"
                            @click="activeCat = '{{ $catSlug }}'"
                            :class="activeCat === '{{ $catSlug }}' ? 'bg-[#F4511E] text-white border-[#F4511E]' : 'bg-white text-[#0B1D3A] border-slate-200 hover:border-[#F4511E]'"
                            class="px-5 py-2 rounded-full border text-xs font-bold transition-colors cursor-pointer">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            {{-- Portfolio Gallery Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($projects as $project)
                    @php $pCatSlug = \Illuminate\Support\Str::slug($project->category ?? 'general'); @endphp
                    <a href="{{ route('work.show', $project->slug) }}"
                       x-show="activeCat === 'all' || activeCat === '{{ $pCatSlug }}'"
                       x-transition
                       class="group rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="aspect-video bg-slate-100 overflow-hidden relative">
                                @if(!empty($project->featured_image))
                                    <img src="{{ Str::startsWith($project->featured_image, ['http://', 'https://', '/']) ? $project->featured_image : asset('storage/' . $project->featured_image) }}"
                                         alt="{{ $project->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 text-[#0B1D3A] text-[11px] font-bold shadow-xs">
                                    {{ $project->category ?? 'Digital Product' }}
                                </span>
                            </div>

                            <div class="p-6 space-y-2.5">
                                <h2 class="text-lg sm:text-xl font-extrabold text-[#0B1D3A] group-hover:text-[#F4511E] transition-colors leading-snug">
                                    {{ $project->title }}
                                </h2>
                                <p class="text-sm text-slate-600 leading-relaxed line-clamp-3">{{ $project->short_description }}</p>

                                @if(!empty($project->technologies) && is_array($project->technologies))
                                    <div class="flex flex-wrap gap-1.5 pt-2">
                                        @foreach(array_slice($project->technologies, 0, 4) as $tech)
                                            <span class="px-2.5 py-0.5 rounded-md bg-[#F7F9FC] border border-slate-200/80 text-[11px] font-bold text-[#0B1D3A]">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-2">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#F4511E]">
                                <span>View Project</span>
                                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-banner />
</x-app-layout>
