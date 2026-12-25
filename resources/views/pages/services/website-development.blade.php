<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/services/website-development';
        $heroImgPath = $service->featured_image ?: 'uploads/cms/services/website-development/website-development-hero.webp';
        $heroImgUrl = \Illuminate\Support\Str::startsWith($heroImgPath, ['http://', 'https://', '/'])
            ? (\Illuminate\Support\Str::startsWith($heroImgPath, '/') ? $baseUrl . $heroImgPath : $heroImgPath)
            : asset('storage/' . ltrim($heroImgPath, '/'));

        $faqItems = [
            ['q' => 'What is the difference between a static and dynamic website?', 'a' => 'A static website serves fixed informational pages with lightweight HTML/CSS/JS and minimal server overhead—ideal for company profiles and microsites. A dynamic website connects to a database and Admin CMS so your team can update content, manage enquiries, and run interactive user workflows without editing code.'],
            ['q' => 'Which type of website is suitable for my business?', 'a' => 'Small businesses needing a fast digital brochure often start with a static or CMS corporate website, retail brands benefit from an e-commerce platform, and organizations with custom workflows or portals need a dynamic Laravel web application.'],
            ['q' => 'How much does website development cost?', 'a' => 'Website development cost depends on page count, custom UI/UX design complexity, CMS requirements, e-commerce or payment workflows, and third-party API integrations. Request a custom quote so we can share a transparent scope-based estimate.'],
            ['q' => 'How long does it take to build a website?', 'a' => 'Timelines vary based on project scope, content readiness, design iterations, and custom backend logic. After discovery and planning, we establish clear milestone dates before engineering starts.'],
            ['q' => 'Can you develop an e-commerce website?', 'a' => 'Yes. We develop B2C, B2B, wholesale, and multi-vendor e-commerce websites with product catalogues, shopping carts, payment gateway checkout, shipping integration, and admin order dashboards.'],
            ['q' => 'Can I manage website content from an admin panel?', 'a' => 'Yes. With our CMS website development using Laravel or WordPress, authorized staff can edit pages, publish blog articles, upload media, and manage SEO metadata without touching source code.'],
            ['q' => 'Do you develop custom Laravel websites?', 'a' => 'Yes. Custom Laravel website development is a core specialty at Tech Googly, ideal for corporate platforms, client portals, dynamic websites, and custom business applications.'],
            ['q' => 'Will my website be mobile-friendly?', 'a' => 'Yes. Every website is built with responsive, mobile-first layouts tested across smartphones, tablets, laptops, and large desktop displays.'],
            ['q' => 'Will the website be SEO-friendly?', 'a' => 'Yes. We implement clean semantic HTML, proper H1/H2/H3 structure, canonical URLs, Open Graph & Twitter metadata, XML sitemap compatibility, descriptive image alt text, and structured schema markup.'],
            ['q' => 'Can you redesign or migrate my existing website?', 'a' => 'Yes. We handle legacy UI/UX redesigns, WordPress-to-Laravel migrations, database & content migration, and URL redirect planning to preserve existing search visibility.'],
            ['q' => 'Do you provide domain, hosting and SSL setup?', 'a' => 'Yes. Where included in the project scope, we configure cloud hosting, DNS records, SSL certificates, and automated backup schedules for reliable production launch.'],
            ['q' => 'Do you provide website maintenance and support?', 'a' => 'Yes. We offer ongoing technical support, security updates, performance checks, and feature enhancements after your website goes live.'],
        ];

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
                    'name' => $seo['title'] ?? 'Website Development Company | Professional Web Solutions – Tech Googly',
                    'description' => $seo['description'] ?? '',
                    'inLanguage' => 'en',
                ],
                [
                    '@type' => 'Service',
                    '@id' => $pageUrl . '#service',
                    'name' => 'Website Development Services',
                    'serviceType' => 'Website Development',
                    'description' => $seo['description'] ?? '',
                    'provider' => ['@id' => $baseUrl . '/#organization'],
                    'areaServed' => ['Ranaghat', 'Nadia', 'West Bengal', 'India'],
                    'url' => $pageUrl,
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => $baseUrl . '/services'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Website Development', 'item' => $pageUrl],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => $pageUrl . '#faq',
                    'mainEntity' => collect($faqItems)->map(fn ($f) => [
                        '@type' => 'Question',
                        'name' => $f['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                    ])->toArray(),
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Website Development Company | Professional Web Solutions – Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? 'Tech Googly provides professional website development services, including corporate websites, static and dynamic websites, e-commerce platforms and custom web applications.' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- 1. HERO SECTION — PREMIUM TWO-COLUMN VISUAL EXPERIENCE --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/6 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                        <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                        <span class="text-slate-300">/</span>
                        <a href="{{ route('services.index') }}" class="hover:text-[#F4511E] transition-colors">Services</a>
                        <span class="text-slate-300">/</span>
                        <span class="text-[#0B1F3A] font-bold">Website Development</span>
                    </nav>

                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">
                            WEBSITE DEVELOPMENT SERVICES
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[48px] font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                        Professional <span class="text-[#F4511E]">Website Development</span> for Businesses Ready to Grow.
                    </h1>

                    <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-xl">
                        Build a stronger digital presence with professionally designed, responsive and scalable websites. Tech Googly develops business websites, e-commerce platforms and custom web applications that combine thoughtful design, modern technology and business-focused functionality.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="{{ route('pricing.quote') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>Discuss Your Website Project</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('pricing.service', 'website-development') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>View Pricing</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('work.portfolio') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>Explore Our Work</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div class="pt-1 text-xs font-bold tracking-wider uppercase text-[#0B1F3A]/80">
                        Corporate Websites &bull; E-Commerce &bull; Custom Web Applications
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                        <img src="{{ $heroImgUrl }}"
                             alt="{{ $service->image_alt ?: 'Web developer building a modern responsive website on a laptop' }}"
                             width="1400"
                             height="933"
                             fetchpriority="high"
                             class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. INTRODUCTION SECTION --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">OUR WEB DEVELOPMENT EXPERTISE</span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                    More Than a Website. A <span class="text-[#F4511E]">Digital Foundation</span> for Your Business.
                </h2>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                    A professionally engineered website helps your business establish credibility online, present products and services clearly, capture customer enquiries, and connect seamlessly with your internal operations.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    @foreach([
                        'Business website planning',
                        'UI/UX design & prototyping',
                        'Responsive frontend development',
                        'Structured backend development',
                        'Scalable database architecture',
                        'Admin CMS integration',
                        'Third-party API integration',
                        'Website security & performance',
                        'Search-friendly HTML & schema',
                    ] as $exp)
                        <div class="flex items-center gap-2.5 p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A]">
                            <span class="text-[#F4511E] shrink-0">&check;</span>
                            <span>{{ $exp }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-3 shadow-lg">
                    <img src="{{ asset('storage/uploads/cms/services/website-development/website-development-collaboration.webp') }}"
                         alt="Web engineering team collaborating on digital platform architecture"
                         width="1400"
                         height="933"
                         loading="lazy"
                         class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- 3. WEBSITE DEVELOPMENT TYPES — 8 ALTERNATING EDITORIAL SECTIONS --}}
    @php
        $websiteTypes = [
            [
                'eyebrow' => '01 • STATIC WEBSITE DEVELOPMENT',
                'title' => 'Static Website Development for Fast and Simple Digital Presence.',
                'highlight' => 'Fast and Simple Digital Presence.',
                'desc' => 'Static websites are ideal for businesses that need clean, reliable informational pages with relatively fixed content and straightforward functionality—loading quickly with minimal server complexity.',
                'col1_title' => 'Ideal Use Cases',
                'col1' => ['Small Business Websites', 'Personal & Consultant Websites', 'Portfolio Websites', 'Company Profile Websites', 'Informational Websites', 'Campaign Microsites'],
                'col2_title' => 'Key Features',
                'col2' => ['Lightweight page structure & fast loading', 'Responsive desktop & mobile layouts', 'Professional UI design & enquiry links', 'SEO-friendly HTML5 & SSL setup'],
                'tech' => 'HTML5, CSS3, JavaScript & Tailwind CSS',
                'img' => asset('storage/uploads/cms/services/website-development/webdev-static.webp'),
                'alt' => 'Clean static website interface displayed on a modern desktop screen',
                'cta' => 'Discuss a Static Website Project',
                'url' => route('pricing.quote'),
            ],
            [
                'eyebrow' => '02 • DYNAMIC WEBSITE DEVELOPMENT',
                'title' => 'Dynamic Website Development with Powerful Content Management.',
                'highlight' => 'Powerful Content Management.',
                'desc' => 'Dynamic websites combine structured databases, backend business logic, and an intuitive admin dashboard so your team can publish updates, manage enquiries, and power interactive user workflows.',
                'col1_title' => 'Core Capabilities',
                'col1' => ['Dynamic database-driven content', 'Custom admin dashboard & CMS', 'User & role management', 'Enquiry management & custom workflows', 'Third-party API integrations'],
                'col2_title' => 'Suitable For',
                'col2' => ['Growing businesses & service companies', 'Educational institutions', 'Corporate organizations', 'Content-driven & listing platforms'],
                'tech' => 'Laravel, PHP, MySQL, JavaScript & Modern Frontend',
                'img' => asset('storage/uploads/cms/services/website-development/webdev-dynamic.webp'),
                'alt' => 'Developer coding dynamic web application modules on dual screens',
                'cta' => 'Build a Dynamic Website',
                'url' => route('pricing.quote'),
            ],
            [
                'eyebrow' => '03 • CORPORATE WEBSITE DEVELOPMENT',
                'title' => 'Corporate Website Development That Builds Business Credibility.',
                'highlight' => 'Builds Business Credibility.',
                'desc' => 'Your corporate website represents your organization’s identity, services, leadership, and delivery track record. We design structured multi-page corporate sites built for enterprise trust and lead generation.',
                'col1_title' => 'Included Architecture',
                'col1' => ['Professional company profile & about pages', 'Structured service & solution pages', 'Project & portfolio showcase', 'Validated enquiry forms & CMS', 'SEO-friendly structure & analytics'],
                'col2_title' => 'Suitable For',
                'col2' => ['Private Limited & Manufacturing Companies', 'IT & Consulting Firms', 'Professional Service Providers', 'Enterprises & Growing Brands'],
                'tech' => 'Laravel, Tailwind CSS, MySQL & Schema Markup',
                'img' => asset('storage/uploads/cms/services/website-development/webdev-corporate.webp'),
                'alt' => 'Modern corporate office environment representing enterprise web solutions',
                'cta' => 'Build Your Corporate Website',
                'url' => route('pricing.quote'),
            ],
            [
                'eyebrow' => '04 • E-COMMERCE WEBSITE DEVELOPMENT',
                'title' => 'Powerful E-Commerce Websites to Take Your Business Online.',
                'highlight' => 'Take Your Business Online.',
                'desc' => 'We engineer secure, mobile-ready online stores and commerce platforms with streamlined product discovery, smooth checkout, and centralized order & inventory management.',
                'col1_title' => 'Storefront & Admin Features',
                'col1' => ['Product catalogue, categories & coupons', 'Shopping cart, checkout & customer accounts', 'Payment gateway & shipping integration', 'Inventory, order management & sales reports'],
                'col2_title' => 'Supported Business Models',
                'col2' => ['B2C & Retail Online Stores', 'B2B E-Commerce Portals', 'Wholesale Ordering Platforms', 'Multi-Vendor Marketplaces'],
                'tech' => 'Laravel, WooCommerce, PHP, MySQL & Payment/Shipping APIs',
                'img' => asset('storage/uploads/cms/services/website-development/webdev-ecommerce.webp'),
                'alt' => 'Online store checkout and e-commerce platform on laptop and card terminal',
                'cta' => 'Start Your E-Commerce Project',
                'url' => route('pricing.quote'),
            ],
            [
                'eyebrow' => '05 • CUSTOM WEB APPLICATION DEVELOPMENT',
                'title' => 'Custom Web Application Development Built Around Your Business.',
                'highlight' => 'Built Around Your Business.',
                'desc' => 'When off-the-shelf software falls short, we build tailored browser-based web applications engineered around your exact operational workflows, permissions, and reporting needs.',
                'col1_title' => 'Application Capabilities',
                'col1' => ['Customer & employee self-service portals', 'Multi-role admin dashboards & RBAC', 'Database-driven workflow automation', 'Custom reporting & export systems'],
                'col2_title' => 'Integration & Scale',
                'col2' => ['Custom REST APIs & webhooks', 'ERP, CRM & billing synchronization', 'Queue-backed background processing', 'Tailored for unique business operations'],
                'tech' => 'Laravel, React / Vue, MySQL / PostgreSQL & Redis',
                'img' => asset('storage/uploads/cms/services/website-development/webdev-webapp.webp'),
                'alt' => 'Software engineer developing a custom web application on laptop',
                'cta' => 'Discuss a Custom Web Application',
                'url' => route('services.show', 'custom-software-engineering'),
            ],
            [
                'eyebrow' => '06 • LANDING PAGE DEVELOPMENT',
                'title' => 'High-Impact Landing Pages Designed for Campaigns and Conversions.',
                'highlight' => 'Campaigns and Conversions.',
                'desc' => 'Focused, fast-loading landing pages crafted for product launches, service promotions, and paid advertising campaigns—built with clear visual hierarchy and frictionless lead capture.',
                'col1_title' => 'Conversion Elements',
                'col1' => ['Campaign-focused visual hierarchy', 'Strategic CTA placement & messaging', 'Validated lead capture & enquiry forms', 'Responsive desktop & mobile layouts'],
                'col2_title' => 'Technical Readiness',
                'col2' => ['Analytics & conversion event tracking', 'SEO-ready semantic structure', 'Fast-loading asset optimization', 'CRM / email lead routing'],
                'tech' => 'Laravel, Tailwind CSS, Alpine.js & Analytics',
                'img' => asset('storage/uploads/cms/services/website-development/webdev-landing.webp'),
                'alt' => 'Marketing designer reviewing high-converting landing page layout',
                'cta' => 'Create Your Landing Page',
                'url' => route('pricing.quote'),
            ],
            [
                'eyebrow' => '07 • CMS WEBSITE DEVELOPMENT',
                'title' => 'CMS Website Development for Easier Content Management.',
                'highlight' => 'Easier Content Management.',
                'desc' => 'Empower your marketing and operations teams to publish pages, update services, manage media, and configure SEO settings from a structured admin panel without editing code.',
                'col1_title' => 'CMS Platforms & Tools',
                'col1' => ['Custom Laravel-based CMS panels', 'WordPress theme & plugin engineering', 'Dynamic homepage & landing sections', 'Centralized Media Library management'],
                'col2_title' => 'Editorial Controls',
                'col2' => ['Page, service & blog post editors', 'User roles & publishing permissions', 'Built-in SEO title, meta & OG fields', 'Clean revision-friendly structure'],
                'tech' => 'Laravel CMS, WordPress, MySQL & Alpine.js',
                'img' => asset('storage/uploads/cms/services/website-development/webdev-cms.webp'),
                'alt' => 'Content management workspace with laptop and editorial planning',
                'cta' => 'Build Your CMS Website',
                'url' => route('pricing.quote'),
            ],
            [
                'eyebrow' => '08 • WEBSITE REDESIGN & MIGRATION',
                'title' => 'Modernize Your Existing Website with Redesign and Migration.',
                'highlight' => 'Redesign and Migration.',
                'desc' => 'Transform outdated or slow legacy websites into modern, mobile-friendly platforms while carefully migrating content, databases, and URL redirects to protect existing search visibility.',
                'col1_title' => 'Modernization Scope',
                'col1' => ['Complete UI/UX visual redesign', 'Legacy website code modernization', 'WordPress to Laravel migration', 'Responsive mobile & tablet upgrades'],
                'col2_title' => 'Safe Transition',
                'col2' => ['Structured database & content migration', '301 URL & redirect planning', 'On-page SEO & schema preservation', 'Core Web Vitals speed improvements'],
                'tech' => 'Laravel, Tailwind CSS, Redirect Mapping & Technical SEO',
                'img' => asset('storage/uploads/cms/services/website-development/webdev-redesign.webp'),
                'alt' => 'UI/UX designer modernizing a corporate website interface',
                'cta' => 'Discuss Your Website Upgrade',
                'url' => route('pricing.quote'),
            ],
        ];
    @endphp

    @foreach($websiteTypes as $idx => $wt)
        @php
            $isEven = ($idx % 2 === 1);
            $sectionBg = $isEven ? 'bg-white' : 'bg-[#F5F6FC]';
        @endphp
        <section class="py-16 sm:py-20 {{ $sectionBg }} border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                    {{-- Image Column (Always first on mobile; alternates left/right on desktop) --}}
                    <div class="lg:col-span-6 {{ $isEven ? 'lg:order-2' : 'lg:order-1' }}">
                        <div class="rounded-3xl bg-white border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-xl">
                            <img src="{{ $wt['img'] }}"
                                 alt="{{ $wt['alt'] }}"
                                 width="1400"
                                 height="933"
                                 loading="lazy"
                                 class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                        </div>
                    </div>

                    {{-- Content Column --}}
                    <div class="lg:col-span-6 {{ $isEven ? 'lg:order-1' : 'lg:order-2' }} space-y-5">
                        <div class="inline-flex items-center gap-2.5">
                            <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                            <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">{{ $wt['eyebrow'] }}</span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold text-[#0B1F3A] leading-tight">
                            {!! str_replace($wt['highlight'], '<span class="text-[#F4511E]">' . e($wt['highlight']) . '</span>', e($wt['title'])) !!}
                        </h2>

                        <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                            {{ $wt['desc'] }}
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                            <div class="rounded-2xl bg-white border border-[#E8ECF3] p-4 space-y-2 shadow-xs">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">{{ $wt['col1_title'] }}</h3>
                                <ul class="space-y-1.5 text-xs font-semibold text-[#0B1F3A]">
                                    @foreach($wt['col1'] as $c1)
                                        <li class="flex items-start gap-2"><span class="text-[#F4511E]">&bull;</span><span>{{ $c1 }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="rounded-2xl bg-white border border-[#E8ECF3] p-4 space-y-2 shadow-xs">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A]">{{ $wt['col2_title'] }}</h3>
                                <ul class="space-y-1.5 text-xs font-semibold text-[#0B1F3A]">
                                    @foreach($wt['col2'] as $c2)
                                        <li class="flex items-start gap-2"><span class="text-emerald-600">&check;</span><span>{{ $c2 }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                            <div class="text-xs font-bold text-[#667085]">
                                <span class="text-[#0B1F3A]">Tech:</span> {{ $wt['tech'] }}
                            </div>
                            <a href="{{ $wt['url'] }}"
                               class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#F4511E]/20 transition-all">
                                <span>{{ $wt['cta'] }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    {{-- 4. WEB DEVELOPMENT TECHNOLOGIES (16 OFFICIAL SVG LOGOS) --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="space-y-2.5 max-w-3xl">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">OUR TECHNOLOGY STACK</span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Built with <span class="text-[#F4511E]">Modern, Reliable and Scalable</span> Technologies.
                </h2>
            </div>

            @php
                $webTechStack = [
                    ['key' => 'laravel', 'label' => 'Laravel'],
                    ['key' => 'php', 'label' => 'PHP'],
                    ['key' => 'react', 'label' => 'React'],
                    ['key' => 'nextjs', 'label' => 'Next.js'],
                    ['key' => 'vuejs', 'label' => 'Vue.js'],
                    ['key' => 'javascript', 'label' => 'JavaScript'],
                    ['key' => 'html5', 'label' => 'HTML5'],
                    ['key' => 'css3', 'label' => 'CSS3'],
                    ['key' => 'tailwindcss', 'label' => 'Tailwind CSS'],
                    ['key' => 'mysql', 'label' => 'MySQL'],
                    ['key' => 'nodejs', 'label' => 'Node.js'],
                    ['key' => 'wordpress', 'label' => 'WordPress'],
                    ['key' => 'aws', 'label' => 'AWS'],
                    ['key' => 'docker', 'label' => 'Docker'],
                    ['key' => 'git', 'label' => 'Git'],
                    ['key' => 'redis', 'label' => 'Redis'],
                ];
            @endphp

            <div class="grid grid-cols-4 lg:grid-cols-8 gap-2.5 sm:gap-4">
                @foreach($webTechStack as $tech)
                    <div title="{{ $tech['label'] }}"
                         class="group rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] hover:bg-white hover:border-[#F4511E]/40 hover:shadow-md lg:hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center gap-2 p-3 sm:p-4">
                        <div class="w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center">
                            <x-tech-logo :name="$tech['key']" />
                        </div>
                        <span class="text-[10px] sm:text-[11px] font-bold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors text-center leading-tight">{{ $tech['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. WEBSITE FEATURES & CAPABILITIES (14 ITEMS) --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl space-y-2.5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FEATURES &amp; CAPABILITIES</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Everything Your Website <span class="text-[#F4511E]">Needs to Perform.</span>
                </h2>
                <p class="text-xs sm:text-sm text-[#667085]">
                    The exact feature set included in your build depends on project scope, business goals, and integration requirements.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                @foreach([
                    ['title' => 'Responsive Design', 'desc' => 'Adaptive grid layouts built for desktop, tablet, and smartphone screens.'],
                    ['title' => 'Mobile-First Development', 'desc' => 'Touch-friendly navigation and readable typography on mobile devices.'],
                    ['title' => 'SEO-Friendly Architecture', 'desc' => 'Semantic headings, canonical tags, XML sitemap & JSON-LD schema.'],
                    ['title' => 'CMS & Admin Dashboard', 'desc' => 'Manage pages, services, media, and posts without writing code.'],
                    ['title' => 'Database Integration', 'desc' => 'Structured relational schemas for dynamic content and business records.'],
                    ['title' => 'Secure Authentication', 'desc' => 'Hardened login flows, CSRF protection, and role-based permissions.'],
                    ['title' => 'Payment Gateway Integration', 'desc' => 'Online checkout support for stores, bookings, and portals.'],
                    ['title' => 'API Integration', 'desc' => 'Connect third-party ERPs, shipping providers, and external SaaS tools.'],
                    ['title' => 'Contact & Enquiry Forms', 'desc' => 'Validated lead capture forms connected directly to your inbox or CRM.'],
                    ['title' => 'Analytics Integration', 'desc' => 'Track visitor journeys, page engagement, and enquiry conversions.'],
                    ['title' => 'WhatsApp Integration', 'desc' => 'Direct click-to-chat and instant enquiry handoff where needed.'],
                    ['title' => 'CRM Integration', 'desc' => 'Route website leads automatically into structured sales pipelines.'],
                    ['title' => 'Performance Optimization', 'desc' => 'Asset bundling, lazy-loaded media, and server caching layers.'],
                    ['title' => 'Scalable Architecture', 'desc' => 'Modular Laravel & frontend structure ready for future growth.'],
                ] as $cap)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-5 space-y-1.5 shadow-xs">
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $cap['title'] }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed">{{ $cap['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. OUR WEBSITE DEVELOPMENT PROCESS (6 STEPS) --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2.5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR PROCESS</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    How We Turn Your Idea into a <span class="text-[#F4511E]">Working Website.</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                @foreach([
                    ['num' => '01', 'title' => 'Discovery & Requirement Analysis', 'desc' => 'Align on goals, target users, and required website features.'],
                    ['num' => '02', 'title' => 'Planning & Architecture', 'desc' => 'Structure sitemap, database tables, and CMS workflows.'],
                    ['num' => '03', 'title' => 'UI/UX Design', 'desc' => 'Craft clean layouts, typography, and conversion pathways.'],
                    ['num' => '04', 'title' => 'Development & Integration', 'desc' => 'Engineer frontend, backend, CMS, and third-party APIs.'],
                    ['num' => '05', 'title' => 'Testing & Optimization', 'desc' => 'Verify mobile responsiveness, forms, security, and SEO tags.'],
                    ['num' => '06', 'title' => 'Deployment & Support', 'desc' => 'Launch smoothly with SSL, backups, and ongoing maintenance.'],
                ] as $step)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 space-y-2.5 shadow-xs">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full bg-[#F4511E] text-white text-[11px] font-extrabold">{{ $step['num'] }}</span>
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $step['title'] }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. WEB DEVELOPMENT TRENDS & MODERN CAPABILITIES --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl space-y-2.5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">MODERN CAPABILITIES</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Building Websites for the <span class="text-[#F4511E]">Modern Digital Landscape.</span>
                </h2>
                <p class="text-xs sm:text-sm text-[#667085]">
                    We adopt modern web engineering practices selectively where they add practical reliability, speed, or usability to your project.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach([
                    ['title' => 'Mobile-First Experiences', 'desc' => 'Designing primary layouts for smartphone ergonomics before expanding to desktop grids.'],
                    ['title' => 'Progressive Web Applications', 'desc' => 'Installable web experiences with offline caching and app-like navigation where required.'],
                    ['title' => 'API-Driven Architecture', 'desc' => 'Clean JSON endpoints allowing web portals, mobile apps, and external systems to share data.'],
                    ['title' => 'AI-Powered Website Experiences', 'desc' => 'Grounded AI chatbots and semantic knowledge search integrated safely into customer portals.'],
                    ['title' => 'Headless CMS', 'desc' => 'Decoupled content APIs for organizations publishing across web, mobile, and kiosk channels.'],
                    ['title' => 'Performance-Focused Development', 'desc' => 'Minimal bundle sizes, WebP/optimized imagery, and clean server response times.'],
                    ['title' => 'Accessibility & Usability', 'desc' => 'Semantic landmarks, keyboard focus states, and readable color contrast for all visitors.'],
                ] as $trend)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-6 space-y-2 shadow-xs">
                        <h3 class="text-base font-extrabold text-[#0B1F3A]">{{ $trend['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">{{ $trend['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. INDUSTRIES WE SERVE (ALL 12 APPROVED INDUSTRIES) --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">INDUSTRIES WE SERVE</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                        Website Development for <span class="text-[#F4511E]">Different Industries.</span>
                    </h2>
                </div>
                <a href="{{ route('industries.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Industries &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($industries as $ind)
                    <a href="{{ route('industries.show', $ind->slug) }}"
                       class="group rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] hover:bg-white hover:border-[#F4511E]/40 hover:shadow-md transition-all p-5 flex flex-col justify-between space-y-3">
                        <div class="space-y-1.5">
                            <h3 class="text-base font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $ind->title }}</h3>
                            <p class="text-xs text-[#667085] line-clamp-2">{{ $ind->short_description }}</p>
                        </div>
                        <span class="text-xs font-bold text-[#F4511E]">Explore Sector &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. OUR SELECTED WORK --}}
    @if(isset($websiteProjects) && $websiteProjects->isNotEmpty())
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR SELECTED WORK</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                            Websites and Digital Platforms <span class="text-[#F4511E]">We've Built.</span>
                        </h2>
                    </div>
                    <a href="{{ route('work.portfolio') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-[#F4511E] text-[#F4511E] hover:bg-[#F4511E] hover:text-white text-xs font-bold transition-colors shrink-0">
                        <span>Explore All Projects</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    @foreach($websiteProjects as $proj)
                        <a href="{{ route('work.show', $proj->slug) }}"
                           class="group rounded-3xl bg-white border border-[#E8ECF3] shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all overflow-hidden flex flex-col justify-between">
                            <div>
                                @if(!empty($proj->featured_image))
                                    <div class="aspect-video bg-slate-100 overflow-hidden relative">
                                        <img src="{{ Str::startsWith($proj->featured_image, ['http://', 'https://', '/']) ? $proj->featured_image : asset('storage/' . $proj->featured_image) }}"
                                             alt="{{ $proj->image_alt ?: $proj->title }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 text-[#0B1F3A] text-[11px] font-bold">{{ $proj->category }}</span>
                                    </div>
                                @endif
                                <div class="p-6 space-y-2">
                                    @if(!empty($proj->industry))
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">{{ $proj->industry }}</div>
                                    @endif
                                    <h3 class="text-lg font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $proj->title }}</h3>
                                    <p class="text-xs sm:text-sm text-[#667085] line-clamp-2">{{ $proj->short_description }}</p>
                                </div>
                            </div>
                            <div class="px-6 pb-6">
                                <span class="text-xs font-bold text-[#F4511E]">View Project &rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 10. CLIENT TESTIMONIALS (ONLY IF PUBLISHED IN CMS) --}}
    @if(isset($testimonials) && $testimonials->isNotEmpty())
        <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="text-center max-w-2xl mx-auto space-y-2.5">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">CLIENT FEEDBACK</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                        What Our <span class="text-[#F4511E]">Clients Say.</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($testimonials as $t)
                        <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-7 flex flex-col justify-between space-y-5">
                            <p class="text-sm text-[#0B1F3A] leading-relaxed">“{{ $t->testimonial }}”</p>
                            <div class="pt-4 border-t border-[#E8ECF3]">
                                <div class="text-sm font-extrabold text-[#0B1F3A]">{{ $t->client_name }}</div>
                                <div class="text-xs text-[#667085]">{{ trim(($t->designation ?? '') . ($t->company ? ' • ' . $t->company : ''), ' •') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 11. FREQUENTLY ASKED QUESTIONS + LOCAL SEO --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC]" x-data="{ openWebFaq: 0 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center space-y-2.5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    Website Development <span class="text-[#F4511E]">FAQs</span>
                </h2>
            </div>

            <div class="space-y-3">
                @foreach($faqItems as $fIdx => $fItem)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] shadow-xs overflow-hidden">
                        <button type="button"
                                @click="openWebFaq = (openWebFaq === {{ $fIdx }} ? null : {{ $fIdx }})"
                                :aria-expanded="openWebFaq === {{ $fIdx }} ? 'true' : 'false'"
                                class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 hover:bg-slate-50/60 transition-colors">
                            <span class="font-bold text-[#0B1F3A] text-sm sm:text-base">{{ $fItem['q'] }}</span>
                            <span class="w-7 h-7 rounded-full bg-orange-50 text-[#F4511E] flex items-center justify-center font-bold shrink-0"
                                  x-text="openWebFaq === {{ $fIdx }} ? '−' : '+'"></span>
                        </button>
                        <div x-show="openWebFaq === {{ $fIdx }}" x-collapse class="px-6 pb-5 pt-3 border-t border-slate-100 text-sm text-[#667085] leading-relaxed">
                            {{ $fItem['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Local SEO Coverage Box --}}
            <div class="rounded-3xl bg-white border border-[#E8ECF3] p-6 sm:p-8 space-y-3 shadow-xs">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">REGIONAL &amp; NATIONAL PRESENCE</span>
                <h2 class="text-xl font-extrabold text-[#0B1F3A]">
                    Website Development Company in Ranaghat, Nadia, West Bengal &amp; India
                </h2>
                <p class="text-sm text-[#667085] leading-relaxed">
                    Headquartered in <strong>Ranaghat, Nadia, West Bengal, India</strong>, Tech Googly serves organizations seeking reliable website development services in Nadia, across West Bengal, and nationwide across India—combining direct engineering collaboration with scalable web architecture.
                </p>
                <div class="flex flex-wrap gap-2.5 pt-1">
                    <a href="{{ route('services.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">All Services &rarr;</a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('services.show', 'mobile-app-development') }}" class="text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E]">Mobile App Development &rarr;</a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('services.show', 'laravel-development') }}" class="hidden"></a>
                    <a href="{{ route('work.case-studies') }}" class="text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E]">Case Studies &rarr;</a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('company.contact') }}" class="text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E]">Contact Us &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 12. FINAL CTA --}}
    <section class="py-14 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl bg-gradient-to-r from-[#071A38] via-[#0B1F3A] to-[#071A38] text-white p-8 sm:p-10 lg:p-12 overflow-hidden shadow-xl">
                <div class="pointer-events-none absolute -bottom-10 -right-10 w-64 h-64 rounded-full bg-[#F4511E]/25 blur-2xl" aria-hidden="true"></div>
                <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-6">
                    <div class="space-y-2.5 text-center lg:text-left max-w-2xl">
                        <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                            Let's Build a Website That <span class="text-[#F4511E]">Moves Your Business Forward.</span>
                        </h2>
                        <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                            Whether you need a business website, online store or custom web application, let's discuss the right solution for your goals.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-3.5 shrink-0">
                        <a href="{{ route('pricing.quote') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/30 hover:-translate-y-0.5 transition-all">
                            <span>Discuss Your Project</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('company.contact') }}"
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
