<x-app-layout>
    <x-slot:title>{{ $seo['title'] ?? 'Engineering Services & Capabilities | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? 'From custom software and mobile applications to AI-powered automation and business platforms, we engineer digital solutions that scale.' }}</x-slot:metaDescription>

    @php
        $schemaItemList = [];
        foreach ($services as $sIdx => $srvSchema) {
            $schemaItemList[] = [
                '@type' => 'ListItem',
                'position' => $sIdx + 1,
                'name' => $srvSchema->title,
                'url' => route('services.show', $srvSchema->slug),
            ];
        }

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    '@id' => url()->current() . '#webpage',
                    'url' => url()->current(),
                    'name' => $seo['title'] ?? 'Engineering Services & Capabilities | Tech Googly',
                    'description' => $seo['description'] ?? '',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => url()->current() . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => route('services.index')],
                    ],
                ],
                [
                    '@type' => 'ItemList',
                    'itemListElement' => $schemaItemList,
                ],
            ],
        ];
    @endphp

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- 1. HERO SECTION — TWO-COLUMN GRAPHIC-RICH COMPOSITION --}}
    <section class="relative bg-gradient-to-b from-[#F5F7FF] via-[#F9FAFF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/6 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-indigo-500/6 blur-3xl" aria-hidden="true"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                {{-- Left Column --}}
                <div class="lg:col-span-6 space-y-6">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                        <span class="text-slate-300">/</span>
                        <span class="text-[#0B1F3A] font-bold">Services</span>
                    </nav>

                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">
                            OUR SERVICES • DIGITAL ENGINEERING
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[50px] font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                        Technology Services Built to <span class="text-[#F4511E]">Move Your Business</span> Forward.
                    </h1>

                    <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-xl">
                        From custom software and mobile applications to AI-powered automation and business platforms, we engineer digital solutions that help businesses innovate, operate smarter and scale confidently.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="#services-overview"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>Explore Our Services</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('contact.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>Discuss Your Project</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                {{-- Right Column: Genuine Engineering Studio Photography --}}
                <div class="lg:col-span-6 relative">
                    <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                        <img src="{{ asset('storage/uploads/cms/services/services-main-hero.webp') }}"
                             alt="Tech Googly software engineering and digital product delivery team"
                             width="1400"
                             height="933"
                             fetchpriority="high"
                             class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 2. TRUST & CAPABILITIES STRIP --}}
    <section class="py-10 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach([
                    ['title' => 'Custom Software Engineering', 'desc' => 'Domain-driven web, API, and backend platforms tailored to your workflows.'],
                    ['title' => 'AI & Business Automation', 'desc' => 'Practical LLM agents, RAG knowledge bases, and automated pipelines.'],
                    ['title' => 'Enterprise Platforms', 'desc' => 'Unified CRM, ERP, billing, and multi-store inventory management systems.'],
                    ['title' => 'Digital Product Development', 'desc' => 'Human-centered UI/UX, cross-platform mobile apps, and growth SEO.'],
                ] as $cap)
                    <div class="p-5 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] flex items-start gap-3.5">
                        <span class="w-8 h-8 rounded-xl bg-orange-50 border border-orange-200/70 text-[#F4511E] flex items-center justify-center font-extrabold text-xs shrink-0">&check;</span>
                        <div class="space-y-1">
                            <h2 class="text-sm font-extrabold text-[#0B1F3A]">{{ $cap['title'] }}</h2>
                            <p class="text-xs text-[#667085] leading-relaxed">{{ $cap['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. SERVICES OVERVIEW — 4 PRIMARY SERVICE CATEGORIES --}}
    <section id="services-overview" class="py-16 sm:py-20 bg-[#F5F6FC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <div class="inline-flex items-center justify-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">WHAT WE DO</span>
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Complete Digital Services for <span class="text-[#F4511E]">Modern Businesses.</span>
                </h2>
                <p class="text-sm sm:text-base text-[#667085]">
                    Explore our engineering, AI, business systems and digital growth capabilities.
                </p>
            </div>

            @php
                $categoryConfigs = [
                    [
                        'title' => 'Development',
                        'desc' => 'High-concurrency websites, mobile apps, SaaS platforms, and secure API backends.',
                        'img' => asset('storage/uploads/cms/services/cat-development.webp'),
                        'accent' => 'text-[#F4511E] bg-orange-50',
                        'items' => [
                            ['label' => 'Website Development', 'slug' => 'website-development'],
                            ['label' => 'Mobile App Development', 'slug' => 'mobile-app-development'],
                            ['label' => 'Custom Software Engineering', 'slug' => 'custom-software-engineering'],
                            ['label' => 'SaaS Platform Development', 'slug' => 'saas-platform-development'],
                            ['label' => 'API & Backend Development', 'slug' => 'api-backend-development'],
                        ],
                    ],
                    [
                        'title' => 'AI & Automation',
                        'desc' => 'Custom LLM integrations, autonomous task agents, RAG search, and workflow automation.',
                        'img' => asset('storage/uploads/cms/services/cat-ai.webp'),
                        'accent' => 'text-indigo-700 bg-indigo-50',
                        'items' => [
                            ['label' => 'AI Development', 'slug' => 'ai-development'],
                            ['label' => 'Autonomous AI Agents', 'slug' => 'autonomous-ai-agents'],
                            ['label' => 'RAG & Knowledge Systems', 'slug' => 'rag-knowledge-systems'],
                            ['label' => 'AI Chatbots', 'slug' => 'ai-chatbots'],
                            ['label' => 'Workflow Automation', 'slug' => 'workflow-automation'],
                        ],
                    ],
                    [
                        'title' => 'Business Systems',
                        'desc' => 'Tailored CRM, ERP, finance & accounting, and multi-store inventory & POS systems.',
                        'img' => asset('storage/uploads/cms/services/cat-business.webp'),
                        'accent' => 'text-emerald-700 bg-emerald-50',
                        'items' => [
                            ['label' => 'CRM Development', 'slug' => 'crm-development'],
                            ['label' => 'ERP Development', 'slug' => 'erp-development'],
                            ['label' => 'Business Management Software', 'slug' => 'business-management-software'],
                            ['label' => 'Finance & Accounting Systems', 'slug' => 'finance-accounting-systems'],
                            ['label' => 'Inventory & POS Systems', 'slug' => 'inventory-pos-systems'],
                        ],
                    ],
                    [
                        'title' => 'Design & Growth',
                        'desc' => 'Human-centered UI/UX, product prototypes, technical SEO, and measurable growth.',
                        'img' => asset('storage/uploads/cms/services/cat-design.webp'),
                        'accent' => 'text-sky-700 bg-sky-50',
                        'items' => [
                            ['label' => 'UI/UX Design', 'slug' => 'ui-ux-design'],
                            ['label' => 'Product Design', 'slug' => 'product-design'],
                            ['label' => 'Digital Marketing', 'slug' => 'digital-marketing'],
                            ['label' => 'Technical SEO', 'slug' => 'technical-seo'],
                            ['label' => 'Brand & Growth Strategy', 'slug' => 'brand-growth-strategy'],
                        ],
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($categoryConfigs as $cat)
                    <div class="bg-white rounded-3xl border border-[#E8ECF3] shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="h-36 bg-slate-100 overflow-hidden relative">
                                <img src="{{ $cat['img'] }}" alt="{{ $cat['title'] }}" loading="lazy" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0B1F3A]/75 via-[#0B1F3A]/20 to-transparent flex items-end p-4">
                                    <h3 class="text-lg font-extrabold text-white">{{ $cat['title'] }}</h3>
                                </div>
                            </div>
                            <div class="p-5 space-y-4">
                                <p class="text-xs text-[#667085] leading-relaxed">{{ $cat['desc'] }}</p>
                                <ul class="space-y-1.5 border-t border-slate-100 pt-3">
                                    @foreach($cat['items'] as $srvLink)
                                        <li>
                                            <a href="{{ route('services.show', $srvLink['slug']) }}"
                                               class="group flex items-center justify-between gap-2 py-1 text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E] transition-colors">
                                                <span>{{ $srvLink['label'] }}</span>
                                                <span class="text-slate-400 group-hover:text-[#F4511E] group-hover:translate-x-0.5 transition-all">&rarr;</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="px-5 pb-5">
                            <a href="{{ route('services.show', $cat['items'][0]['slug']) }}"
                               class="inline-flex items-center justify-center w-full py-2.5 rounded-full bg-[#F5F6FC] hover:bg-[#F4511E] text-[#0B1F3A] hover:text-white text-xs font-bold transition-colors">
                                Explore {{ $cat['title'] }} &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. FEATURED SERVICES SHOWCASE --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">CORE CAPABILITIES</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                        Featured <span class="text-[#F4511E]">Engineering Services</span>
                    </h2>
                </div>
                <a href="{{ route('contact.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">
                    Request Technical Consultation &rarr;
                </a>
            </div>

            @php
                $featuredSlugs = [
                    'website-development' => 'uploads/cms/services/website-development/custom-website-development.jpg',
                    'mobile-app-development' => 'uploads/cms/services/mobile-apps-hero.jpg',
                    'custom-software-engineering' => 'uploads/cms/services/custom-software-hero.jpg',
                    'ai-development' => 'uploads/cms/services/ai-automation-hero.jpg',
                    'crm-development' => 'uploads/cms/services/business-systems-hero.jpg',
                    'saas-platform-development' => 'uploads/cms/services/saas-platform-development/saas-hero.jpg',
                ];
                $featuredList = $services->whereIn('slug', array_keys($featuredSlugs))->values();
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($featuredList as $srv)
                    @php
                        $srvMedia = $srv->image_media_id ? \App\Models\Media::find($srv->image_media_id) : null;
                        $srvImgRel = $srvMedia?->path ?? $srv->featured_image ?? ($featuredSlugs[$srv->slug] ?? 'uploads/cms/mega-menu/menu-services.webp');
                        $srvImgSrc = str_starts_with($srvImgRel, 'http') ? $srvImgRel : asset('storage/' . ltrim($srvImgRel, '/'));
                    @endphp
                    <a href="{{ route('services.show', $srv->slug) }}"
                       class="group rounded-3xl bg-white border border-[#E8ECF3] shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="aspect-video bg-slate-100 overflow-hidden">
                                <img src="{{ $srvImgSrc }}"
                                     alt="{{ $srv->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-6 space-y-2.5">
                                <h3 class="text-lg sm:text-xl font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">
                                    {{ $srv->title }}
                                </h3>
                                <p class="text-sm text-[#667085] leading-relaxed">{{ $srv->short_description }}</p>
                                @if(!empty($srv->technologies) && is_array($srv->technologies))
                                    <div class="flex flex-wrap gap-1.5 pt-2">
                                        @foreach(array_slice($srv->technologies, 0, 3) as $tech)
                                            <span class="px-2.5 py-0.5 rounded-md bg-[#F5F6FC] text-[11px] font-bold text-[#0B1F3A]">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="px-6 pb-6">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#F4511E]">
                                <span>Explore Service</span>
                                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. WHY CHOOSE TECH GOOGLY --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-t border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2.5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR ADVANTAGE</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Why Businesses Choose <span class="text-[#F4511E]">Tech Googly.</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['title' => 'Business-Focused Engineering', 'desc' => 'Every architectural decision maps directly to operational efficiency and customer conversion.'],
                    ['title' => 'Custom-Built Solutions', 'desc' => 'Tailored software built around your exact workflows with 100% client source code ownership.'],
                    ['title' => 'Scalable Architecture', 'desc' => 'Clean modular codebases, indexed databases, and queue-driven background processing.'],
                    ['title' => 'Modern Technology Stack', 'desc' => 'Production-proven frameworks including Laravel 12, React, Next.js, Flutter, and Redis.'],
                    ['title' => 'AI-Ready Development', 'desc' => 'Grounded RAG pipelines, chatbots, and workflow automation integrated securely.'],
                    ['title' => 'Long-Term Technical Support', 'desc' => 'Reliable post-launch maintenance, security updates, and iterative feature scaling.'],
                ] as $why)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-2">
                        <div class="w-9 h-9 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-extrabold text-sm">&check;</div>
                        <h3 class="text-lg font-extrabold text-[#0B1F3A]">{{ $why['title'] }}</h3>
                        <p class="text-sm text-[#667085] leading-relaxed">{{ $why['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. OUR TECHNOLOGY STACK (16 OFFICIAL SVG LOGOS) --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="space-y-2 max-w-3xl">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">TECHNOLOGY STACK</span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Built with <span class="text-[#F4511E]">Modern, Reliable and Scalable</span> Technologies
                </h2>
            </div>

            @php
                $techStackLogos = [
                    ['key' => 'laravel', 'label' => 'Laravel', 'bg' => 'bg-rose-50/40'],
                    ['key' => 'react', 'label' => 'React', 'bg' => 'bg-cyan-50/40'],
                    ['key' => 'nextjs', 'label' => 'Next.js', 'bg' => 'bg-slate-50/70'],
                    ['key' => 'flutter', 'label' => 'Flutter', 'bg' => 'bg-sky-50/40'],
                    ['key' => 'nodejs', 'label' => 'Node.js', 'bg' => 'bg-emerald-50/40'],
                    ['key' => 'mysql', 'label' => 'MySQL', 'bg' => 'bg-blue-50/40'],
                    ['key' => 'aws', 'label' => 'AWS', 'bg' => 'bg-amber-50/40'],
                    ['key' => 'docker', 'label' => 'Docker', 'bg' => 'bg-sky-50/40'],
                    ['key' => 'tailwindcss', 'label' => 'Tailwind CSS', 'bg' => 'bg-cyan-50/40'],
                    ['key' => 'vuejs', 'label' => 'Vue.js', 'bg' => 'bg-emerald-50/40'],
                    ['key' => 'angular', 'label' => 'Angular', 'bg' => 'bg-rose-50/40'],
                    ['key' => 'python', 'label' => 'Python', 'bg' => 'bg-blue-50/40'],
                    ['key' => 'php', 'label' => 'PHP', 'bg' => 'bg-indigo-50/40'],
                    ['key' => 'redis', 'label' => 'Redis', 'bg' => 'bg-rose-50/40'],
                    ['key' => 'git', 'label' => 'Git', 'bg' => 'bg-orange-50/40'],
                    ['key' => 'kubernetes', 'label' => 'Kubernetes', 'bg' => 'bg-blue-50/40'],
                ];
            @endphp

            <div class="grid grid-cols-4 lg:grid-cols-8 gap-2.5 sm:gap-4">
                @foreach($techStackLogos as $tech)
                    <div title="{{ $tech['label'] }}"
                         class="group rounded-2xl {{ $tech['bg'] }} bg-white/95 border border-[#E8ECF3] shadow-xs hover:shadow-md hover:border-[#F4511E]/40 lg:hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center gap-2 p-3 sm:p-4">
                        <div class="w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center">
                            <x-tech-logo :name="$tech['key']" />
                        </div>
                        <span class="text-[10px] sm:text-[11px] font-bold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors text-center leading-tight">
                            {{ $tech['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. OUR DEVELOPMENT APPROACH (6-STEP PROCESS) --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-t border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2.5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR 6-STEP ENGINEERING PROCESS</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    A Proven <span class="text-[#F4511E]">Development Process</span>
                </h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach([
                    ['num' => '01', 'title' => 'Discover', 'desc' => 'Understand goals & requirements.'],
                    ['num' => '02', 'title' => 'Strategize', 'desc' => 'Plan architecture & roadmap.'],
                    ['num' => '03', 'title' => 'Design', 'desc' => 'Craft intuitive UX/UI experiences.'],
                    ['num' => '04', 'title' => 'Build', 'desc' => 'Develop, test & integrate.'],
                    ['num' => '05', 'title' => 'Launch', 'desc' => 'Deploy with stability.'],
                    ['num' => '06', 'title' => 'Scale', 'desc' => 'Optimize & support growth.'],
                ] as $step)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-5 text-center space-y-2 shadow-xs">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full bg-[#F4511E] text-white text-[11px] font-extrabold">{{ $step['num'] }}</span>
                        <h3 class="text-base font-extrabold text-[#0B1F3A]">{{ $step['title'] }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. RELATED PROJECTS & WORK SHOWCASE --}}
    @if(isset($projects) && $projects->isNotEmpty())
        <section class="py-16 sm:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">REAL WORK</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                            Delivered <span class="text-[#F4511E]">Projects</span>
                        </h2>
                    </div>
                    <a href="{{ route('work.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-[#F4511E] text-[#F4511E] hover:bg-[#F4511E] hover:text-white text-xs font-bold transition-colors shrink-0">
                        <span>View All Work</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    @foreach($projects as $project)
                        <a href="{{ route('work.show', $project->slug) }}"
                           class="group rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                            <div>
                                @if(!empty($project->featured_image))
                                    <div class="aspect-video bg-slate-100 overflow-hidden relative">
                                        <img src="{{ Str::startsWith($project->featured_image, ['http://', 'https://', '/']) ? $project->featured_image : asset('storage/' . $project->featured_image) }}"
                                             alt="{{ $project->title }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 text-[#0B1F3A] text-[11px] font-bold">
                                            {{ $project->category }}
                                        </span>
                                    </div>
                                @endif
                                <div class="p-6 space-y-2">
                                    @if(!empty($project->industry))
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">{{ $project->industry }}</div>
                                    @endif
                                    <h3 class="text-lg font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $project->title }}</h3>
                                    <p class="text-xs sm:text-sm text-[#667085] line-clamp-2">{{ $project->short_description }}</p>
                                </div>
                            </div>
                            <div class="px-6 pb-6">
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
    @endif

    {{-- 9. FAQ SECTION --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-t border-[#E8ECF3]" x-data="{ openServiceFaq: 0 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center space-y-2.5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Questions About <span class="text-[#F4511E]">Our Services</span>
                </h2>
            </div>

            @php
                $serviceFaqs = (isset($faqs) && $faqs->isNotEmpty()) ? $faqs : collect([
                    (object)['question' => 'What services does Tech Googly provide?', 'answer' => 'We provide website development, mobile app development, custom software engineering, SaaS platforms, AI & business automation, ERP/CRM systems, UI/UX design, and digital marketing & technical SEO.'],
                    (object)['question' => 'Can Tech Googly build custom software for my business?', 'answer' => 'Yes. We engineer custom software tailored around your exact operational workflows, role permissions, and reporting needs.'],
                    (object)['question' => 'Do you develop mobile applications?', 'answer' => 'Yes, we build cross-platform iOS and Android mobile apps using Flutter and React Native integrated with secure backend APIs.'],
                    (object)['question' => 'Do you provide AI and business automation solutions?', 'answer' => 'Yes. We build grounded RAG knowledge systems, autonomous AI agents, AI chatbots, and workflow automation pipelines.'],
                    (object)['question' => 'Can you integrate new software with existing business systems?', 'answer' => 'Yes. We build REST APIs, webhook pipelines, and custom connectors to sync seamlessly with your existing tools.'],
                    (object)['question' => 'How can I request a custom project quotation?', 'answer' => 'Visit our Request Custom Quote or Contact page to share your requirements, and our team will respond within 24 hours.'],
                ]);
            @endphp

            <div class="space-y-3.5">
                @foreach($serviceFaqs as $fIdx => $faq)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] shadow-xs overflow-hidden">
                        <button type="button"
                                @click="openServiceFaq = (openServiceFaq === {{ $fIdx }} ? null : {{ $fIdx }})"
                                :aria-expanded="openServiceFaq === {{ $fIdx }} ? 'true' : 'false'"
                                class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 hover:bg-slate-50/60 transition-colors">
                            <span class="font-bold text-[#0B1F3A] text-sm sm:text-base">{{ $faq->question }}</span>
                            <span class="w-7 h-7 rounded-full bg-orange-50 text-[#F4511E] flex items-center justify-center font-bold shrink-0"
                                  x-text="openServiceFaq === {{ $fIdx }} ? '−' : '+'"></span>
                        </button>
                        <div x-show="openServiceFaq === {{ $fIdx }}" x-collapse class="px-6 pb-5 pt-3 border-t border-slate-100 text-sm text-[#667085] leading-relaxed">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 10. FINAL CTA SECTION --}}
    <section class="py-14 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl bg-gradient-to-r from-[#071A38] via-[#0B1F3A] to-[#071A38] text-white p-8 sm:p-10 lg:p-12 overflow-hidden shadow-xl">
                <div class="pointer-events-none absolute -bottom-10 -right-10 w-64 h-64 rounded-full bg-[#F4511E]/25 blur-2xl" aria-hidden="true"></div>
                <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-6">
                    <div class="space-y-2.5 text-center lg:text-left max-w-2xl">
                        <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                            Ready to Build <span class="text-[#F4511E]">Something Meaningful?</span>
                        </h2>
                        <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                            Tell us about your business goals. Let's explore the right technology solution together.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-3.5 shrink-0">
                        <a href="{{ route('pricing.quote') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/30 hover:-translate-y-0.5 transition-all">
                            <span>Discuss Your Project</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('contact.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm transition-all">
                            <span>Contact Tech Googly</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
