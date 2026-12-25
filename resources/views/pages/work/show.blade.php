<x-app-layout>
    <x-slot:title>{{ $seo['title'] ?? ($portfolioProject->seo_title ?: $portfolioProject->title) . ' | Tech Googly Case Study' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? ($portfolioProject->seo_description ?: $portfolioProject->short_description) }}</x-slot:metaDescription>

    @php
        $coverImg = $portfolioProject->featured_image ?: (is_array($portfolioProject->gallery) ? ($portfolioProject->gallery[0] ?? null) : null);
        if ($coverImg && !str_starts_with($coverImg, 'http') && !str_starts_with($coverImg, '/')) {
            $coverImg = asset('storage/' . ltrim($coverImg, '/'));
        }
        $altText = $portfolioProject->image_alt ?: ($portfolioProject->title . ' developed by Tech Googly');
        $focalClass = $portfolioProject->hero_focal_position ?: 'object-center';
        $techs = (array)($portfolioProject->technologies ?? ['Laravel 12', 'React', 'Redis', 'MySQL', 'REST API']);
        $heroCtaText = $portfolioProject->hero_cta_text ?: 'Discuss a Similar Project →';
        $heroCtaUrl = $portfolioProject->hero_cta_url ?: route('contact.index');
        $challengeCards = $portfolioProject->challenge_cards ?? [
            ['title' => 'Scalability & Latency', 'description' => 'Eliminating database bottlenecks, optimizing query execution, and ensuring zero downtime.'],
            ['title' => 'Security & Compliance', 'description' => 'End-to-end data encryption across dynamic API endpoints, webhooks, and storage nodes.'],
        ];
    @endphp

    <article class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        
        <!-- Breadcrumb Navigation Bar -->
        <div class="flex items-center justify-between border-b border-slate-200/80 pb-4 text-xs font-semibold">
            <div class="flex items-center gap-2 text-slate-500">
                <a href="{{ route('work.index') }}" class="hover:text-violet-700 transition">Work / Portfolio</a>
                <span>&mdash;</span>
                <span class="text-slate-900 font-bold">{{ $portfolioProject->title }}</span>
            </div>
            <a href="{{ route('work.index') }}" class="inline-flex items-center gap-1 text-violet-700 hover:text-violet-900 font-bold">
                <span>&mdash; Back to Work</span>
            </a>
        </div>

        <!-- 01. CASE STUDY HERO -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left: Hero Editorial & Meta -->
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-50 text-xs font-bold text-[#F4511E] border border-orange-200/80">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E]"></span>
                    <span>{{ $portfolioProject->category }}</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1D3A] leading-[1.12]">
                    {{ $portfolioProject->title }}
                </h1>

                <p class="text-slate-600 text-base sm:text-lg leading-relaxed font-normal">
                    {{ $portfolioProject->short_description }}
                </p>

                <!-- Technology Stack Badges -->
                <div class="flex flex-wrap items-center gap-2 pt-1 text-xs font-mono">
                    @foreach($techs as $techItem)
                        <span class="px-3 py-1.5 rounded-lg bg-[#F7F9FC] text-[#0B1D3A] font-semibold border border-slate-200">{{ $techItem }}</span>
                    @endforeach
                </div>

                <div class="pt-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                    <a href="{{ $heroCtaUrl }}" class="px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-xs sm:text-sm shadow-lg shadow-[#F4511E]/25 transition flex items-center justify-center gap-2">
                        <span>{{ $heroCtaText }}</span>
                    </a>
                </div>
            </div>

            <!-- Right: Product Cover Image Visual -->
            <div class="lg:col-span-6">
                <div class="h-80 sm:h-96 w-full rounded-3xl overflow-hidden shadow-2xl bg-slate-900 border border-slate-200 relative">
                    @if(!empty($coverImg))
                        <img src="{{ $coverImg }}" alt="{{ $altText }}" class="w-full h-full object-cover {{ $focalClass }}">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-slate-900 via-violet-950 to-slate-900 flex flex-col items-center justify-center p-8 text-center">
                            <span class="px-3 py-1 rounded-full bg-violet-900/80 border border-violet-700 text-violet-300 text-xs font-mono uppercase font-bold mb-3">{{ $portfolioProject->category }}</span>
                            <h2 class="text-white font-extrabold text-2xl sm:text-3xl">{{ $portfolioProject->title }}</h2>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- 02. PROJECT OVERVIEW STRIP -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200">
            <div>
                <div class="text-xs font-mono font-bold text-slate-400 uppercase">INDUSTRY SECTOR</div>
                <div class="text-sm sm:text-base font-bold text-slate-900 mt-1">{{ $portfolioProject->industry ?: 'Finance & FinTech' }}</div>
            </div>
            <div>
                <div class="text-xs font-mono font-bold text-slate-400 uppercase">CLIENT / SYSTEM</div>
                <div class="text-sm sm:text-base font-bold text-violet-700 mt-1">{{ $portfolioProject->client_name ?: 'Apex Wealth Global' }}</div>
            </div>
            <div>
                <div class="text-xs font-mono font-bold text-slate-400 uppercase">CATEGORY</div>
                <div class="text-sm sm:text-base font-bold text-slate-900 mt-1">{{ $portfolioProject->category }}</div>
            </div>
            <div>
                <div class="text-xs font-mono font-bold text-slate-400 uppercase">STATUS</div>
                <div class="text-sm sm:text-base font-bold text-emerald-600 capitalize mt-1">{{ $portfolioProject->status }}</div>
            </div>
        </div>

        <!-- 03. THE TECHNICAL CHALLENGE -->
        @if(!empty($portfolioProject->challenge))
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 space-y-4">
                    <span class="text-xs font-mono font-bold text-violet-700 uppercase tracking-wider">01 &bull; THE TECHNICAL CHALLENGE</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
                        {{ $portfolioProject->challenge_heading ?: 'Addressing Complex Enterprise Constraints' }}
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        {{ $portfolioProject->challenge }}
                    </p>
                </div>

                <div class="lg:col-span-7">
                    <div class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200 space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-200/80 pb-3 text-xs font-mono text-slate-500">
                            <span>SYSTEM BOTTLENECK ANALYSIS</span>
                            <span class="text-amber-600 font-bold uppercase">ANALYZED</span>
                        </div>
                        <div class="space-y-3 text-xs sm:text-sm text-slate-700">
                            @foreach($challengeCards as $cCard)
                                <div class="p-4 rounded-xl bg-white border border-slate-200/90 shadow-xs space-y-1">
                                    <strong class="text-slate-900 block font-bold text-sm sm:text-base">{{ is_array($cCard) ? ($cCard['title'] ?? '') : $cCard }}</strong>
                                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">{{ is_array($cCard) ? ($cCard['description'] ?? '') : '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- 04. THE ENGINEERING SOLUTION & BUSINESS VALUE -->
        @if(!empty($portfolioProject->solution))
            <div class="p-8 sm:p-12 rounded-3xl bg-white border border-slate-200 shadow-lg space-y-8">
                <div class="max-w-3xl space-y-3">
                    <span class="text-xs font-mono font-bold text-cyan-700 uppercase tracking-wider">02 &bull; THE ENGINEERING SOLUTION</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900">
                        {{ $portfolioProject->solution_heading ?: 'Designed Around Core Business Workflows' }}
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        {{ $portfolioProject->solution }}
                    </p>
                </div>

                @if(!empty($portfolioProject->business_value) || !empty($portfolioProject->results))
                    <div class="p-6 sm:p-8 rounded-2xl bg-violet-50 border border-violet-100 space-y-2">
                        <h4 class="font-extrabold text-violet-900 text-sm sm:text-base">Business Value &amp; Outcomes</h4>
                        <p class="text-xs sm:text-sm text-violet-800 leading-relaxed font-medium">
                            {{ $portfolioProject->business_value ?: $portfolioProject->results }}
                        </p>
                    </div>
                @endif
            </div>
        @endif

        <!-- 05. RELATED CASE STUDIES SECTION -->
        @if($relatedProjects->count() > 0)
            <div class="space-y-8 pt-8 border-t border-slate-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl sm:text-3xl font-extrabold text-slate-900">Related Case Studies</h3>
                    <a href="{{ route('work.index') }}" class="text-xs font-bold text-violet-700 hover:text-violet-900 transition">&mdash; View All Work</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedProjects as $relPrj)
                        @php
                            $relImg = $relPrj->featured_image;
                            if ($relImg && !str_starts_with($relImg, 'http')) {
                                $relImg = asset('storage/' . $relImg);
                            }
                            $relAlt = $relPrj->image_alt ?: ($relPrj->title . ' case study');
                        @endphp
                        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-violet-300 transition-all duration-300 overflow-hidden flex flex-col justify-between group p-4">
                            <div class="space-y-4">
                                <div class="h-44 rounded-2xl bg-slate-900 overflow-hidden relative">
                                    @if(!empty($relImg))
                                        <img src="{{ $relImg }}" alt="{{ $relAlt }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-slate-900 via-violet-950 to-slate-900 flex items-center justify-center text-white text-xs font-bold p-3 text-center">{{ $relPrj->title }}</div>
                                    @endif
                                </div>
                                <div class="px-2 space-y-2">
                                    <span class="text-[10px] font-mono font-bold text-violet-700 uppercase block">{{ $relPrj->category }}</span>
                                    <h4 class="font-extrabold text-slate-900 text-lg leading-snug group-hover:text-violet-700 transition-colors">
                                        <a href="{{ route('work.show', $relPrj->slug) }}">
                                            {{ $relPrj->title }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">{{ $relPrj->short_description }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </article>
</x-app-layout>
