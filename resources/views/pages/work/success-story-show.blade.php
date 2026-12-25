<x-app-layout>
    <x-slot:title>{{ $seo['title'] ?? ($story->title . ' | Tech Googly') }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? $story->short_intro }}</x-slot:metaDescription>

    <x-split-hero
        eyebrow="SUCCESS STORY"
        :title="$story->title"
        :subtitle="$story->short_intro"
        :breadcrumbs="[['label' => 'Work', 'url' => route('work.index')], ['label' => 'Success Stories', 'url' => route('work.success-stories')], ['label' => $story->client_name ?: $story->title]]"
        primaryText="Discuss Your Project"
        :primaryUrl="route('contact.index')"
        secondaryText="All Success Stories"
        :secondaryUrl="route('work.success-stories')"
        :image="$story->cover_url ?: '/images/techgoogly-office-team.webp'"
        :imageAlt="$story->cover_image_alt ?: $story->title"
        :focalClass="$story->hero_focal_position ?: 'object-center'"
        :badgeLabel="$story->industry ?: 'Client Transformation'"
        :badgeTitle="$story->client_name ?: 'Tech Googly Delivery'"
    />

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-8 space-y-8">
                    @if(!empty($story->business_background))
                        <div class="rounded-3xl bg-[#F7F9FC] border border-slate-200/80 p-7 space-y-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">1. Business Background</span>
                            <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $story->business_background }}</p>
                        </div>
                    @endif

                    @if(!empty($story->initial_challenges))
                        <div class="rounded-3xl bg-white border border-slate-200/90 p-7 shadow-xs space-y-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">2. Initial Challenges</span>
                            <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $story->initial_challenges }}</p>
                        </div>
                    @endif

                    @if(!empty($story->technology_strategy))
                        <div class="rounded-3xl bg-[#F7F9FC] border border-slate-200/80 p-7 space-y-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#0B1D3A]">3. Technology Strategy</span>
                            <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $story->technology_strategy }}</p>
                        </div>
                    @endif

                    @if(!empty($story->solution_delivered))
                        <div class="rounded-3xl bg-white border border-slate-200/90 p-7 shadow-xs space-y-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">4. Solution Delivered</span>
                            <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $story->solution_delivered }}</p>
                        </div>
                    @endif

                    @if(!empty($story->implementation_highlights))
                        <div class="rounded-3xl bg-[#F7F9FC] border border-slate-200/80 p-7 space-y-3">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#0B1D3A]">5. Implementation Highlights</span>
                            <ul class="space-y-2.5 text-sm text-slate-700">
                                @foreach($story->implementation_highlights as $hl)
                                    <li class="flex items-start gap-2.5">
                                        <span class="text-[#F4511E] font-bold">&check;</span>
                                        <span>{{ $hl }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-4 space-y-6">
                    <div class="rounded-3xl bg-[#0B1D3A] text-white p-7 space-y-4">
                        <div class="text-xs font-bold uppercase tracking-wider text-[#F4511E]">Client Profile</div>
                        <div class="space-y-2 text-sm">
                            @if(!empty($story->client_name))
                                <div><span class="text-slate-400">Organization:</span> <strong class="text-white">{{ $story->client_name }}</strong></div>
                            @endif
                            @if(!empty($story->industry))
                                <div><span class="text-slate-400">Industry:</span> <strong class="text-white">{{ $story->industry }}</strong></div>
                            @endif
                        </div>
                    </div>

                    @if(!empty($story->verified_results))
                        <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-7 space-y-3">
                            <div class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">Verified Results</div>
                            <ul class="space-y-2.5 text-sm text-[#0B1D3A] font-semibold">
                                @foreach($story->verified_results as $res)
                                    <li class="flex items-start gap-2"><span class="text-emerald-600">&rarr;</span><span>{{ $res }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(!empty($story->testimonial_quote))
                        <div class="rounded-3xl bg-orange-50/70 border border-orange-200/80 p-7 space-y-3">
                            <div class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">Customer Feedback</div>
                            <blockquote class="text-sm text-[#0B1D3A] leading-relaxed italic">“{{ $story->testimonial_quote }}”</blockquote>
                            @if(!empty($story->testimonial_author))
                                <div class="text-xs font-bold text-[#0B1D3A]">
                                    {{ $story->testimonial_author }}
                                    @if(!empty($story->testimonial_designation))
                                        <span class="text-slate-500 font-normal"> • {{ $story->testimonial_designation }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            @if($relatedStories->isNotEmpty())
                <div class="pt-6 space-y-5">
                    <h2 class="text-2xl font-extrabold text-[#0B1D3A]">Related <span class="text-[#F4511E]">Success Stories</span></h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedStories as $rel)
                            <a href="{{ route('work.success-stories.show', $rel->slug) }}"
                               class="p-6 rounded-2xl bg-[#F7F9FC] border border-slate-200/80 hover:border-[#F4511E]/40 hover:shadow-md transition-all space-y-2">
                                <div class="text-xs font-bold text-[#F4511E] uppercase">{{ $rel->client_name ?? $rel->industry }}</div>
                                <div class="text-base font-extrabold text-[#0B1D3A]">{{ $rel->title }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <x-cta-banner />
</x-app-layout>
