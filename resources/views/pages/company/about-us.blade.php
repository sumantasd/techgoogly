<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/company/about-us';
        $heroImgUrl = \App\Models\SiteSetting::get('about_hero_image')
            ? asset('storage/' . \App\Models\SiteSetting::get('about_hero_image'))
            : asset('storage/uploads/cms/company/inner/about-hero.webp');
        $storyImgUrl = \App\Models\SiteSetting::get('about_story_image')
            ? asset('storage/' . \App\Models\SiteSetting::get('about_story_image'))
            : asset('storage/uploads/cms/company/inner/about-story.webp');
        $commitmentImgUrl = \App\Models\SiteSetting::get('about_commitment_image')
            ? asset('storage/' . \App\Models\SiteSetting::get('about_commitment_image'))
            : asset('storage/uploads/cms/company/inner/about-commitment.webp');

        $capabilities = [
            ['title' => 'Website Development', 'slug' => 'website-development', 'desc' => 'High-speed corporate websites, web portals, and conversion-focused digital platforms.'],
            ['title' => 'Mobile App Development', 'slug' => 'mobile-app-development', 'desc' => 'Cross-platform and native Android & iOS applications built for everyday reliability.'],
            ['title' => 'Custom Software Engineering', 'slug' => 'custom-software-engineering', 'desc' => 'Tailored web and enterprise applications architected around your exact workflows.'],
            ['title' => 'AI Development & Automation', 'slug' => 'ai-development', 'desc' => 'Autonomous AI agents, RAG knowledge systems, chatbots, and workflow automation.'],
            ['title' => 'SaaS Platform Development', 'slug' => 'saas-platform-development', 'desc' => 'Multi-tenant cloud software with subscription billing, analytics, and role controls.'],
            ['title' => 'CRM & ERP Solutions', 'slug' => 'crm-erp-solutions', 'desc' => 'Unified lead management, billing, inventory, HR, and operational control systems.'],
            ['title' => 'UI/UX & Product Design', 'slug' => 'ui-ux-design', 'desc' => 'Human-centered interface design, interactive prototypes, and scalable design systems.'],
            ['title' => 'Digital Marketing & SEO', 'slug' => 'digital-marketing', 'desc' => 'Technical SEO, search visibility, and performance campaigns built for measurable growth.'],
        ];

        $approachSteps = [
            ['num' => '01', 'title' => 'Discover', 'desc' => 'Understand business goals and requirements.'],
            ['num' => '02', 'title' => 'Strategize', 'desc' => 'Define the right solution and roadmap.'],
            ['num' => '03', 'title' => 'Design', 'desc' => 'Create intuitive user experiences.'],
            ['num' => '04', 'title' => 'Engineer', 'desc' => 'Build reliable, scalable technology.'],
            ['num' => '05', 'title' => 'Launch', 'desc' => 'Deploy and validate the solution.'],
            ['num' => '06', 'title' => 'Evolve', 'desc' => 'Maintain, optimize and scale.'],
        ];

        $techStack = [
            ['key' => 'laravel', 'name' => 'Laravel'],
            ['key' => 'react', 'name' => 'React'],
            ['key' => 'nextjs', 'name' => 'Next.js'],
            ['key' => 'flutter', 'name' => 'Flutter'],
            ['key' => 'nodejs', 'name' => 'Node.js'],
            ['key' => 'php', 'name' => 'PHP'],
            ['key' => 'mysql', 'name' => 'MySQL'],
            ['key' => 'aws', 'name' => 'AWS'],
            ['key' => 'docker', 'name' => 'Docker'],
            ['key' => 'python', 'name' => 'Python'],
            ['key' => 'redis', 'name' => 'Redis'],
            ['key' => 'tailwindcss', 'name' => 'Tailwind CSS'],
        ];

        $coreValues = [
            ['title' => 'Innovation', 'desc' => 'Exploring practical modern architectures and AI capabilities that create real operational advantages.'],
            ['title' => 'Integrity', 'desc' => 'Honest technical guidance, realistic timelines, and transparent communication at every stage.'],
            ['title' => 'Quality & Excellence', 'desc' => 'Clean, maintainable codebases, thorough testing, and attention to every user interaction.'],
            ['title' => 'Client Success', 'desc' => 'Measuring our work by how clearly and reliably it helps your business operate and grow.'],
            ['title' => 'Continuous Improvement', 'desc' => 'Refining our engineering standards, security practices, and tools as technology evolves.'],
            ['title' => 'Accountability', 'desc' => 'Taking clear ownership from initial discovery through deployment and post-launch support.'],
        ];

        $whyChoose = [
            ['title' => 'Business-First Technology Thinking', 'desc' => 'We start by understanding your operational bottlenecks and revenue goals before recommending any stack or architecture.'],
            ['title' => 'Tailored Software Solutions', 'desc' => 'Every platform is engineered around your actual team workflows instead of forcing rigid off-the-shelf workarounds.'],
            ['title' => 'Scalable & Secure Engineering', 'desc' => 'Role-based access controls, validated data pipelines, and cloud-ready foundations built to grow with your business.'],
            ['title' => 'Modern Technology Expertise', 'desc' => 'Full-stack web, mobile, cloud, and practical AI systems delivered by one coordinated engineering team.'],
            ['title' => 'Transparent Collaboration', 'desc' => 'Clear milestone visibility, direct communication with builders, and zero unnecessary jargon.'],
            ['title' => 'Long-Term Technical Support', 'desc' => 'Dedicated post-launch maintenance, performance tuning, and iterative feature enhancements as your needs evolve.'],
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
                        'streetAddress' => '2 No. Park Street Road, Near Surendra Cinema Hall, Ranaghat',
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
                    'name' => $seo['title'] ?? 'About Tech Googly',
                    'description' => $seo['description'] ?? '',
                    'inLanguage' => 'en',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Company', 'item' => $baseUrl . '/company'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => 'About Us', 'item' => $pageUrl],
                    ],
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'About Tech Googly — Software & AI Development Company in West Bengal' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- 1. HERO: WHO WE ARE --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/6 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                    <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                    <span class="text-slate-300">/</span>
                    <a href="{{ route('company.index') }}" class="hover:text-[#F4511E] transition-colors">Company</a>
                    <span class="text-slate-300">/</span>
                    <span class="text-[#0B1F3A] font-bold">About Us</span>
                </nav>

                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                    <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">WHO WE ARE • ABOUT TECH GOOGLY</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                    Engineering Digital Solutions That <span class="text-[#F4511E]">Move Businesses Forward.</span>
                </h1>

                <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-xl">
                    Tech Googly is a software development and AI engineering company in West Bengal, India—partnering with organizations to design custom software, web and mobile applications, and practical digital transformation solutions.
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-1">
                    <a href="#capabilities" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                        <span>Explore Our Capabilities</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm transition">
                        <span>Let's Talk</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                    <img src="{{ $heroImgUrl }}" alt="Modern software engineering workspace and collaborative technology environment" width="1400" height="933" fetchpriority="high" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- 2. OUR STORY --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-lg">
                    <img src="{{ $storyImgUrl }}" alt="Software architects and designers planning custom digital solutions" width="1400" height="933" loading="lazy" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-5 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR STORY</span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                    Technology with Purpose. <span class="text-[#F4511E]">Innovation with Direction.</span>
                </h2>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                    Tech Googly was founded on a clear belief: technology should simplify how a business operates, not add layers of complexity. Across growing enterprises, disconnected spreadsheets, rigid off-the-shelf tools, and manual handoffs quietly slow down teams that are ready to scale.
                </p>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                    From our base in Ranaghat, Nadia, West Bengal, we combine business-first thinking with disciplined software engineering—building custom web platforms, mobile apps, enterprise systems, and intelligent AI workflows tailored to real operational needs.
                </p>
            </div>
        </div>
    </section>

    {{-- 3. MISSION, VISION & CORE VALUES --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] p-8 sm:p-10 shadow-sm space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-orange-50 text-[#F4511E] text-[11px] font-extrabold uppercase tracking-[0.16em]">OUR MISSION</span>
                    <h2 class="text-2xl font-extrabold text-[#0B1F3A]">Practical, Scalable &amp; Reliable Solutions</h2>
                    <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                        To empower businesses with practical, scalable and reliable digital solutions that solve real-world challenges.
                    </p>
                </div>

                <div class="rounded-3xl bg-[#0B1F3A] text-white p-8 sm:p-10 shadow-xl space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-[#FF8A65] text-[11px] font-extrabold uppercase tracking-[0.16em]">OUR VISION</span>
                    <h2 class="text-2xl font-extrabold">A Trusted Partner for Digital Transformation</h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        To become a trusted technology partner for businesses through continuous innovation, engineering excellence and meaningful digital transformation.
                    </p>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-[#E8ECF3] p-7 sm:p-10 shadow-xs space-y-7">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div class="space-y-1.5">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">CORE VALUES</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Principles That Guide <span class="text-[#F4511E]">Every Build</span></h2>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($coreValues as $val)
                        <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 space-y-2 hover:bg-white hover:shadow-md transition">
                            <span class="w-8 h-8 rounded-xl bg-white border border-[#E8ECF3] text-[#F4511E] flex items-center justify-center font-extrabold text-xs shadow-xs">&check;</span>
                            <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $val['title'] }}</h3>
                            <p class="text-xs text-[#667085] leading-relaxed">{{ $val['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 4. WHAT WE DO --}}
    <section id="capabilities" class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">WHAT WE DO</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Core Engineering &amp; <span class="text-[#F4511E]">Digital Capabilities</span></h2>
                    <p class="text-sm text-[#667085]">End-to-end web and mobile app development, custom software development, AI automation, and digital growth services.</p>
                </div>
                <a href="{{ route('services.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline shrink-0">View All Services &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($capabilities as $cap)
                    <a href="{{ route('services.show', $cap['slug']) }}" class="group rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 flex flex-col justify-between gap-4 hover:bg-white hover:border-[#F4511E]/35 hover:shadow-lg transition duration-300">
                        <div class="space-y-2.5">
                            <span class="w-9 h-9 rounded-xl bg-white border border-[#E8ECF3] text-[#F4511E] group-hover:bg-[#F4511E] group-hover:text-white transition flex items-center justify-center font-extrabold text-xs">&rarr;</span>
                            <h3 class="text-base font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition">{{ $cap['title'] }}</h3>
                            <p class="text-xs text-[#667085] leading-relaxed">{{ $cap['desc'] }}</p>
                        </div>
                        <span class="text-xs font-bold text-[#0B1F3A] group-hover:text-[#F4511E]">Explore Service &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. OUR ENGINEERING APPROACH --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR ENGINEERING APPROACH</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">From Business Challenges to <span class="text-[#F4511E]">Digital Solutions.</span></h2>
                </div>
                <a href="{{ route('company.approach') }}" class="text-xs font-bold text-[#F4511E] hover:underline shrink-0">Read Full Process &rarr;</a>
            </div>

            {{-- Desktop Horizontal Timeline --}}
            <div class="hidden lg:block relative">
                <div class="absolute top-6 left-6 right-6 h-0.5 bg-[#E8ECF3]" aria-hidden="true"></div>
                <div class="grid grid-cols-6 gap-4 relative z-10">
                    @foreach($approachSteps as $step)
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-2xl bg-[#0B1F3A] text-white font-extrabold text-sm flex items-center justify-center shadow-md ring-4 ring-[#F5F6FC]">
                                {{ $step['num'] }}
                            </div>
                            <div class="rounded-2xl bg-white border border-[#E8ECF3] p-5 shadow-xs space-y-1.5 h-full">
                                <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $step['title'] }}</h3>
                                <p class="text-xs text-[#667085] leading-relaxed">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Mobile & Tablet Vertical Timeline --}}
            <div class="lg:hidden relative pl-6 border-l-2 border-[#E8ECF3] space-y-5">
                @foreach($approachSteps as $step)
                    <div class="relative rounded-2xl bg-white border border-[#E8ECF3] p-5 shadow-xs">
                        <span class="absolute -left-[35px] top-5 w-7 h-7 rounded-lg bg-[#0B1F3A] text-white text-[11px] font-extrabold flex items-center justify-center ring-4 ring-[#F5F6FC]">
                            {{ $step['num'] }}
                        </span>
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $step['title'] }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed mt-1">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. TECHNOLOGY & INNOVATION --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">TECHNOLOGY &amp; INNOVATION</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Modern Engineering <span class="text-[#F4511E]">Ecosystem</span></h2>
                    <p class="text-sm text-[#667085]">Proven backend, frontend, mobile, cloud, and AI technologies selected for security, performance, and long-term maintainability.</p>
                </div>
                <a href="{{ route('company.partners') }}" class="text-xs font-bold text-[#F4511E] hover:underline shrink-0">Explore Technology Ecosystem &rarr;</a>
            </div>

            <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($techStack as $tech)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 flex flex-col items-center justify-center gap-2.5 hover:bg-white hover:shadow-md transition">
                        <x-tech-logo :name="$tech['key']" class="w-9 h-9" />
                        <span class="text-xs font-bold text-[#0B1F3A] text-center">{{ $tech['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. LEADERSHIP & TEAM --}}
    @if(isset($teamMembers) && $teamMembers->isNotEmpty())
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">LEADERSHIP &amp; TEAM</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">The People Behind <span class="text-[#F4511E]">Tech Googly.</span></h2>
                    </div>
                    <a href="{{ route('company.team') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#F4511E]/20 transition shrink-0">
                        <span>Meet Our Team</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($teamMembers as $member)
                        <div class="rounded-3xl bg-white border border-[#E8ECF3] overflow-hidden shadow-xs hover:shadow-lg transition flex flex-col">
                            <div class="aspect-[4/4] bg-[#F5F6FC] overflow-hidden flex items-center justify-center">
                                @if($member->photo_url)
                                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }} — {{ $member->designation }}" loading="lazy" class="w-full h-full object-cover object-top">
                                @else
                                    <span class="w-16 h-16 rounded-2xl bg-[#0B1F3A] text-white font-extrabold text-xl flex items-center justify-center">
                                        {{ collect(explode(' ', $member->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                                    </span>
                                @endif
                            </div>
                            <div class="p-5 space-y-1.5">
                                <h3 class="text-base font-extrabold text-[#0B1F3A]">{{ $member->name }}</h3>
                                <p class="text-xs font-bold text-[#F4511E]">{{ $member->designation }}</p>
                                @if($member->bio)
                                    <p class="text-xs text-[#667085] leading-relaxed line-clamp-3 pt-1">{{ $member->bio }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 8. WHY BUSINESSES CHOOSE TECH GOOGLY --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-3xl mx-auto space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">WHY TECH GOOGLY</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Why Businesses Choose <span class="text-[#F4511E]">Tech Googly</span></h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($whyChoose as $idx => $item)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 sm:p-7 space-y-3 hover:bg-white hover:shadow-lg transition">
                        <span class="inline-flex w-9 h-9 rounded-xl bg-white border border-[#E8ECF3] text-[#F4511E] font-extrabold text-xs items-center justify-center shadow-xs">
                            {{ str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <h3 class="text-base font-extrabold text-[#0B1F3A]">{{ $item['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. OUR COMMITMENT --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-5 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR COMMITMENT</span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                    Built for Quality, Maintainability &amp; <span class="text-[#F4511E]">Long-Term Value</span>
                </h2>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                    Great software is measured months and years after launch—not just on demo day. We write structured, readable code, design clean user interfaces, optimize database and page performance, and ensure every system remains straightforward to extend as your business grows.
                </p>
                <div class="grid grid-cols-2 gap-3 pt-1">
                    @foreach(['Clean Architecture', 'Human-Centered Usability', 'Optimized Performance', 'Dependable Ownership'] as $pillar)
                        <div class="rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-xs font-bold text-[#0B1F3A] flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#F4511E] shrink-0"></span>
                            <span>{{ $pillar }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-xl">
                    <img src="{{ $commitmentImgUrl }}" alt="Engineering team collaborating on software quality and product usability" width="1400" height="933" loading="lazy" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- 10. FINAL CTA --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-br from-[#0B1F3A] via-[#102A4C] to-[#0B1F3A] text-white p-8 sm:p-12 lg:p-14 text-center space-y-6 shadow-2xl">
                <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 text-[#FF8A65] text-xs font-extrabold uppercase tracking-[0.16em]">LET'S COLLABORATE</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold leading-tight max-w-3xl mx-auto">
                    Have an Idea? Let's Build Something <span class="text-[#F4511E]">Meaningful Together.</span>
                </h2>
                <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Share your digital transformation, custom software development, web and mobile app, or AI automation requirements with our engineering team.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/30 transition">
                        <span>Start Your Project</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('contact.index') }}#contact-form" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm transition">
                        <span>Contact Us</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
