<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $slug = $industry->slug;
        $pageUrl = $baseUrl . '/industries/' . $slug;
        $cfg = \App\Support\IndustryDetailContent::for($slug) ?? [];

        $heroRel = $industry->featured_image ?: "uploads/cms/industries/{$slug}.webp";
        $heroImgUrl = \Illuminate\Support\Str::startsWith($heroRel, ['http://', 'https://', '/'])
            ? $heroRel
            : asset('storage/' . ltrim($heroRel, '/'));
        $overviewRel = "uploads/cms/industries/detail/{$slug}/overview.webp";
        $overviewImgUrl = file_exists(public_path('storage/' . $overviewRel))
            ? asset('storage/' . $overviewRel)
            : $heroImgUrl;

        $eyebrow = $cfg['eyebrow'] ?? strtoupper($industry->title);
        $h1Lead = $cfg['h1_lead'] ?? $industry->title;
        $h1Highlight = $cfg['h1_highlight'] ?? 'Digital Solutions';
        $heroIntro = $cfg['hero_intro'] ?? $industry->short_description;
        $heroHighlights = $cfg['hero_highlights'] ?? ['Custom Software', 'AI & Automation', 'Scalable Architecture'];

        $overviewHeading = $cfg['overview_heading'] ?? 'Solving Operational Bottlenecks in';
        $overviewHighlight = $cfg['overview_highlight'] ?? $industry->title;
        $overviewSummary = $cfg['overview_summary'] ?? $industry->short_description;

        $challenges = $cfg['challenges'] ?? (is_array($industry->challenges) ? $industry->challenges : []);
        $solutionsList = $cfg['solutions'] ?? (is_array($industry->solutions) ? $industry->solutions : []);
        $useCases = $cfg['use_cases'] ?? [];
        $rawTechs = $cfg['technologies'] ?? (is_array($industry->technologies) ? $industry->technologies : ['Laravel', 'React', 'MySQL', 'AWS']);
        $deliverySteps = $cfg['delivery_steps'] ?? [];
        $whyPoints = $cfg['why_points'] ?? [];
        $industryFaqs = !empty($cfg['faqs'])
            ? collect($cfg['faqs'])->map(fn ($f) => (object)['question' => $f['q'], 'answer' => $f['a']])
            : collect();

        $techKeyMap = [
            'laravel' => 'laravel',
            'php' => 'php',
            'react' => 'react',
            'next.js' => 'nextjs',
            'vue.js' => 'vuejs',
            'flutter' => 'flutter',
            'node.js' => 'nodejs',
            'mysql' => 'mysql',
            'aws' => 'aws',
            'docker' => 'docker',
            'git' => 'git',
            'redis' => 'redis',
            'python' => 'python',
            'kubernetes' => 'kubernetes',
        ];

        $serviceRouteMap = [
            'Custom Software Engineering' => '/services/custom-software-engineering',
            'Website Development' => '/services/website-development',
            'Mobile App Development' => '/services/mobile-app-development',
            'SaaS Platform Development' => '/services/saas-platform-development',
            'API & Backend Development' => '/services/api-backend-development',
            'AI Development' => '/services/ai-development',
            'AI Chatbots' => '/services/ai-chatbots',
            'Workflow Automation' => '/services/workflow-automation',
            'CRM Development' => '/services/crm-development',
            'ERP Development' => '/services/erp-development',
            'Business Management Software' => '/services/business-management-software',
            'Finance & Accounting Systems' => '/services/finance-accounting-systems',
            'Inventory & POS Systems' => '/services/inventory-pos-systems',
            'Digital Marketing' => '/services/digital-marketing',
            'Technical SEO' => '/services/technical-seo',
            'RAG & Knowledge Systems' => '/solutions/rag-knowledge-systems',
        ];

        $metaTitle = $cfg['seo_title'] ?? ($seo['title'] ?? ($industry->title . ' | Tech Googly'));
        $metaDesc = $cfg['seo_description'] ?? ($seo['description'] ?? $industry->short_description);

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
                    'name' => $industry->title . ' Software Solutions',
                    'serviceType' => $industry->title,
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
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Industries', 'item' => $baseUrl . '/industries'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $industry->title, 'item' => $pageUrl],
                    ],
                ],
            ],
        ];
        if ($industryFaqs->isNotEmpty()) {
            $jsonLd['@graph'][] = [
                '@type' => 'FAQPage',
                '@id' => $pageUrl . '#faq',
                'mainEntity' => $industryFaqs->map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
                ])->values()->toArray(),
            ];
        }
    @endphp

    <x-slot:title>{{ $metaTitle }}</x-slot:title>
    <x-slot:metaDescription>{{ $metaDesc }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- SECTION 01 — PREMIUM INDUSTRY HERO --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/6 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                        <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                        <span class="text-slate-300">/</span>
                        <a href="{{ route('industries.index') }}" class="hover:text-[#F4511E] transition-colors">Industries</a>
                        <span class="text-slate-300">/</span>
                        <span class="text-[#0B1F3A] font-bold">{{ $industry->title }}</span>
                    </nav>

                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">
                            {{ $eyebrow }}
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[44px] font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                        {{ $h1Lead }} <span class="text-[#F4511E]">{{ $h1Highlight }}</span>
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
                        <a href="{{ route('solutions.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>Explore Our Solutions</span>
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

    {{-- SECTION 02 — INDUSTRY OVERVIEW & BUSINESS CHALLENGES --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-5">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">INDUSTRY OVERVIEW &amp; CHALLENGES</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                        {{ $overviewHeading }} <span class="text-[#F4511E]">{{ $overviewHighlight }}</span>
                    </h2>
                    <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                        {{ $overviewSummary }}
                    </p>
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

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-6 rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-7 sm:p-8 space-y-4">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">OPERATIONAL BOTTLENECKS</span>
                    <h3 class="text-xl font-extrabold text-[#0B1F3A]">Common Industry Challenges</h3>
                    <ul class="space-y-3 pt-1">
                        @foreach($challenges as $challenge)
                            <li class="flex items-start gap-3 text-sm text-[#0B1F3A]">
                                <span class="w-5 h-5 rounded-full bg-orange-100 text-[#F4511E] flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">!</span>
                                <span>{{ is_array($challenge) ? ($challenge['title'] ?? implode(' ', $challenge)) : $challenge }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="lg:col-span-6 rounded-3xl bg-[#0B1F3A] text-white p-7 sm:p-8 space-y-4 shadow-xl">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#FF8A65]">DIGITAL TRANSFORMATION</span>
                    <h3 class="text-xl font-extrabold">How Tech Googly Solves Them</h3>
                    <ul class="space-y-3 pt-1">
                        @foreach($solutionsList as $sol)
                            <li class="flex items-start gap-3 text-sm text-slate-200">
                                <span class="w-5 h-5 rounded-full bg-[#F4511E] text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">&check;</span>
                                <span>{{ is_array($sol) ? ($sol['title'] ?? implode(' ', $sol)) : $sol }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 03 & 04 — DIGITAL SOLUTIONS & INDUSTRY-SPECIFIC USE CASES --}}
    @if(!empty($useCases))
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">INDUSTRY SOLUTIONS &amp; USE CASES</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                        Digital Systems Built for <span class="text-[#F4511E]">{{ $industry->title }}</span>
                    </h2>
                </div>

                <div class="space-y-10">
                    @foreach($useCases as $uIdx => $uc)
                        @if(!empty($uc['img']))
                            @php
                                $isEven = ($uIdx % 2 === 1);
                                $ucImgUrl = file_exists(public_path('storage/' . $uc['img']))
                                    ? asset('storage/' . $uc['img'])
                                    : $overviewImgUrl;
                            @endphp
                            <div class="rounded-3xl bg-white border border-[#E8ECF3] p-6 sm:p-10 shadow-sm">
                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                                    <div class="lg:col-span-6 {{ $isEven ? 'lg:order-2' : 'lg:order-1' }}">
                                        <div class="rounded-2xl overflow-hidden bg-[#F5F6FC] border border-[#E8ECF3] aspect-[3/2]">
                                            <img src="{{ $ucImgUrl }}"
                                                 alt="{{ $uc['img_alt'] ?? $uc['title'] }}"
                                                 width="1400"
                                                 height="933"
                                                 loading="lazy"
                                                 class="w-full h-full object-cover object-center">
                                        </div>
                                    </div>

                                    <div class="lg:col-span-6 {{ $isEven ? 'lg:order-1' : 'lg:order-2' }} space-y-4">
                                        @if(!empty($uc['eyebrow']))
                                            <div class="inline-flex items-center gap-2.5">
                                                <span class="w-5 h-0.5 rounded-full bg-[#F4511E]"></span>
                                                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">{{ $uc['eyebrow'] }}</span>
                                            </div>
                                        @endif
                                        <h3 class="text-xl sm:text-2xl font-extrabold text-[#0B1F3A]">{{ $uc['title'] }}</h3>
                                        <p class="text-sm text-[#667085] leading-relaxed">{{ $uc['desc'] }}</p>

                                        @if(!empty($uc['use_case']))
                                            <div class="p-3.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs text-[#0B1F3A]">
                                                <span class="font-extrabold text-[#F4511E] uppercase tracking-wider">Application: </span>
                                                <span>{{ $uc['use_case'] }}</span>
                                            </div>
                                        @endif

                                        @if(!empty($uc['features']))
                                            <ul class="space-y-1.5 pt-1">
                                                @foreach($uc['features'] as $ft)
                                                    <li class="flex items-start gap-2 text-xs font-bold text-[#0B1F3A]">
                                                        <span class="text-emerald-600">&check;</span>
                                                        <span>{{ $ft }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif

                                        @if(!empty($uc['link_url']))
                                            <div class="pt-1">
                                                <a href="{{ url($uc['link_url']) }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#F4511E] hover:underline">
                                                    <span>Explore {{ $uc['link_label'] ?? 'Related Service' }}</span>
                                                    <span aria-hidden="true">&rarr;</span>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="rounded-3xl bg-white border border-[#E8ECF3] p-6 sm:p-8 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                                <div class="lg:col-span-7 space-y-2.5">
                                    @if(!empty($uc['eyebrow']))
                                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">{{ $uc['eyebrow'] }}</span>
                                    @endif
                                    <h3 class="text-xl font-extrabold text-[#0B1F3A]">{{ $uc['title'] }}</h3>
                                    <p class="text-sm text-[#667085] leading-relaxed">{{ $uc['desc'] }}</p>
                                    @if(!empty($uc['use_case']))
                                        <p class="text-xs font-semibold text-[#0B1F3A]"><span class="text-[#F4511E] font-extrabold">Application:</span> {{ $uc['use_case'] }}</p>
                                    @endif
                                </div>
                                <div class="lg:col-span-5 space-y-2">
                                    @foreach(($uc['features'] ?? []) as $ft)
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
            </div>
        </section>
    @endif

    {{-- SECTION 05 & 06 — TECHNOLOGY STACK + IMPLEMENTATION APPROACH --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 space-y-5">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">TECHNOLOGY &amp; CAPABILITIES</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">
                            Technology Stack for <span class="text-[#F4511E]">{{ $industry->title }}</span>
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

                @if(!empty($industry->services))
                    <div class="lg:col-span-5 rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 sm:p-8 space-y-4">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">RECOMMENDED SERVICES</span>
                        <h3 class="text-xl font-extrabold text-[#0B1F3A]">Connected Capabilities</h3>
                        <div class="space-y-2.5">
                            @foreach($industry->services as $srvName)
                                @php
                                    $label = is_array($srvName) ? ($srvName['title'] ?? '') : $srvName;
                                    $srvUrl = $serviceRouteMap[$label] ?? '/services';
                                @endphp
                                <a href="{{ url($srvUrl) }}" class="group rounded-xl bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 px-4 py-3 flex items-center justify-between text-xs font-extrabold text-[#0B1F3A] hover:text-[#F4511E] transition-all">
                                    <span>{{ $label }}</span>
                                    <span>&rarr;</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            @if(!empty($deliverySteps))
                <div class="space-y-6">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">IMPLEMENTATION APPROACH</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">How We Deliver for <span class="text-[#F4511E]">{{ $industry->title }}</span></h2>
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
            @endif
        </div>
    </section>

    {{-- SECTION 07 — WHY TECH GOOGLY --}}
    @if(!empty($whyPoints))
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="text-center max-w-3xl mx-auto space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">WHY TECH GOOGLY</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                        Why Organizations Choose <span class="text-[#F4511E]">Our Engineering Team</span>
                    </h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($whyPoints as $wp)
                        <div class="rounded-2xl bg-white border border-[#E8ECF3] p-6 space-y-2.5 shadow-xs">
                            <span class="w-8 h-8 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-extrabold text-xs">&check;</span>
                            <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $wp['title'] }}</h3>
                            <p class="text-xs text-[#667085] leading-relaxed">{{ $wp['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- SECTION 08 — RELATED PROJECTS --}}
    @if(isset($projects) && $projects->isNotEmpty())
        <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR WORK</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Selected <span class="text-[#F4511E]">Engineering Work</span></h2>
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
                        <a href="{{ route('work.show', $proj->slug) }}" class="group rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] overflow-hidden shadow-xs hover:shadow-xl transition-all flex flex-col justify-between">
                            <div>
                                <div class="aspect-[16/10] bg-[#0B1F3A] overflow-hidden">
                                    @if($pImgUrl)
                                        <img src="{{ $pImgUrl }}" alt="{{ $proj->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @endif
                                </div>
                                <div class="p-6 space-y-2">
                                    @if($proj->category)
                                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-white text-[10px] font-extrabold uppercase tracking-wider text-[#F4511E]">{{ $proj->category }}</span>
                                    @endif
                                    <h3 class="text-base font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $proj->title }}</h3>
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

    {{-- SECTION 09 — INDUSTRY-SPECIFIC FAQ & OTHER INDUSTRIES --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]" x-data="{ openIndFaq: 0 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            @if($industryFaqs->isNotEmpty())
                <div class="text-center space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Questions About <span class="text-[#F4511E]">{{ $industry->title }}</span></h2>
                </div>

                <div class="space-y-3">
                    @foreach($industryFaqs as $idx => $faq)
                        <div class="rounded-2xl bg-white border border-[#E8ECF3] overflow-hidden">
                            <button type="button"
                                    @click="openIndFaq = (openIndFaq === {{ $idx }} ? -1 : {{ $idx }})"
                                    :aria-expanded="openIndFaq === {{ $idx }} ? 'true' : 'false'"
                                    class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-extrabold text-sm sm:text-base text-[#0B1F3A]">
                                <span>{{ $faq->question }}</span>
                                <span class="text-[#F4511E] text-lg shrink-0" x-text="openIndFaq === {{ $idx }} ? '−' : '+'">+</span>
                            </button>
                            <div x-show="openIndFaq === {{ $idx }}" x-collapse class="px-6 pb-5 text-xs sm:text-sm text-[#667085] leading-relaxed">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if(isset($otherIndustries) && $otherIndustries->isNotEmpty())
                <div class="pt-4 space-y-4">
                    <h3 class="text-lg font-extrabold text-[#0B1F3A]">Explore Other <span class="text-[#F4511E]">Industries</span></h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @foreach($otherIndustries as $other)
                            <a href="{{ route('industries.show', $other->slug) }}"
                               class="p-4 rounded-2xl bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 hover:shadow-md transition-all text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E] flex items-center justify-between gap-2">
                                <span>{{ $other->title }}</span>
                                <span>&rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- SECTION 10 — FINAL CONVERSION CTA --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl bg-gradient-to-br from-[#0B1F3A] via-[#13294B] to-[#1E1B4B] text-white p-8 sm:p-14 text-center space-y-6 shadow-2xl overflow-hidden">
                <div class="pointer-events-none absolute -top-20 -right-20 w-72 h-72 rounded-full bg-[#F4511E]/20 blur-3xl" aria-hidden="true"></div>
                <div class="relative z-10 space-y-4 max-w-2xl mx-auto">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-[0.16em] text-[#FF8A65]">{{ $eyebrow }}</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold leading-tight">
                        Let’s Build a Smarter Digital Future for <span class="text-[#F4511E]">{{ $industry->title }}</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300">
                        Speak directly with our engineering team from Ranaghat, Nadia, West Bengal, India to scope custom software, portals, or AI automation for your organization.
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3.5 pt-2">
                        <a href="{{ route('contact.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition-all">
                            <span>Discuss Your Project &rarr;</span>
                        </a>
                        <a href="{{ route('pricing.quote') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm transition-all">
                            <span>Request Custom Quote</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
