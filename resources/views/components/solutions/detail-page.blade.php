@props([
    'solution',
    'seo' => [],
    'projects' => collect(),
    'industries' => collect(),
    'relatedServices' => collect(),
    'faqs' => collect(),
    'aiSolutions' => collect(),
])

@php
    $baseUrl = rtrim(config('app.url'), '/');
    $slug = $solution->slug;
    $pageUrl = $baseUrl . '/solutions/' . $slug;
    $cfg = \App\Support\SolutionDetailContent::for($slug) ?? [];

    $heroRel = "uploads/cms/solutions/detail/{$slug}/hero.webp";
    $overviewRel = "uploads/cms/solutions/detail/{$slug}/overview.webp";
    $heroImgUrl = file_exists(public_path('storage/' . $heroRel))
        ? asset('storage/' . $heroRel)
        : asset('storage/uploads/cms/solutions/solutions-hero.webp');
    $overviewImgUrl = file_exists(public_path('storage/' . $overviewRel))
        ? asset('storage/' . $overviewRel)
        : asset('images/techgoogly-office-team.webp');

    $eyebrow = $cfg['eyebrow'] ?? 'ENTERPRISE SOLUTION';
    $h1Lead = $cfg['h1_lead'] ?? $solution->title;
    $h1Highlight = $cfg['h1_highlight'] ?? '';
    $heroIntro = $cfg['hero_intro'] ?? $solution->short_description;
    $heroHighlights = $cfg['hero_highlights'] ?? ['Custom-Engineered', 'API-First Integration', 'Production Security'];

    $overviewHeading = $cfg['overview_heading'] ?? 'Solving Operational Bottlenecks with';
    $overviewHighlight = $cfg['overview_highlight'] ?? $solution->title;
    $overviewSummary = $cfg['overview_summary'] ?? ($solution->description ?: $solution->short_description);
    $overviewBlocks = $cfg['overview_blocks'] ?? [];

    $capabilities = $cfg['capabilities'] ?? [];
    $outcomes = $cfg['outcomes'] ?? (is_array($solution->benefits ?? null) ? $solution->benefits : []);
    $rawTechs = $cfg['technologies'] ?? (is_array($solution->technologies ?? null) ? $solution->technologies : ['Laravel', 'Python', 'React', 'MySQL', 'Docker', 'AWS']);
    $deliverySteps = $cfg['delivery_steps'] ?? [
        ['num' => '01', 'title' => 'Requirement Discovery', 'desc' => "Audit workflows, data sources, and constraints for {$solution->title}."],
        ['num' => '02', 'title' => 'Solution Architecture', 'desc' => 'Define architecture, security boundaries, and phased rollout milestones.'],
        ['num' => '03', 'title' => 'UI/UX & System Design', 'desc' => 'Craft clean interfaces, role-based dashboards, and API contracts.'],
        ['num' => '04', 'title' => 'Development & Integration', 'desc' => "Build, test, and integrate {$solution->title} with your existing stack."],
        ['num' => '05', 'title' => 'Testing & Deployment', 'desc' => 'Execute QA verification, hardening, and zero-downtime cloud launch.'],
        ['num' => '06', 'title' => 'Optimization & Support', 'desc' => 'Monitor telemetry, tune performance, and expand capabilities over time.'],
    ];
    $internalLinks = $cfg['internal_links'] ?? [];

    $solutionFaqs = !empty($cfg['faqs'])
        ? collect($cfg['faqs'])->map(fn ($f) => (object)['question' => $f['q'], 'answer' => $f['a']])
        : collect($faqs);

    $techKeyMap = [
        'laravel' => 'laravel',
        'php' => 'php',
        'react' => 'react',
        'next.js' => 'nextjs',
        'vue.js' => 'vuejs',
        'flutter' => 'flutter',
        'node.js' => 'nodejs',
        'mysql' => 'mysql',
        'mysql / postgresql' => 'mysql',
        'aws' => 'aws',
        'docker' => 'docker',
        'git' => 'git',
        'redis' => 'redis',
        'python' => 'python',
        'kubernetes' => 'kubernetes',
    ];

    $metaTitle = $cfg['seo_title'] ?? ($seo['title'] ?? ($solution->title . ' | Tech Googly'));
    $metaDesc = $cfg['seo_description'] ?? ($seo['description'] ?? $solution->short_description);

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $baseUrl . '/#organization',
                'name' => 'Tech Googly',
                'url' => $baseUrl,
                'email' => config('brand.contact.email', 'info@techgoogly.com'),
                'telephone' => config('brand.contact.phone', '+91 6295710238'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Ranaghat',
                    'addressRegion' => 'West Bengal',
                    'addressCountry' => 'IN',
                ],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $pageUrl . '#webpage',
                'url' => $pageUrl,
                'name' => $metaTitle,
                'description' => $metaDesc,
                'inLanguage' => 'en',
            ],
            [
                '@type' => 'Service',
                '@id' => $pageUrl . '#service',
                'name' => $solution->title,
                'serviceType' => $solution->title,
                'description' => $metaDesc,
                'provider' => ['@id' => $baseUrl . '/#organization'],
                'areaServed' => ['Ranaghat', 'Nadia', 'West Bengal', 'India'],
                'url' => $pageUrl,
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $pageUrl . '#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Solutions', 'item' => $baseUrl . '/solutions'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $solution->title, 'item' => $pageUrl],
                ],
            ],
            [
                '@type' => 'FAQPage',
                '@id' => $pageUrl . '#faq',
                'mainEntity' => $solutionFaqs->map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
                ])->values()->toArray(),
            ],
        ],
    ];
