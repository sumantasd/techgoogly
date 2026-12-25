<x-app-layout>
    <x-slot:title>{{ $seo['title'] ?? 'Success Stories | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>

    @php
        $heroImg = $workSection ? $workSection->getField('stories_hero_image', '/images/techgoogly-office-team.webp') : '/images/techgoogly-office-team.webp';
        $heroAlt = $workSection ? $workSection->getField('stories_hero_alt', 'Tech Googly team collaborating on client digital transformation success stories') : 'Tech Googly team collaborating on client digital transformation success stories';
        $heroFocal = $workSection ? $workSection->getField('stories_hero_focal', 'object-center') : 'object-center';
    @endphp

    <x-split-hero
        eyebrow="OUR WORK • SUCCESS STORIES"
        title="Building Digital Solutions That"
        highlight="Move Businesses Forward."
        subtitle="Documented customer transformations, verified outcomes, and long-term technology partnerships."
        :breadcrumbs="[['label' => 'Work', 'url' => route('work.index')], ['label' => 'Success Stories']]"
        primaryText="Discuss Your Project"
        :primaryUrl="route('contact.index')"
        secondaryText="View Case Studies"
        :secondaryUrl="route('work.case-studies')"
        :image="$heroImg"
        :imageAlt="$heroAlt"
        :focalClass="$heroFocal"
        badgeLabel="Client Transformations"
        badgeTitle="Verified Business Outcomes"
    />

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($stories->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($stories as $story)
                        <article class="group rounded-3xl bg-[#F7F9FC] border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                            <div>
                                @if($story->cover_url)
                                    <div class="aspect-video bg-slate-100 overflow-hidden relative">
                                        <img src="{{ $story->cover_url }}"
                                             alt="{{ $story->title }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if(!empty($story->industry))
                                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 text-[#0B1D3A] text-[11px] font-bold shadow-xs">
                                                {{ $story->industry }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div class="p-6 sm:p-7 space-y-3">
                                    @if(!empty($story->client_name))
                                        <div class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">
                                            {{ $story->client_name }}
                                        </div>
                                    @endif

                                    <h2 class="text-lg sm:text-xl font-extrabold text-[#0B1D3A] group-hover:text-[#F4511E] transition-colors leading-snug">
                                        {{ $story->title }}
                                    </h2>

                                    @if(!empty($story->short_intro))
                                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-3">
                                            {{ $story->short_intro }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="px-6 sm:px-7 pb-6">
                                <a href="{{ route('work.success-stories.show', $story->slug) }}"
                                   class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#F4511E] hover:text-[#D93D0E] transition-colors">
                                    <span>Read Success Story</span>
                                    <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="p-12 rounded-3xl bg-[#F7F9FC] border border-slate-200 text-center space-y-2">
                    <h2 class="text-lg font-extrabold text-[#0B1D3A]">No Published Success Stories Yet</h2>
                    <p class="text-sm text-slate-600">Create and publish customer stories in Admin &rarr; CMS &rarr; Success Stories.</p>
                </div>
            @endif
        </div>
    </section>

    <x-cta-banner />
</x-app-layout>
