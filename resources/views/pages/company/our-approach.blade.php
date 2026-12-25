<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/company/our-approach';
        $heroImgUrl = asset('storage/uploads/cms/company/inner/approach-hero.webp');
        $collabImgUrl = asset('storage/uploads/cms/company/inner/approach-collab.webp');

        $stages = [
            ['num' => '01', 'title' => 'Discovery & Research', 'desc' => 'We audit your current workflows, operational bottlenecks, user roles, and integration points before writing a single line of code.'],
            ['num' => '02', 'title' => 'Strategy & Planning', 'desc' => 'We define normalized database schemas, API contracts, security boundaries, and realistic milestone schedules.'],
            ['num' => '03', 'title' => 'UI/UX & System Design', 'desc' => 'Our designers craft clean, responsive interfaces and user journeys tested for clarity on desktop, tablet, and mobile.'],
            ['num' => '04', 'title' => 'Development & Engineering', 'desc' => 'Clean, modular Laravel, React, Flutter, or Python engineering with version-controlled sprints and API integrations.'],
            ['num' => '05', 'title' => 'Quality Assurance & Testing', 'desc' => 'Comprehensive functional, responsive, form-validation, security, and performance verification across environments.'],
            ['num' => '06', 'title' => 'Deployment & Launch', 'desc' => 'Controlled cloud deployment with SSL, backups, caching, and zero-disruption production cutover.'],
            ['num' => '07', 'title' => 'Continuous Support & Growth', 'desc' => 'Post-launch monitoring, security updates, performance tuning, and iterative feature expansion as your business grows.'],
        ];

        $techStack = [
            ['key' => 'laravel', 'name' => 'Laravel'],
            ['key' => 'react', 'name' => 'React'],
            ['key' => 'flutter', 'name' => 'Flutter'],
            ['key' => 'python', 'name' => 'Python'],
            ['key' => 'mysql', 'name' => 'MySQL'],
            ['key' => 'docker', 'name' => 'Docker'],
            ['key' => 'aws', 'name' => 'AWS'],
            ['key' => 'git', 'name' => 'Git'],
        ];

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'WebPage', '@id' => $pageUrl . '#webpage', 'url' => $pageUrl, 'name' => $seo['title'] ?? 'Our Engineering Approach — Tech Googly', 'description' => $seo['description'] ?? ''],
                ['@type' => 'BreadcrumbList', '@id' => $pageUrl . '#breadcrumb', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Company', 'item' => $baseUrl . '/company'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Our Approach', 'item' => $pageUrl],
                ]],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Our Engineering Approach — Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- HERO --}}
    <section class="bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                    <a href="{{ route('home') }}" class="hover:text-[#F4511E]">Home</a>
                    <span class="text-slate-300">/</span>
                    <a href="{{ route('company.index') }}" class="hover:text-[#F4511E]">Company</a>
                    <span class="text-slate-300">/</span>
                    <span class="text-[#0B1F3A] font-bold">Our Approach</span>
                </nav>
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">DELIVERY METHODOLOGY</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                    A Structured Approach From <span class="text-[#F4511E]">Idea to Production</span>
                </h1>
                <p class="text-base sm:text-lg text-[#667085] leading-relaxed">
                    Every software, web, mobile, and AI project at Tech Googly follows a disciplined 7-stage engineering process built around business clarity, clean code, and predictable milestones.
                </p>
                <div class="flex flex-wrap gap-3.5 pt-1">
                    <a href="{{ route('pricing.quote') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                        <span>Start Discovery</span><span>&rarr;</span>
                    </a>
                    <a href="{{ route('work.case-studies') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm transition">
                        <span>View Case Studies</span><span>&rarr;</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                    <img src="{{ $heroImgUrl }}" alt="Software architects planning project delivery roadmap" width="1400" height="933" fetchpriority="high" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- 7-STAGE TIMELINE --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">PROJECT LIFECYCLE</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Seven Stages of <span class="text-[#F4511E]">Disciplined Delivery</span></h2>
            </div>

            <div class="space-y-4">
                @foreach($stages as $st)
                    <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center gap-5 shadow-xs">
                        <div class="w-12 h-12 rounded-2xl bg-[#0B1F3A] text-white font-mono font-extrabold text-sm flex items-center justify-center shrink-0">
                            {{ $st['num'] }}
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-lg font-extrabold text-[#0B1F3A]">{{ $st['title'] }}</h3>
                            <p class="text-sm text-[#667085] leading-relaxed">{{ $st['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- COMMUNICATION & COLLABORATION --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-lg">
                    <img src="{{ $collabImgUrl }}" alt="Engineering team reviewing sprint milestones together" width="1400" height="933" loading="lazy" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
            <div class="lg:col-span-6 space-y-5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">COLLABORATION &amp; QUALITY</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                    Direct Engineering <span class="text-[#F4511E]">Transparency</span>
                </h2>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                    You work directly with the engineers and architects building your system. We share staging previews at every milestone, keep code versioned in Git, and document APIs and admin workflows clearly.
                </p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                    @foreach($techStack as $t)
                        <div class="rounded-xl bg-white border border-[#E8ECF3] p-3 flex flex-col items-center gap-1.5">
                            <x-tech-logo :name="$t['key']" class="w-7 h-7" />
                            <span class="text-[11px] font-bold text-[#0B1F3A]">{{ $t['name'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner
        heading="Have a Project in Mind?"
        highlight="Let’s Scope It Together."
        description="Schedule a discovery call with our engineering team to map requirements and milestones."
        buttonText="Discuss Your Project"
        :buttonUrl="route('contact.index')"
    />
</x-app-layout>