@endphp

<x-slot:title>{{ $metaTitle }}</x-slot:title>
<x-slot:metaDescription>{{ $metaDesc }}</x-slot:metaDescription>
<x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
<x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

@push('schema')
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

{{-- SECTION 1 — PREMIUM HERO --}}
<section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3] overflow-hidden">
    <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/6 blur-3xl" aria-hidden="true"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                    <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                    <span class="text-slate-300">/</span>
                    <a href="{{ route('solutions.index') }}" class="hover:text-[#F4511E] transition-colors">Solutions</a>
                    <span class="text-slate-300">/</span>
                    <span class="text-[#0B1F3A] font-bold">{{ $solution->title }}</span>
                </nav>

                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                    <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">
                        {{ $eyebrow }}
                    </span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-[44px] font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                    {{ $h1Lead }} @if($h1Highlight)<span class="text-[#F4511E]">{{ $h1Highlight }}</span>@endif
                </h1>

                <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-xl">
                    {{ $heroIntro }}
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-1">
                    <a href="{{ route('pricing.quote') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                        <span>Discuss Your Project</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('work.portfolio') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                        <span>Explore Our Work</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-2">
                    @foreach($heroHighlights as $hl)
                        <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-white border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] shadow-xs">
                            <span class="w-4 h-4 rounded-full bg-[#F4511E]/15 text-[#F4511E] inline-flex items-center justify-center shrink-0 text-[10px]">&check;</span>
                            <span class="truncate">{{ $hl }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                    <img src="{{ $heroImgUrl }}"
                         alt="{{ $h1Lead }} {{ $h1Highlight }} — Tech Googly"
                         width="1400"
                         height="933"
                         fetchpriority="high"
                         class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 2 — SOLUTION OVERVIEW & BUSINESS VALUE --}}
