<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/company';
        $heroImgUrl = asset('storage/uploads/cms/company/company-hero.webp');
        $whoImgUrl = asset('storage/uploads/cms/company/who-we-are.webp');
        $whyImgUrl = asset('storage/uploads/cms/company/why-techgoogly.webp');
        $approachImgUrl = asset('storage/uploads/cms/company/our-approach.webp');

        $capabilities = [
            ['title' => 'Website Development', 'desc' => 'High-converting corporate websites, CMS platforms, and dynamic web portals built for speed and search visibility.', 'url' => route('services.show', 'website-development')],
            ['title' => 'Mobile App Development', 'desc' => 'Native and cross-platform Android and iOS applications engineered with smooth user journeys and reliable APIs.', 'url' => route('services.show', 'mobile-app-development')],
            ['title' => 'Custom Software Engineering', 'desc' => 'Tailored business applications, multi-role portals, and legacy system modernizations built around your operations.', 'url' => route('services.show', 'custom-software-engineering')],
            ['title' => 'AI Development & Automation', 'desc' => 'Custom machine learning, private RAG knowledge systems, autonomous AI agents, and intelligent workflow automation.', 'url' => route('solutions.show', 'ai-development-automation')],
            ['title' => 'ERP & CRM Systems', 'desc' => 'Unified customer relationship, sales pipeline, inventory, finance, and enterprise resource planning platforms.', 'url' => route('solutions.show', 'erp-crm-systems')],
            ['title' => 'E-Commerce & Retail Solutions', 'desc' => 'Scalable B2C and B2B online stores, multi-vendor marketplaces, cloud POS, and warehouse stock synchronization.', 'url' => route('industries.show', 'ecommerce-retail')],
            ['title' => 'Digital Marketing & Technical SEO', 'desc' => 'Data-driven performance marketing, Core Web Vitals optimization, schema engineering, and conversion rate growth.', 'url' => route('services.show', 'digital-marketing')],
            ['title' => 'UI/UX & Product Design', 'desc' => 'User research, interactive wireframing, design systems, and clean interfaces crafted for clarity and adoption.', 'url' => route('services.show', 'ui-ux-design')],
            ['title' => 'Cloud & Backend Engineering', 'desc' => 'Resilient APIs, microservices, Docker containerization, AWS infrastructure, and automated CI/CD pipelines.', 'url' => route('solutions.show', 'cloud-architecture')],
        ];

        $techStack = [
            ['key' => 'laravel', 'name' => 'Laravel'],
            ['key' => 'php', 'name' => 'PHP'],
            ['key' => 'react', 'name' => 'React'],
            ['key' => 'nextjs', 'name' => 'Next.js'],
            ['key' => 'flutter', 'name' => 'Flutter'],
            ['key' => 'nodejs', 'name' => 'Node.js'],
            ['key' => 'mysql', 'name' => 'MySQL'],
            ['key' => 'python', 'name' => 'Python'],
            ['key' => 'aws', 'name' => 'AWS'],
            ['key' => 'docker', 'name' => 'Docker'],
            ['key' => 'redis', 'name' => 'Redis'],
            ['key' => 'tailwindcss', 'name' => 'Tailwind CSS'],
        ];

        $whyPoints = [
            ['title' => 'Business-Focused Development', 'desc' => 'Every architecture and feature decision starts with your operational bottlenecks, workflows, and commercial goals.'],
            ['title' => 'Custom-Built Technology', 'desc' => 'Software engineered specifically around how your organization operates—without forcing rigid off-the-shelf workarounds.'],
            ['title' => 'Modern Engineering Practices', 'desc' => 'Clean, maintainable codebases, version control, automated testing, and structured code reviews.'],
            ['title' => 'Scalable Application Architecture', 'desc' => 'Modular backends, indexed databases, Redis caching, and queue workers ready for growing workloads.'],
            ['title' => 'AI & Automation Capabilities', 'desc' => 'Practical LLM, RAG, chatbot, and process automation integrations grounded in your real business data.'],
            ['title' => 'User-Centered Design', 'desc' => 'Intuitive dashboards, responsive mobile interfaces, and low-friction customer journeys that teams actually adopt.'],
            ['title' => 'API & Third-Party Integrations', 'desc' => 'Seamless connections with payment gateways, WhatsApp APIs, accounting tools, CRMs, and logistics providers.'],
            ['title' => 'Ongoing Technical Support', 'desc' => 'Dedicated post-launch monitoring, security updates, performance tuning, and iterative feature expansion.'],
        ];

        $approachStages = [
            ['num' => '01', 'title' => 'Understand', 'desc' => 'Clarify business requirements, operational bottlenecks, and project goals.'],
            ['num' => '02', 'title' => 'Strategize', 'desc' => 'Define technical architecture, integrations, and milestone planning.'],
            ['num' => '03', 'title' => 'Design', 'desc' => 'Craft user experience journeys, interface systems, and data models.'],
            ['num' => '04', 'title' => 'Engineer', 'desc' => 'Build frontend, backend, APIs, and AI automation pipelines cleanly.'],
            ['num' => '05', 'title' => 'Deliver', 'desc' => 'Execute thorough QA testing, security checks, and cloud deployment.'],
            ['num' => '06', 'title' => 'Evolve', 'desc' => 'Provide ongoing maintenance, monitoring, and continuous improvement.'],
        ];

        $companyFaqs = [
            ['q' => 'What does Tech Googly specialize in?', 'a' => 'Tech Googly specializes in custom software engineering, website and mobile app development, ERP & CRM platforms, cloud architecture, UI/UX design, digital growth, and practical AI & workflow automation solutions.'],
            ['q' => 'What types of businesses can work with Tech Googly?', 'a' => 'We work with growing businesses, startups, SMEs, and established enterprises across 12+ industries including healthcare, education, e-commerce, real estate, finance, manufacturing, logistics, and hospitality.'],
            ['q' => 'Does Tech Googly build custom software from scratch?', 'a' => 'Yes. When off-the-shelf tools fall short, we design and engineer custom web applications, internal portals, ERPs, CRMs, and APIs tailored to your exact workflows—with full source code ownership.'],
            ['q' => 'Can Tech Googly develop both web and mobile applications together?', 'a' => 'Yes. We frequently build unified Laravel or Node.js API backends that power responsive web portals alongside Android and iOS mobile apps built with Flutter or React Native.'],
            ['q' => 'Does Tech Googly provide AI and automation solutions?', 'a' => 'Yes. We engineer custom AI integrations, Retrieval-Augmented Generation (RAG) knowledge systems, website and WhatsApp AI chatbots, autonomous AI agents, and cross-platform business process automation.'],
            ['q' => 'How does the project development process work?', 'a' => 'Every engagement follows our 6-stage lifecycle: Understand, Strategize, Design, Engineer, Deliver, and Evolve—with clear milestones and direct communication with our engineering team.'],
            ['q' => 'How can a business start a project with Tech Googly?', 'a' => 'You can share your requirements through our Contact Us or Request Custom Quote page. Our engineering leads review every enquiry directly and schedule a discovery discussion.'],
        ];

        $metaTitle = $seo['title'] ?? 'Tech Googly — Software Engineering, AI & Digital Solutions Company';
        $metaDesc = $seo['description'] ?? 'Tech Googly is a technology and software development company helping businesses transform ideas into scalable digital products, custom software, and intelligent technology solutions.';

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
                        'streetAddress' => '2 No. Park Street Road, Near Surendra Cinema Hall',
                        'addressLocality' => 'Ranaghat',
                        'addressRegion' => 'West Bengal',
                        'postalCode' => '741201',
                        'addressCountry' => 'IN',
                    ],
                ],
                [
                    '@type' => 'AboutPage',
                    '@id' => $pageUrl . '#webpage',
                    'url' => $pageUrl,
                    'name' => $metaTitle,
                    'description' => $metaDesc,
                    'inLanguage' => 'en',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Company', 'item' => $pageUrl],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => $pageUrl . '#faq',
                    'mainEntity' => collect($companyFaqs)->map(fn ($f) => [
                        '@type' => 'Question',
                        'name' => $f['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                    ])->toArray(),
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

    {{-- SECTION 01 — PREMIUM CORPORATE HERO --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/6 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                        <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                        <span class="text-slate-300">/</span>
                        <span class="text-[#0B1F3A] font-bold">Company</span>
                    </nav>

                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">
                            TECH GOOGLY &bull; INNOVATION FOR YOU
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[44px] font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                        Engineering Digital Experiences. <span class="text-[#F4511E]">Building Intelligent Business Solutions.</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-xl">
                        Tech Googly is a technology and software development company helping businesses transform ideas into scalable digital products, custom software and intelligent technology solutions.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="{{ route('pricing.quote') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>Let’s Discuss Your Project</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('work.portfolio') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>Explore Our Work</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                        <img src="{{ $heroImgUrl }}"
                             alt="Software engineering and technology team collaborating in a modern office"
                             width="1400"
                             height="933"
                             fetchpriority="high"
                             class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 02 — WHO WE ARE --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-lg">
                    <img src="{{ $whoImgUrl }}"
                         alt="Technology specialists and business analysts discussing digital solutions"
                         width="1400"
                         height="933"
                         loading="lazy"
                         class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">WHO WE ARE</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                    A Practical Technology Partner <span class="text-[#F4511E]">Built Around Real Operations</span>
                </h2>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                    Headquartered in Ranaghat, Nadia, West Bengal, Tech Googly designs and engineers custom web platforms, mobile applications, enterprise CRM/ERP systems, and AI-powered automation for ambitious organizations.
                </p>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                    Instead of forcing businesses into rigid templates, we study how your teams actually work—then build maintainable, scalable software that removes manual bottlenecks and supports long-term growth.
                </p>

                <div class="flex flex-wrap gap-2.5 pt-2">
                    <a href="{{ route('company.about') }}" class="px-4 py-2 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E] transition">About Us &rarr;</a>
                    <a href="{{ route('company.team') }}" class="px-4 py-2 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E] transition">Our Team &rarr;</a>
                    <a href="{{ route('company.clients') }}" class="px-4 py-2 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E] transition">Our Clients &rarr;</a>
                    <a href="{{ route('company.partners') }}" class="px-4 py-2 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E] transition">Partners &rarr;</a>
                    <a href="{{ route('company.careers') }}" class="px-4 py-2 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E] transition">Careers &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 03 — WHAT WE DO --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">WHAT WE DO</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                        End-to-End <span class="text-[#F4511E]">Engineering &amp; Digital Capabilities</span>
                    </h2>
                </div>
                <a href="{{ route('services.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All Services &rarr;</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($capabilities as $cIdx => $cap)
                    <a href="{{ $cap['url'] }}" class="group rounded-3xl bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 p-6 shadow-xs hover:shadow-xl transition-all flex flex-col justify-between space-y-4">
                        <div class="space-y-2.5">
                            <span class="text-[10px] font-mono font-extrabold text-[#F4511E]">0{{ $cIdx + 1 }}</span>
                            <h3 class="text-lg font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $cap['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">{{ $cap['desc'] }}</p>
                        </div>
                        <span class="text-xs font-bold text-[#F4511E]">Explore Capability &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 04 — OUR EXPERTISE & TECHNOLOGY --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-3xl mx-auto space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">TECHNOLOGY STACK</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Modern, Proven <span class="text-[#F4511E]">Engineering Ecosystem</span>
                </h2>
                <p class="text-sm text-[#667085]">
                    Production-tested frameworks, databases, cloud infrastructure, and AI tooling we use to build reliable systems.
                </p>
            </div>

            <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($techStack as $tech)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-4 flex flex-col items-center justify-center gap-2.5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all">
                        <x-tech-logo :name="$tech['key']" class="w-9 h-9" />
                        <span class="text-xs font-bold text-[#0B1F3A] text-center">{{ $tech['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 05 — WHY TECH GOOGLY --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6 space-y-4">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">WHY TECH GOOGLY</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                        Engineering Built for <span class="text-[#F4511E]">Long-Term Reliability</span>
                    </h2>
                    <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                        Businesses partner with Tech Googly when they want direct access to engineers who understand business logic, clean architecture, security, and ongoing support—not disposable templates.
                    </p>
                </div>
                <div class="lg:col-span-6">
                    <div class="rounded-3xl bg-white border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-lg">
                        <img src="{{ $whyImgUrl }}"
                             alt="Modern corporate technology workspace engineered for collaboration"
                             width="1400"
                             height="933"
                             loading="lazy"
                             class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($whyPoints as $wp)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-6 space-y-2 shadow-xs">
                        <span class="w-8 h-8 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-extrabold text-xs">&check;</span>
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $wp['title'] }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed">{{ $wp['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 06 — OUR APPROACH --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6">
                    <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-lg">
                        <img src="{{ $approachImgUrl }}"
                             alt="Technology consultants and business stakeholders reviewing project architecture"
                             width="1400"
                             height="933"
                             loading="lazy"
                             class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                    </div>
                </div>
                <div class="lg:col-span-6 space-y-4">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR APPROACH</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                        A Disciplined <span class="text-[#F4511E]">6-Stage Delivery</span> Lifecycle
                    </h2>
                    <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                        From initial requirement discovery to post-launch evolution, every project follows a transparent, milestone-driven engineering workflow.
                    </p>
                    <a href="{{ route('company.approach') }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#F4511E] hover:underline">
                        <span>Read More About Our Approach</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($approachStages as $st)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 space-y-2 shadow-xs">
                        <span class="text-xs font-mono font-extrabold text-[#F4511E]">{{ $st['num'] }}</span>
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $st['title'] }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed">{{ $st['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 06B — MEET THE PEOPLE BEHIND TECH GOOGLY (4-CARD TEAM CAROUSEL) --}}
    @if(isset($teamMembers) && $teamMembers->isNotEmpty())
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]"
                 x-data="{
                     total: {{ $teamMembers->count() }},
                     perView: window.innerWidth >= 1024 ? 4 : (window.innerWidth >= 640 ? 2 : 1),
                     page: 0,
                     touchStartX: 0,
                     get totalPages() { return Math.max(1, Math.ceil(this.total / this.perView)); },
                     updateView() {
                         this.perView = window.innerWidth >= 1024 ? 4 : (window.innerWidth >= 640 ? 2 : 1);
                         if (this.page >= this.totalPages) this.page = this.totalPages - 1;
                     },
                     prev() { this.page = this.page > 0 ? this.page - 1 : this.totalPages - 1; },
                     next() { this.page = this.page < this.totalPages - 1 ? this.page + 1 : 0; },
                     onTouchStart(e) { this.touchStartX = e.changedTouches[0].screenX; },
                     onTouchEnd(e) {
                         const dx = e.changedTouches[0].screenX - this.touchStartX;
                         if (Math.abs(dx) > 40) { dx < 0 ? this.next() : this.prev(); }
                     }
                 }"
                 @resize.window="updateView()">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="space-y-2 max-w-2xl">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR LEADERSHIP &amp; TEAM</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                            Meet the People <span class="text-[#F4511E]">Behind Tech Googly</span>
                        </h2>
                        <p class="text-sm sm:text-base text-[#667085]">
                            A team of thinkers, designers and technology professionals working together to turn business ideas into meaningful digital solutions.
                        </p>
                    </div>

                    <div class="shrink-0">
                        <a href="{{ route('company.team') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>View All Team</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="overflow-hidden" @touchstart.passive="onTouchStart($event)" @touchend.passive="onTouchEnd($event)">
                    <div class="flex transition-transform duration-500 ease-out"
                         :style="'transform: translateX(-' + (page * 100) + '%)'">
                        @foreach($teamMembers as $member)
                            <div class="w-full sm:w-1/2 lg:w-1/4 flex-none px-2.5">
                                <div class="group h-full rounded-3xl bg-white border border-[#E8ECF3] hover:border-[#F4511E]/35 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden">
                                    <div class="p-3 pb-0">
                                        <div class="aspect-square rounded-2xl overflow-hidden bg-gradient-to-br from-[#F5F6FC] to-[#EEF2FF] border border-[#E8ECF3] flex items-center justify-center">
                                            @if($member->photo_url)
                                                <img src="{{ $member->photo_url }}"
                                                     alt="{{ $member->name }} — {{ $member->designation }}"
                                                     loading="lazy"
                                                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                            @else
                                                <div class="text-center space-y-2.5 p-4">
                                                    <div class="w-20 h-20 mx-auto rounded-full bg-[#0B1F3A] text-white flex items-center justify-center text-2xl font-extrabold shadow-sm">
                                                        {{ collect(explode(' ', $member->name))->map(fn($p) => substr($p, 0, 1))->take(2)->implode('') }}
                                                    </div>
                                                    <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-[#667085]">Portrait Upload Pending</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-4">
                                        <div class="space-y-1.5">
                                            <h3 class="text-lg sm:text-[20px] font-extrabold text-[#0B1F3A] leading-snug tracking-tight">
                                                {{ $member->name }}
                                            </h3>
                                            <div class="text-sm sm:text-[15px] font-bold text-[#F4511E]">
                                                {{ $member->designation }}
                                            </div>

                                            @if($member->linkedin_url || $member->facebook_url || $member->instagram_url || $member->x_url || $member->social_url)
                                                <div class="flex items-center gap-2 pt-2">
                                                    @if($member->linkedin_url)
                                                        <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} on LinkedIn"
                                                           class="w-8 h-8 rounded-full bg-[#F5F6FC] hover:bg-[#0A66C2] text-[#0B1F3A] hover:text-white border border-[#E8ECF3] flex items-center justify-center transition-colors">
                                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z"/></svg>
                                                        </a>
                                                    @endif
                                                    @if($member->facebook_url)
                                                        <a href="{{ $member->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} on Facebook"
                                                           class="w-8 h-8 rounded-full bg-[#F5F6FC] hover:bg-[#1877F2] text-[#0B1F3A] hover:text-white border border-[#E8ECF3] flex items-center justify-center transition-colors">
                                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/></svg>
                                                        </a>
                                                    @endif
                                                    @if($member->instagram_url)
                                                        <a href="{{ $member->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} on Instagram"
                                                           class="w-8 h-8 rounded-full bg-[#F5F6FC] hover:bg-[#E4405F] text-[#0B1F3A] hover:text-white border border-[#E8ECF3] flex items-center justify-center transition-colors">
                                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3Z"/></svg>
                                                        </a>
                                                    @endif
                                                    @if($member->x_url)
                                                        <a href="{{ $member->x_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} on X"
                                                           class="w-8 h-8 rounded-full bg-[#F5F6FC] hover:bg-[#0B1F3A] text-[#0B1F3A] hover:text-white border border-[#E8ECF3] flex items-center justify-center transition-colors">
                                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                                        </a>
                                                    @endif
                                                    @if($member->social_url)
                                                        <a href="{{ $member->social_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} profile"
                                                           class="w-8 h-8 rounded-full bg-[#F5F6FC] hover:bg-[#F4511E] text-[#0B1F3A] hover:text-white border border-[#E8ECF3] flex items-center justify-center transition-colors">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 0 0-5.656 0l-4 4a4 4 0 1 0 5.656 5.656l1.102-1.101m-.758-4.899a4 4 0 0 0 5.656 0l4-4a4 4 0 0 0-5.656-5.656l-1.1 1.1"/></svg>
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif

                                            @if($member->bio)
                                                <p class="text-xs sm:text-[13px] text-[#667085] leading-relaxed pt-2">{{ $member->bio }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-center gap-2" x-show="totalPages > 1">
                    <template x-for="p in totalPages" :key="p">
                        <button type="button"
                                @click="page = p - 1"
                                :aria-label="'Team slide ' + p"
                                :class="page === p - 1 ? 'w-7 bg-[#F4511E]' : 'w-2.5 bg-slate-300 hover:bg-slate-400'"
                                class="h-2.5 rounded-full transition-all duration-300"></button>
                    </template>
                </div>
            </div>
        </section>
    @endif

    {{-- SECTION 07 — INDUSTRIES WE SERVE (5-CARD RESPONSIVE CAROUSEL) --}}
    @if($industries->isNotEmpty())
        <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]"
                 x-data="{
                     total: {{ $industries->count() }},
                     perView: window.innerWidth >= 1024 ? 5 : (window.innerWidth >= 640 ? 3 : 1),
                     page: 0,
                     touchStartX: 0,
                     get totalPages() { return Math.max(1, Math.ceil(this.total / this.perView)); },
                     updateView() {
                         this.perView = window.innerWidth >= 1024 ? 5 : (window.innerWidth >= 640 ? 3 : 1);
                         if (this.page >= this.totalPages) this.page = this.totalPages - 1;
                     },
                     prev() { this.page = this.page > 0 ? this.page - 1 : this.totalPages - 1; },
                     next() { this.page = this.page < this.totalPages - 1 ? this.page + 1 : 0; },
                     onTouchStart(e) { this.touchStartX = e.changedTouches[0].screenX; },
                     onTouchEnd(e) {
                         const dx = e.changedTouches[0].screenX - this.touchStartX;
                         if (Math.abs(dx) > 40) { dx < 0 ? this.next() : this.prev(); }
                     }
                 }"
                 @resize.window="updateView()">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">INDUSTRIES WE SERVE</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                            Sector Expertise Across <span class="text-[#F4511E]">12 Industries</span>
                        </h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('industries.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline mr-2">Explore All &rarr;</a>
                        <button type="button" @click="prev()" aria-label="Previous industries"
                                class="w-10 h-10 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] flex items-center justify-center font-bold shadow-xs transition">
                            &larr;
                        </button>
                        <button type="button" @click="next()" aria-label="Next industries"
                                class="w-10 h-10 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] flex items-center justify-center font-bold shadow-xs transition">
                            &rarr;
                        </button>
                    </div>
                </div>

                <div class="overflow-hidden" @touchstart.passive="onTouchStart($event)" @touchend.passive="onTouchEnd($event)">
                    <div class="flex transition-transform duration-500 ease-out"
                         :style="'transform: translateX(-' + (page * 100) + '%)'">
                        @foreach($industries as $ind)
                            @php
                                $indImg = $ind->featured_image ?: "uploads/cms/industries/{$ind->slug}.webp";
                                $indImgUrl = \Illuminate\Support\Str::startsWith($indImg, ['http://', 'https://', '/'])
                                    ? $indImg
                                    : asset('storage/' . ltrim($indImg, '/'));
                            @endphp
                            <div class="w-full sm:w-1/3 lg:w-1/5 flex-none px-2">
                                <a href="{{ route('industries.show', $ind->slug) }}"
                                   class="group h-full rounded-2xl bg-[#F5F6FC] hover:bg-white border border-[#E8ECF3] hover:border-[#F4511E]/50 overflow-hidden shadow-xs hover:shadow-lg transition-all flex flex-col justify-between">
                                    <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                                        <img src="{{ $indImgUrl }}" alt="{{ $ind->title }}" loading="lazy" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                                    </div>
                                    <div class="p-4 flex items-center justify-between gap-2">
                                        <span class="text-xs font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors line-clamp-2">{{ $ind->title }}</span>
                                        <span class="text-xs font-bold text-[#F4511E] shrink-0">&rarr;</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-center gap-2" x-show="totalPages > 1">
                    <template x-for="p in totalPages" :key="p">
                        <button type="button"
                                @click="page = p - 1"
                                :aria-label="'Industries slide ' + p"
                                :class="page === p - 1 ? 'w-7 bg-[#F4511E]' : 'w-2.5 bg-slate-300 hover:bg-slate-400'"
                                class="h-2.5 rounded-full transition-all duration-300"></button>
                    </template>
                </div>
            </div>
        </section>
    @endif

    {{-- SECTION 08 — FEATURED WORK / PROJECTS --}}
    @if($projects->isNotEmpty())
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FEATURED WORK</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Selected <span class="text-[#F4511E]">Projects</span></h2>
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

    {{-- SECTION 10 — FAQ --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]" x-data="{ openCompFaq: 0 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Company <span class="text-[#F4511E]">Questions</span></h2>
            </div>

            <div class="space-y-3">
                @foreach($companyFaqs as $idx => $faq)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] overflow-hidden">
                        <button type="button"
                                @click="openCompFaq = (openCompFaq === {{ $idx }} ? -1 : {{ $idx }})"
                                :aria-expanded="openCompFaq === {{ $idx }} ? 'true' : 'false'"
                                class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-extrabold text-sm sm:text-base text-[#0B1F3A]">
                            <span>{{ $faq['q'] }}</span>
                            <span class="text-[#F4511E] text-lg shrink-0" x-text="openCompFaq === {{ $idx }} ? '−' : '+'">+</span>
                        </button>
                        <div x-show="openCompFaq === {{ $idx }}" x-collapse class="px-6 pb-5 text-xs sm:text-sm text-[#667085] leading-relaxed">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 11 — FINAL CTA --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl bg-gradient-to-br from-[#0B1F3A] via-[#13294B] to-[#1E1B4B] text-white p-8 sm:p-14 text-center space-y-6 shadow-2xl overflow-hidden">
                <div class="pointer-events-none absolute -top-20 -right-20 w-72 h-72 rounded-full bg-[#F4511E]/20 blur-3xl" aria-hidden="true"></div>
                <div class="relative z-10 space-y-4 max-w-2xl mx-auto">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-[0.16em] text-[#FF8A65]">WORK WITH TECH GOOGLY</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold leading-tight">
                        Have an Idea? Let’s Build Something <span class="text-[#F4511E]">Meaningful Together.</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300">
                        Whether you're planning a new digital product, modernizing business operations or exploring AI-powered solutions, Tech Googly can help you move forward.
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
