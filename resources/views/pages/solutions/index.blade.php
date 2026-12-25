<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/solutions';

        $techStack = [
            ['key' => 'laravel',    'name' => 'Laravel'],
            ['key' => 'react',      'name' => 'React'],
            ['key' => 'nextjs',     'name' => 'Next.js'],
            ['key' => 'flutter',    'name' => 'Flutter'],
            ['key' => 'nodejs',     'name' => 'Node.js'],
            ['key' => 'python',     'name' => 'Python'],
            ['key' => 'php',        'name' => 'PHP'],
            ['key' => 'mysql',      'name' => 'MySQL'],
            ['key' => 'aws',        'name' => 'AWS'],
            ['key' => 'docker',     'name' => 'Docker'],
            ['key' => 'redis',      'name' => 'Redis'],
            ['key' => 'kubernetes', 'name' => 'Kubernetes'],
        ];

        $approachSteps = [
            ['num' => '01', 'title' => 'Discover',   'desc' => 'Audit operational bottlenecks, workflows, and stakeholder requirements.'],
            ['num' => '02', 'title' => 'Strategize', 'desc' => 'Define technical architecture, integrations, and milestone scope.'],
            ['num' => '03', 'title' => 'Design',     'desc' => 'Craft intuitive interfaces, role dashboards, and user journeys.'],
            ['num' => '04', 'title' => 'Engineer',   'desc' => 'Build resilient backend services, APIs, and AI automation pipelines.'],
            ['num' => '05', 'title' => 'Deploy',     'desc' => 'Execute QA testing, security checks, and zero-downtime cloud launch.'],
            ['num' => '06', 'title' => 'Scale',      'desc' => 'Monitor telemetry, optimize performance, and expand capabilities.'],
        ];

        $whyChoose = [
            ['title' => 'Business-First Thinking', 'desc' => 'Every technical decision starts with your operational bottlenecks, ROI, and team workflows.'],
            ['title' => 'Custom Engineering',      'desc' => 'Software architected around how your organization actually operates—no rigid workarounds.'],
            ['title' => 'AI-Ready Architecture',   'desc' => 'Clean APIs, structured data pipelines, and modular services built for practical AI integration.'],
            ['title' => 'Scalable Technology',     'desc' => 'Queue-backed backends, indexed databases, and cloud infrastructure ready for growth.'],
            ['title' => 'Secure Development',      'desc' => 'Role-based access control, encrypted transport, input validation, and audit logging.'],
            ['title' => 'Long-Term Support',       'desc' => 'Dedicated post-launch monitoring, security updates, and iterative feature enhancements.'],
        ];

        $faqList = $faqs->isNotEmpty() ? $faqs : collect([
            (object)['question' => 'How does Tech Googly determine the right technology solution for our business?', 'answer' => 'We begin with a structured discovery session to audit your current workflows, software tools, and operational goals before recommending a custom architecture.'],
            (object)['question' => 'Can you integrate new solutions with our existing CRM, ERP, or accounting tools?', 'answer' => 'Yes. We engineer RESTful APIs, webhooks, and scheduled sync pipelines to connect new platforms seamlessly with your existing business systems.'],
            (object)['question' => 'Do we retain full ownership of custom-built software and source code?', 'answer' => 'Yes. Upon milestone completion and settlement, 100% of custom source code and intellectual property belongs to your organization.'],
        ]);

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
                ],
                [
                    '@type' => 'CollectionPage',
                    '@id' => $pageUrl . '#webpage',
                    'url' => $pageUrl,
                    'name' => $seo['title'] ?? 'Enterprise Technology & AI Solutions | Tech Googly',
                    'description' => $seo['description'] ?? '',
                    'inLanguage' => 'en',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Solutions', 'item' => $pageUrl],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => $pageUrl . '#faq',
                    'mainEntity' => $faqList->map(fn ($f) => [
                        '@type' => 'Question',
                        'name' => $f->question,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
                    ])->values()->toArray(),
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Enterprise Technology & AI Solutions | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? 'Explore Tech Googly’s nine core enterprise solutions.' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- SECTION 1 — HERO (TWO-COLUMN ENTERPRISE LAYOUT + BESPOKE CODE ILLUSTRATION) --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-28 -right-24 w-[28rem] h-[28rem] rounded-full bg-indigo-500/10 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-[#F4511E]/8 blur-3xl" aria-hidden="true"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Left Column --}}
                <div class="lg:col-span-6 space-y-6">
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                        <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                        <span class="text-slate-300">/</span>
                        <span class="text-[#0B1F3A] font-bold">Solutions</span>
                    </nav>

                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">
                            BUSINESS SOLUTIONS
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[46px] font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                        Intelligent Technology Solutions That <span class="text-[#F4511E]">Move Your Business Forward</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-xl">
                        From custom software and enterprise systems to AI-powered automation, we design and engineer intelligent solutions that simplify operations, accelerate growth and create measurable business impact.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="#nine-core-solutions"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>Explore Our Solutions</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('contact.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>Discuss Your Project</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-2">
                        @foreach(['Custom-Built Solutions', 'Scalable Architecture', 'Business-Focused Engineering'] as $trust)
                            <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-white border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] shadow-xs">
                                <span class="w-4 h-4 rounded-full bg-[#F4511E]/15 text-[#F4511E] inline-flex items-center justify-center shrink-0 text-[10px]">&check;</span>
                                <span class="truncate">{{ $trust }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Right Column: Enterprise AI & Software Engineering Photography --}}
                <div class="lg:col-span-6">
                    <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                        <img src="{{ asset('storage/uploads/cms/solutions/solutions-hero.webp') }}"
                             alt="AI and software engineering professionals collaborating in a modern technology office"
                             width="1400"
                             height="933"
                             fetchpriority="high"
                             class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 2 — NINE CORE SOLUTIONS (STRICTLY 9 APPROVED CATEGORIES) --}}
    <section id="nine-core-solutions" class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">NINE CORE SOLUTIONS</span>
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                    Technology Solutions Built <span class="text-[#F4511E]">Around Your Business</span>
                </h2>
                <p class="text-sm sm:text-base text-[#667085]">
                    Nine focused enterprise solution domains engineered to automate operations, unify data, and scale with confidence.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($solutions as $idx => $sol)
                    @php
                        $solUrl = $sol->slug === 'ai-engineering-hub'
                            ? route('solutions.ai-hub')
                            : route('solutions.show', $sol->slug);
                        $caps = is_array($sol->features) && !empty($sol->features)
                            ? array_slice($sol->features, 0, 2)
                            : [];
                    @endphp
                    <a href="{{ $solUrl }}" class="group rounded-3xl bg-[#F5F6FC] hover:bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 p-5 sm:p-6 shadow-xs hover:shadow-xl transition-all duration-200 flex flex-col justify-between space-y-5">
                        <div class="space-y-4">
                            @php
                                $solImgPath = !empty($sol->featured_image)
                                    ? $sol->featured_image
                                    : "uploads/cms/solutions/{$sol->slug}.webp";
                                $solImgUrl = \Illuminate\Support\Str::startsWith($solImgPath, ['http://', 'https://', '/'])
                                    ? $solImgPath
                                    : asset('storage/' . ltrim($solImgPath, '/'));
                            @endphp
                            <div class="rounded-2xl overflow-hidden bg-white border border-[#E8ECF3] aspect-[3/2]">
                                <img src="{{ $solImgUrl }}"
                                     alt="{{ $sol->title }}"
                                     width="1400"
                                     height="933"
                                     loading="lazy"
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-mono font-extrabold uppercase tracking-wider text-[#F4511E]">
                                    Solution {{ str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>

                            <div class="space-y-1.5">
                                <h3 class="text-lg font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">
                                    {{ $sol->title }}
                                </h3>
                                <p class="text-xs sm:text-sm text-[#667085] leading-relaxed line-clamp-3">
                                    {{ $sol->short_description }}
                                </p>
                            </div>

                            @if(!empty($caps))
                                <ul class="space-y-1.5 pt-1">
                                    @foreach($caps as $cap)
                                        <li class="flex items-start gap-2 text-xs font-semibold text-[#0B1F3A]">
                                            <span class="text-[#F4511E] mt-0.5">&bull;</span>
                                            <span>{{ is_array($cap) ? ($cap['title'] ?? '') : $cap }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-[#E8ECF3] flex items-center justify-between text-xs font-bold text-[#F4511E]">
                            <span>Explore Solution</span>
                            <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 3 — FEATURED SOLUTIONS (BESPOKE CODE-CRAFTED ILLUSTRATIONS, ZERO SERVICE IMAGES) --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">FEATURED SOLUTIONS</span>
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Flagship Architectures for <span class="text-[#F4511E]">Modern Enterprises</span>
                </h2>
            </div>

            <div class="space-y-10">
                @foreach($featuredSolutions as $fIdx => $fSol)
                    @php
                        $isEven = ($fIdx % 2 === 1);
                        $fUrl = $fSol->slug === 'ai-engineering-hub' ? route('solutions.ai-hub') : route('solutions.show', $fSol->slug);
                        $fBenefits = is_array($fSol->benefits) ? array_slice($fSol->benefits, 0, 4) : [];
                    @endphp
                    <div class="rounded-3xl bg-white border border-[#E8ECF3] p-6 sm:p-10 shadow-lg">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                            {{-- Photography Column --}}
                            <div class="lg:col-span-6 {{ $isEven ? 'lg:order-2' : 'lg:order-1' }}">
                                <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-md">
                                    <div class="rounded-2xl overflow-hidden aspect-[3/2]">
                                        <img src="{{ asset('storage/uploads/cms/solutions/featured-' . $fSol->slug . '.webp') }}"
                                             alt="{{ $fSol->title }} — Enterprise Solution by Tech Googly"
                                             width="1400"
                                             height="933"
                                             loading="lazy"
                                             class="w-full h-full object-cover object-center">
                                    </div>
                                </div>
                            </div>

                            {{-- Content Column --}}
                            <div class="lg:col-span-6 {{ $isEven ? 'lg:order-1' : 'lg:order-2' }} space-y-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] text-[11px] font-extrabold uppercase tracking-wider text-[#F4511E]">
                                    Featured Solution {{ str_pad((string)($fIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <h3 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">{{ $fSol->title }}</h3>
                                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">{{ $fSol->short_description }}</p>

                                @if(!empty($fBenefits))
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                                        @foreach($fBenefits as $ben)
                                            <div class="flex items-start gap-2 text-xs font-bold text-[#0B1F3A]">
                                                <span class="text-[#F4511E]">&check;</span>
                                                <span>{{ is_array($ben) ? ($ben['title'] ?? '') : $ben }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="pt-2">
                                    <a href="{{ $fUrl }}"
                                       class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#0B1F3A] hover:bg-[#F4511E] text-white font-bold text-xs transition-colors">
                                        <span>Explore {{ $fSol->title }}</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 4 — OUR APPROACH (6-STEP CONNECTED PROCESS WITH SVG/CSS GRAPHICS) --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">OUR APPROACH</span>
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    A Structured <span class="text-[#F4511E]">6-Step Delivery</span> Process
                </h2>
                <p class="text-sm sm:text-base text-[#667085]">
                    From initial discovery to production scaling, every solution follows a disciplined engineering lifecycle.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($approachSteps as $as)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 space-y-2.5 relative">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-mono font-extrabold text-[#F4511E]">{{ $as['num'] }}</span>
                            <span class="w-2 h-2 rounded-full bg-[#0B1F3A]/20"></span>
                        </div>
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $as['title'] }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed">{{ $as['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 5 — INDUSTRIES WE SUPPORT (12 APPROVED INDUSTRIES) --}}
    @if($industries->isNotEmpty())
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">INDUSTRIES WE SUPPORT</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                        Domain-Aligned Solutions Across <span class="text-[#F4511E]">12 Industries</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($industries as $ind)
                        <a href="{{ route('industries.show', $ind->slug) }}" class="group rounded-2xl bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 p-5 shadow-xs hover:shadow-md transition-all flex flex-col justify-between space-y-3">
                            <div class="space-y-2">
                                <div class="w-9 h-9 rounded-xl bg-[#F5F6FC] group-hover:bg-[#F4511E] text-[#F4511E] group-hover:text-white flex items-center justify-center transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                                </div>
                                <h3 class="text-sm font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $ind->title }}</h3>
                                <p class="text-xs text-[#667085] leading-relaxed line-clamp-2">{{ $ind->short_description }}</p>
                            </div>
                            <span class="text-[11px] font-bold text-[#F4511E]">View Industry &rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- SECTION 6 — WHY TECH GOOGLY --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">WHY TECH GOOGLY</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Engineering Built for <span class="text-[#F4511E]">Long-Term Reliability</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($whyChoose as $wc)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 space-y-2.5">
                        <div class="w-9 h-9 rounded-xl bg-white border border-[#E8ECF3] text-[#F4511E] flex items-center justify-center font-extrabold text-sm shadow-xs">&check;</div>
                        <h3 class="text-base font-extrabold text-[#0B1F3A]">{{ $wc['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">{{ $wc['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 7 — TECHNOLOGY CAPABILITIES --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">TECHNOLOGY CAPABILITIES</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Modern, Proven <span class="text-[#F4511E]">Technology Stack</span>
                </h2>
            </div>

            <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($techStack as $tech)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-4 flex flex-col items-center justify-center gap-2.5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all">
                        <x-tech-logo :name="$tech['key']" class="w-9 h-9" />
                        <span class="text-xs font-bold text-[#0B1F3A]">{{ $tech['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 8 — FEATURED PROJECTS --}}
    @if($projects->isNotEmpty())
        <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR WORK</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Featured <span class="text-[#F4511E]">Projects</span></h2>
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

    {{-- SECTION 9 — FAQ --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]" x-data="{ openFaq: 0 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center space-y-3">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Common <span class="text-[#F4511E]">Questions</span></h2>
            </div>

            <div class="space-y-3">
                @foreach($faqList as $idx => $faq)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] overflow-hidden">
                        <button type="button"
                                @click="openFaq = (openFaq === {{ $idx }} ? -1 : {{ $idx }})"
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
        </div>
    </section>

    {{-- SECTION 10 — FINAL CTA --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl bg-gradient-to-br from-[#0B1F3A] via-[#13294B] to-[#1E1B4B] text-white p-8 sm:p-14 text-center space-y-6 shadow-2xl overflow-hidden">
                <div class="pointer-events-none absolute -top-20 -right-20 w-72 h-72 rounded-full bg-[#F4511E]/20 blur-3xl" aria-hidden="true"></div>
                <div class="relative z-10 space-y-4 max-w-2xl mx-auto">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-[0.16em] text-[#FF8A65]">START YOUR TRANSFORMATION</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold leading-tight">
                        Have a Business Challenge <span class="text-[#F4511E]">Worth Solving?</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300">
                        Let's turn your business requirements into a practical, scalable technology solution.
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3.5 pt-2">
                        <a href="{{ route('pricing.quote') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition-all">
                            <span>Start Your Project</span>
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
</x-app-layout>