<section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <div class="lg:col-span-6 space-y-5">
            <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">SOLUTION OVERVIEW &amp; BUSINESS VALUE</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                {{ $overviewHeading }} <span class="text-[#F4511E]">{{ $overviewHighlight }}</span>
            </h2>
            <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                {{ $overviewSummary }}
            </p>
            @if(!empty($overviewBlocks))
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                    @foreach($overviewBlocks as $bIdx => $blk)
                        <div class="p-4 rounded-2xl {{ $bIdx === 1 ? 'bg-orange-50/70 border-orange-200/70' : 'bg-[#F5F6FC] border-[#E8ECF3]' }} border space-y-1.5">
                            <div class="text-xs font-extrabold uppercase tracking-wider {{ $bIdx === 1 ? 'text-[#F4511E]' : 'text-[#0B1F3A]' }}">{{ $blk['title'] }}</div>
                            <p class="text-xs text-[#667085] leading-relaxed">{{ $blk['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="lg:col-span-6">
            <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-lg">
                <img src="{{ $overviewImgUrl }}"
                     alt="{{ $overviewHeading }} {{ $overviewHighlight }}"
                     width="1400"
                     height="933"
                     loading="lazy"
                     class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
            </div>
        </div>
    </div>
</section>

{{-- SECTION 3 — CAPABILITIES, FEATURES & USE CASES (ALTERNATING PHOTOGRAPHY BLOCKS) --}}
@if(!empty($capabilities))
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">CAPABILITIES &amp; USE CASES</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    What We Engineer for <span class="text-[#F4511E]">{{ $solution->title }}</span>
                </h2>
            </div>

            <div class="space-y-12">
                @foreach($capabilities as $cIdx => $cap)
                    @if(!empty($cap['img']))
                        @php
                            $isEven = ($cIdx % 2 === 1);
                            $capImgUrl = file_exists(public_path('storage/' . $cap['img']))
                                ? asset('storage/' . $cap['img'])
                                : $overviewImgUrl;
                        @endphp
                        <div class="rounded-3xl bg-white border border-[#E8ECF3] p-6 sm:p-10 shadow-sm">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                                <div class="lg:col-span-6 {{ $isEven ? 'lg:order-2' : 'lg:order-1' }}">
                                    <div class="rounded-2xl overflow-hidden bg-[#F5F6FC] border border-[#E8ECF3] aspect-[3/2]">
                                        <img src="{{ $capImgUrl }}"
                                             alt="{{ $cap['img_alt'] ?? $cap['title'] }}"
                                             width="1400"
                                             height="933"
                                             loading="lazy"
                                             class="w-full h-full object-cover object-center">
                                    </div>
                                </div>

                                <div class="lg:col-span-6 {{ $isEven ? 'lg:order-1' : 'lg:order-2' }} space-y-4">
                                    @if(!empty($cap['eyebrow']))
                                        <div class="inline-flex items-center gap-2.5">
                                            <span class="w-5 h-0.5 rounded-full bg-[#F4511E]"></span>
                                            <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">{{ $cap['eyebrow'] }}</span>
                                        </div>
                                    @endif
                                    <h3 class="text-xl sm:text-2xl font-extrabold text-[#0B1F3A]">{{ $cap['title'] }}</h3>
                                    <p class="text-sm text-[#667085] leading-relaxed">{{ $cap['desc'] }}</p>

                                    @if(!empty($cap['use_case']))
                                        <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs text-[#0B1F3A]">
                                            <span class="font-extrabold text-[#F4511E] uppercase tracking-wider">Use Case: </span>
                                            <span>{{ $cap['use_case'] }}</span>
                                        </div>
                                    @endif

                                    @if(!empty($cap['features']))
                                        <ul class="space-y-1.5 pt-1">
                                            @foreach($cap['features'] as $ft)
                                                <li class="flex items-start gap-2 text-xs font-bold text-[#0B1F3A]">
                                                    <span class="text-emerald-600">&check;</span>
                                                    <span>{{ $ft }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="rounded-3xl bg-white border border-[#E8ECF3] p-6 sm:p-8 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                            <div class="lg:col-span-7 space-y-2.5">
                                @if(!empty($cap['eyebrow']))
                                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">{{ $cap['eyebrow'] }}</span>
                                @endif
                                <h3 class="text-xl font-extrabold text-[#0B1F3A]">{{ $cap['title'] }}</h3>
                                <p class="text-sm text-[#667085] leading-relaxed">{{ $cap['desc'] }}</p>
                                @if(!empty($cap['use_case']))
                                    <p class="text-xs font-semibold text-[#0B1F3A]"><span class="text-[#F4511E] font-extrabold">Use Case:</span> {{ $cap['use_case'] }}</p>
                                @endif
                            </div>
                            <div class="lg:col-span-5 space-y-2">
                                @foreach(($cap['features'] ?? []) as $ft)
                                    <div class="px-4 py-2.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] flex items-center gap-2">
                                        <span class="text-emerald-600">&check;</span>
                                        <span>{{ $ft }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            @if($aiSolutions->isNotEmpty())
                <div class="space-y-4 pt-4">
                    <h3 class="text-lg font-extrabold text-[#0B1F3A]">Specialized AI Capabilities</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach($aiSolutions as $aiItem)
                            <a href="{{ route('ai.show', $aiItem->slug) }}" class="group rounded-2xl bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 p-5 shadow-xs hover:shadow-md transition-all flex flex-col justify-between space-y-3">
                                <div class="space-y-1.5">
                                    <h4 class="text-sm font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $aiItem->title }}</h4>
                                    <p class="text-xs text-[#667085] leading-relaxed line-clamp-2">{{ $aiItem->short_description }}</p>
                                </div>
                                <span class="text-[11px] font-bold text-[#F4511E]">Explore Capability &rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif

{{-- SECTION 4 — TECHNOLOGY STACK, IMPLEMENTATION APPROACH & BUSINESS OUTCOMES --}}
<section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 space-y-5">
                <div class="space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">TECHNOLOGY STACK</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">
                        Production Stack for <span class="text-[#F4511E]">{{ $solution->title }}</span>
                    </h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                    @foreach($rawTechs as $tName)
                        @php $tKey = $techKeyMap[strtolower(trim($tName))] ?? null; @endphp
                        <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-4 flex flex-col items-center justify-center gap-2 text-center">
                            @if($tKey)
                                <x-tech-logo :name="$tKey" class="w-8 h-8" />
                            @endif
                            <span class="text-xs font-bold text-[#0B1F3A]">{{ $tName }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 rounded-3xl bg-[#0B1F3A] text-white p-6 sm:p-8 shadow-xl space-y-4">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#FF8A65]">BUSINESS OUTCOMES</span>
                <h3 class="text-xl font-extrabold">Operational Impact</h3>
                <ul class="space-y-3 text-sm text-slate-200">
                    @foreach($outcomes as $out)
                        <li class="flex items-start gap-2.5">
                            <span class="text-[#F4511E] font-bold">&rarr;</span>
                            <span>{{ is_array($out) ? ($out['title'] ?? '') : $out }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- 6-Step Implementation Approach --}}
        <div class="space-y-6">
            <div class="space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">IMPLEMENTATION APPROACH</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">From Discovery to <span class="text-[#F4511E]">Production Scale</span></h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($deliverySteps as $ds)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 space-y-2 shadow-xs">
                        <span class="text-xs font-mono font-extrabold text-[#F4511E]">{{ $ds['num'] }}</span>
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $ds['title'] }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed">{{ $ds['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Contextual Internal Links + Related Services + Industries --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-2">
            @if(!empty($internalLinks) || $relatedServices->isNotEmpty())
                <div class="lg:col-span-6 space-y-3">
                    <h3 class="text-base font-extrabold text-[#0B1F3A]">Related Solutions &amp; Services</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($internalLinks as $il)
                            <a href="{{ url($il['url']) }}" class="group rounded-2xl bg-[#F5F6FC] hover:bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 p-4 transition-all flex items-center justify-between gap-3">
                                <span class="text-xs font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $il['label'] }}</span>
                                <span class="text-xs font-bold text-[#F4511E]">&rarr;</span>
                            </a>
                        @endforeach
                        @foreach($relatedServices->take(2) as $relSvc)
                            <a href="{{ route('services.show', $relSvc->slug) }}" class="group rounded-2xl bg-[#F5F6FC] hover:bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 p-4 transition-all flex items-center justify-between gap-3">
                                <span class="text-xs font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $relSvc->title }}</span>
                                <span class="text-xs font-bold text-[#F4511E]">&rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($industries->isNotEmpty())
                <div class="lg:col-span-6 space-y-3">
                    <h3 class="text-base font-extrabold text-[#0B1F3A]">Industry Applications</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($industries as $ind)
                            <a href="{{ route('industries.show', $ind->slug) }}" class="rounded-xl bg-[#F5F6FC] hover:bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 p-3.5 text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E] transition-all text-center">
                                {{ $ind->title }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- SECTION 5 — RELATED PROJECTS / CASE STUDIES --}}
@if($projects->isNotEmpty())
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR WORK</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Related <span class="text-[#F4511E]">Projects</span></h2>
                </div>
                <a href="{{ route('work.case-studies') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All Case Studies &rarr;</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($projects as $proj)
                    @php
                        $pImg = $proj->featured_image;
                        $pImgUrl = $pImg
                            ? (\Illuminate\Support\Str::startsWith($pImg, ['http://', 'https://']) ? $pImg : asset('storage/' . ltrim($pImg, '/')))
                            : null;
                    @endphp
                    <a href="{{ route('work.show', $proj->slug) }}" class="group rounded-3xl bg-white border border-[#E8ECF3] overflow-hidden shadow-xs hover:shadow-xl transition-all flex flex-col justify-between">
                        <div>
                            <div class="aspect-[16/10] bg-[#0B1F3A] overflow-hidden">
                                @if($pImgUrl)
                                    <img src="{{ $pImgUrl }}" alt="{{ $proj->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @endif
                            </div>
                            <div class="p-6 space-y-2">
                                @if($proj->category)
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#F5F6FC] text-[10px] font-extrabold uppercase tracking-wider text-[#F4511E]">{{ $proj->category }}</span>
                                @endif
                                <h3 class="text-lg font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $proj->title }}</h3>
                                <p class="text-xs text-[#667085] leading-relaxed line-clamp-2">{{ $proj->short_description }}</p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 text-xs font-bold text-[#F4511E]">View Case Study &rarr;</div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- SECTION 6 — FREQUENTLY ASKED QUESTIONS + LOCAL AVAILABILITY --}}
<section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]" x-data="{ openFaq: 0 }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center space-y-2">
            <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Questions About <span class="text-[#F4511E]">{{ $solution->title }}</span></h2>
        </div>

        <div class="space-y-3">
            @foreach($solutionFaqs as $idx => $faq)
                <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] overflow-hidden">
                    <button type="button"
                            @click="openFaq = (openFaq === {{ $idx }} ? -1 : {{ $idx }})"
                            :aria-expanded="openFaq === {{ $idx }} ? 'true' : 'false'"
                            class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-extrabold text-sm sm:text-base text-[#0B1F3A]">
                        <span>{{ $faq->question }}</span>
                        <span class="text-[#F4511E] text-lg shrink-0" x-text="openFaq === {{ $idx }} ? '−' : '+'">+</span>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" x-collapse class="px-6 pb-5 text-xs sm:text-sm text-[#667085] leading-relaxed">
                        {{ $faq->answer }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 text-xs text-[#667085] leading-relaxed">
            <strong class="text-[#0B1F3A]">Global Engineering Delivery:</strong> Engineered from our primary office in <strong>Ranaghat, Nadia, West Bengal, India</strong>, with regional offices in Bengaluru, Dubai, London, Sydney, and Austin, USA.
            <a href="{{ route('contact.index') }}" class="text-[#F4511E] font-bold hover:underline ml-1">Contact our team &rarr;</a>
        </div>
    </div>
</section>

{{-- SECTION 7 — FINAL CTA --}}
<section class="py-16 sm:py-20 bg-[#F5F6FC]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl bg-gradient-to-br from-[#0B1F3A] via-[#13294B] to-[#1E1B4B] text-white p-8 sm:p-14 text-center space-y-6 shadow-2xl overflow-hidden">
            <div class="pointer-events-none absolute -top-20 -right-20 w-72 h-72 rounded-full bg-[#F4511E]/20 blur-3xl" aria-hidden="true"></div>
            <div class="relative z-10 space-y-4 max-w-2xl mx-auto">
                <span class="inline-block text-xs font-extrabold uppercase tracking-[0.16em] text-[#FF8A65]">READY TO ENGINEER</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold leading-tight">
                    Ready to Deploy <span class="text-[#F4511E]">{{ $solution->title }}</span>?
                </h2>
                <p class="text-sm sm:text-base text-slate-300">
                    Speak directly with our engineering architects to scope integrations, security, and rollout milestones.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3.5 pt-2">
                    <a href="{{ route('pricing.quote') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition-all">
                        <span>Discuss Your Project</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('contact.index') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm transition-all">
                        <span>Contact Our Team</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
