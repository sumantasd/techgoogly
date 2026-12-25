<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/industries';
        $heroImgUrl = asset('storage/uploads/cms/industries/industries-hero.webp');

        $deliverySteps = [
            ['num' => '01', 'title' => 'Discover',   'desc' => 'Audit sector compliance, operational bottlenecks, and user workflows.'],
            ['num' => '02', 'title' => 'Strategize', 'desc' => 'Define domain data models, integrations, and rollout milestones.'],
            ['num' => '03', 'title' => 'Design',     'desc' => 'Craft intuitive, role-specific web, mobile, and portal experiences.'],
            ['num' => '04', 'title' => 'Engineer',   'desc' => 'Build resilient custom software, ERP/CRM, and AI automation pipelines.'],
            ['num' => '05', 'title' => 'Deploy',     'desc' => 'Execute QA testing, security hardening, and zero-downtime cloud launch.'],
            ['num' => '06', 'title' => 'Scale',      'desc' => 'Monitor live telemetry, optimize speed, and expand capabilities.'],
        ];

        $whyChoose = [
            ['title' => 'Industry-Focused Engineering', 'desc' => 'Solutions tailored around your sector’s exact compliance, billing, and operational realities.'],
            ['title' => 'Custom Software Development',  'desc' => 'Purpose-built Laravel, mobile, and SaaS platforms—never rigid one-size-fits-all templates.'],
            ['title' => 'AI & Business Automation',     'desc' => 'Practical RAG knowledge search, document OCR, chatbots, and queue-driven workflow automation.'],
            ['title' => 'Scalable Architecture',        'desc' => 'Indexed databases, Redis caching, and containerized cloud deployments built for growth.'],
            ['title' => 'Security-Focused Development', 'desc' => 'Role-based access control, encrypted data transport, and auditable transaction logs.'],
            ['title' => 'Long-Term Technical Support',  'desc' => 'Dedicated post-launch maintenance, security patching, and iterative feature delivery.'],
        ];

        $industryFaqs = collect([
            (object)[
                'question' => 'How does Tech Googly tailor software solutions for different industries?',
                'answer' => 'We begin every engagement by mapping your industry’s specific workflows—such as patient/clinic scheduling in Healthcare, GST & inventory in Retail, or BOM & dispatch in Manufacturing—so the software fits how your team actually operates.',
            ],
            (object)[
                'question' => 'Can you integrate industry software with our existing Tally, ERP, or payment tools?',
                'answer' => 'Yes. We engineer secure REST APIs, webhooks, and scheduled sync pipelines to connect custom platforms with Razorpay, Stripe, accounting software, WhatsApp Business, and logistics couriers.',
            ],
            (object)[
                'question' => 'Do we retain full ownership of custom industry platforms we build with you?',
                'answer' => 'Yes. Upon milestone completion and settlement, 100% of custom source code, database schemas, and intellectual property belong to your organization.',
            ],
        ])->merge($faqs)->take(5);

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
                    'name' => $seo['title'] ?? 'Industries We Serve | Tech Googly',
                    'description' => $seo['description'] ?? '',
                    'inLanguage' => 'en',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Industries', 'item' => $pageUrl],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => $pageUrl . '#faq',
                    'mainEntity' => $industryFaqs->map(fn ($f) => [
                        '@type' => 'Question',
                        'name' => $f->question,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
                    ])->values()->toArray(),
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Industries We Serve | Industry-Specific Software & AI Solutions – Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? 'Explore industry-specific custom software, web platforms, ERP/CRM systems, and AI automation solutions built by Tech Googly across 12 major industries.' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- SECTION 1 — HERO --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/8 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                        <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                        <span class="text-slate-300">/</span>
                        <span class="text-[#0B1F3A] font-bold">Industries</span>
                    </nav>

                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">
                            INDUSTRIES WE SERVE
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[46px] font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                        Technology Solutions Built for <span class="text-[#F4511E]">Every Industry</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-xl">
                        From healthcare and finance to retail, manufacturing, and logistics, Tech Googly engineers industry-specific software development, digital transformation solutions, and AI automation tailored to your operations.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="{{ route('solutions.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>Explore Our Solutions</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('contact.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>Discuss Your Industry</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative rounded-3xl bg-white border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-2xl">
                        <div class="relative rounded-2xl overflow-hidden aspect-[3/2] bg-[#0B1F3A]">
                            <img src="{{ $heroImgUrl }}"
                                 alt="Modern enterprise architecture and corporate technology towers across industries"
                                 width="1000" height="667"
                                 fetchpriority="high"
                                 class="w-full h-full object-cover object-center">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1F3A]/85 via-[#0B1F3A]/15 to-transparent flex items-end p-5 sm:p-6">
                                <div class="w-full flex flex-wrap items-center justify-between gap-3 text-white">
                                    <div>
                                        <div class="text-[10px] font-extrabold uppercase tracking-widest text-[#FF8A65]">DOMAIN ENGINEERING</div>
                                        <div class="text-sm sm:text-base font-extrabold">12 Specialized Industry Sectors</div>
                                    </div>
                                    <span class="px-3 py-1 rounded-full bg-[#F4511E] text-white text-[11px] font-bold">Custom Software &amp; AI</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 2 — INDUSTRY OVERVIEW --}}
    <section class="py-14 sm:py-16 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">SECTOR-SPECIFIC DIGITAL TRANSFORMATION</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                Custom Software Solutions Built Around <span class="text-[#F4511E]">Real Domain Workflows</span>
            </h2>
            <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                Every industry faces distinct regulatory, operational, and customer-experience demands. Rather than forcing generic templates onto specialized teams, we combine <a href="{{ route('services.show', 'custom-software-engineering') }}" class="text-[#F4511E] font-semibold hover:underline">custom software engineering</a>, <a href="{{ route('solutions.show', 'erp-crm-systems') }}" class="text-[#F4511E] font-semibold hover:underline">ERP &amp; CRM systems</a>, and <a href="{{ route('solutions.show', 'ai-development-automation') }}" class="text-[#F4511E] font-semibold hover:underline">industry automation solutions</a> to streamline operations and accelerate measurable growth.
            </p>
        </div>
    </section>

    {{-- SECTION 3 — EXPLORE 12 INDUSTRIES (REAL DEDICATED PHOTOGRAPHY) --}}
    <section id="explore-industries" class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">ALL 12 APPROVED INDUSTRIES</span>
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Explore the <span class="text-[#F4511E]">Industries We Serve</span>
                </h2>
                <p class="text-sm sm:text-base text-[#667085]">
                    Select your sector to discover tailored web platforms, mobile apps, enterprise software, and AI workflows.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7">
                @foreach($industries as $idx => $ind)
                    @php
                        $indImg = $ind->featured_image
                            ? asset('storage/' . ltrim($ind->featured_image, '/'))
                            : asset('storage/uploads/cms/industries/industries-hero.webp');
                    @endphp
                    <a href="{{ route('industries.show', $ind->slug) }}"
                       class="group rounded-3xl bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 overflow-hidden shadow-xs hover:shadow-xl transition-all duration-200 flex flex-col justify-between">
                        <div>
                            <div class="relative aspect-[3/2] bg-[#0B1F3A] overflow-hidden">
                                <img src="{{ $indImg }}"
                                     alt="{{ $ind->title }} technology and digital transformation solutions by Tech Googly"
                                     width="1000" height="667"
                                     loading="lazy"
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                                <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#0B1F3A]/85 backdrop-blur text-white text-[10px] font-mono font-bold">
                                    {{ str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                            <div class="p-6 space-y-2.5">
                                <h3 class="text-lg font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">
                                    {{ $ind->title }}
                                </h3>
                                <p class="text-xs sm:text-sm text-[#667085] leading-relaxed line-clamp-3">
                                    {{ $ind->short_description }}
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-3 border-t border-[#E8ECF3] flex items-center justify-between text-xs font-bold text-[#F4511E]">
                            <span>Explore Industry</span>
                            <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 4 — INDUSTRY-SPECIFIC TECHNOLOGY SOLUTIONS --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">INDUSTRY TECHNOLOGY ARCHITECTURE</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                    Solving Complex Sector Challenges with <span class="text-[#F4511E]">Connected Systems</span>
                </h2>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                    Whether automating multi-warehouse billing in retail, digitizing patient portals in healthcare, or orchestrating fleet dispatch in logistics, we connect web, mobile, and AI layers into one reliable platform.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <a href="{{ route('services.show', 'website-development') }}" class="p-4 rounded-2xl bg-[#F5F6FC] hover:bg-orange-50/60 border border-[#E8ECF3] transition-colors space-y-1">
                        <div class="text-xs font-extrabold text-[#0B1F3A]">Web &amp; Customer Portals &rarr;</div>
                        <p class="text-xs text-[#667085]">High-concurrency booking, e-commerce, and client self-service portals.</p>
                    </a>
                    <a href="{{ route('services.show', 'mobile-app-development') }}" class="p-4 rounded-2xl bg-[#F5F6FC] hover:bg-orange-50/60 border border-[#E8ECF3] transition-colors space-y-1">
                        <div class="text-xs font-extrabold text-[#0B1F3A]">Enterprise Mobility Apps &rarr;</div>
                        <p class="text-xs text-[#667085]">iOS and Android apps for field teams, deliveries, and customers.</p>
                    </a>
                    <a href="{{ route('services.show', 'erp-development') }}" class="p-4 rounded-2xl bg-[#F5F6FC] hover:bg-orange-50/60 border border-[#E8ECF3] transition-colors space-y-1">
                        <div class="text-xs font-extrabold text-[#0B1F3A]">Custom ERP &amp; CRM &rarr;</div>
                        <p class="text-xs text-[#667085]">Unified inventory, procurement, HRMS, sales pipelines, and GST billing.</p>
                    </a>
                    <a href="{{ route('solutions.show', 'rag-knowledge-systems') }}" class="p-4 rounded-2xl bg-[#F5F6FC] hover:bg-orange-50/60 border border-[#E8ECF3] transition-colors space-y-1">
                        <div class="text-xs font-extrabold text-[#0B1F3A]">AI &amp; RAG Automation &rarr;</div>
                        <p class="text-xs text-[#667085]">Private document intelligence, chatbots, and automated workflows.</p>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-3 shadow-lg">
                    <img src="{{ asset('images/techgoogly-office-team.webp') }}"
                         alt="Tech Googly engineering team designing industry-specific software solutions"
                         width="960" height="640"
                         loading="lazy"
                         class="w-full h-auto rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 5 — OUR APPROACH (6-STEP PROCESS) --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-3xl mx-auto space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR APPROACH</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    How We Deliver <span class="text-[#F4511E]">Industry Solutions</span>
                </h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($deliverySteps as $ds)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-5 space-y-2 shadow-xs">
                        <span class="text-xs font-mono font-extrabold text-[#F4511E]">{{ $ds['num'] }}</span>
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $ds['title'] }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed">{{ $ds['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 6 — FEATURED PROJECTS --}}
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

    {{-- SECTION 7 — WHY TECH GOOGLY --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-3xl mx-auto space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">WHY TECH GOOGLY</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Built for <span class="text-[#F4511E]">Domain Precision &amp; Scale</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($whyChoose as $wc)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-6 space-y-2.5 shadow-xs">
                        <div class="w-9 h-9 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-[#F4511E] flex items-center justify-center font-extrabold text-sm">&check;</div>
                        <h3 class="text-base font-extrabold text-[#0B1F3A]">{{ $wc['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">{{ $wc['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 8 — FAQ --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]" x-data="{ openFaq: 0 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Industry <span class="text-[#F4511E]">Questions &amp; Answers</span></h2>
            </div>

            <div class="space-y-3">
                @foreach($industryFaqs as $idx => $faq)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] overflow-hidden">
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

    {{-- SECTION 9 — FINAL CTA --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl bg-gradient-to-br from-[#0B1F3A] via-[#13294B] to-[#1E1B4B] text-white p-8 sm:p-14 text-center space-y-6 shadow-2xl overflow-hidden">
                <div class="pointer-events-none absolute -top-20 -right-20 w-72 h-72 rounded-full bg-[#F4511E]/20 blur-3xl" aria-hidden="true"></div>
                <div class="relative z-10 space-y-4 max-w-2xl mx-auto">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-[0.16em] text-[#FF8A65]">START YOUR PROJECT</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold leading-tight">
                        Let's Build Technology <span class="text-[#F4511E]">Around Your Industry.</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300">
                        Share your operational goals and our engineering team will design a scalable roadmap for your sector.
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
