<x-app-layout>
    <x-slot:title>{{ $seo['title'] ?? 'Our Work — Digital Products, Software & AI Systems | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? 'Explore how Tech Googly transforms business challenges into powerful digital products, intelligent software solutions and scalable technology platforms.' }}</x-slot:metaDescription>

    {{-- 1. PREMIUM HERO SECTION --}}
    <section class="relative bg-gradient-to-b from-[#F5F7FF] via-[#F9FAFF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-slate-200/70 overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/5 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                        <span class="text-slate-300">/</span>
                        <span class="text-[#0B1D3A] font-bold">Work</span>
                    </nav>

                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1D3A]">OUR WORK &amp; ENGINEERING</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold text-[#0B1D3A] tracking-tight leading-[1.12]">
                        Turning Ideas Into <span class="text-[#F4511E]">Digital Experiences</span> That Matter.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        Explore how Tech Googly transforms business challenges into powerful digital products, intelligent software solutions and scalable technology platforms.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="{{ route('work.portfolio') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>Explore Our Work</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('contact.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1D3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>Start Your Project</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative rounded-3xl overflow-hidden border border-slate-200/90 shadow-2xl bg-white p-2.5">
                        <div class="relative rounded-2xl overflow-hidden aspect-[16/10] bg-slate-900">
                            <img src="{{ asset('images/techgoogly-office-team.webp') }}"
                                 alt="Tech Googly software engineering team collaborating on client digital products"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1D3A]/85 via-[#0B1D3A]/20 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 flex flex-wrap items-center justify-between gap-3">
                                <div class="text-white">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Production Delivery</div>
                                    <div class="text-sm sm:text-base font-extrabold">Web • Mobile • SaaS • AI Automation</div>
                                </div>
                                <a href="{{ route('work.featured-projects') }}" class="px-4 py-2 rounded-full bg-white/95 text-[#0B1D3A] hover:text-[#F4511E] text-xs font-bold shadow-sm transition-colors">
                                    Featured Work &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. VERIFIED WORK HIGHLIGHTS --}}
    <section class="py-10 bg-white border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <div class="rounded-2xl bg-[#F7F9FC] border border-slate-200/80 p-5 text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#0B1D3A]">{{ $projects->count() }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mt-1">Published Portfolio Systems</div>
                </div>
                <div class="rounded-2xl bg-[#F7F9FC] border border-slate-200/80 p-5 text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#F4511E]">{{ $caseStudies->count() }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mt-1">Engineering Case Studies</div>
                </div>
                <div class="rounded-2xl bg-[#F7F9FC] border border-slate-200/80 p-5 text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#0B1D3A]">{{ $clientLogos->count() }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mt-1">Featured Client Brands</div>
                </div>
                <div class="rounded-2xl bg-[#F7F9FC] border border-slate-200/80 p-5 text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#F4511E]">100%</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mt-1">Client Source Code Ownership</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. EXPLORE OUR WORK CATEGORIES (4 CARDS) --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <div class="inline-flex items-center justify-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                    <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1D3A]">EXPLORE OUR WORK</span>
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1D3A]">
                    Four Ways to Inspect <span class="text-[#F4511E]">Our Delivery</span>
                </h2>
            </div>

            @php
                $workCategories = [
                    [
                        'title' => 'Case Studies',
                        'desc' => 'Detailed technical storytelling covering business challenges, solution architecture, and stack choices.',
                        'url' => route('work.case-studies'),
                        'img' => asset('storage/uploads/cms/mega-menu/menu-solutions.webp'),
                        'badge' => 'Architecture',
                    ],
                    [
                        'title' => 'Portfolio',
                        'desc' => 'Filterable gallery of web platforms, AI systems, e-commerce ecosystems, and business software.',
                        'url' => route('work.portfolio'),
                        'img' => asset('storage/uploads/cms/mega-menu/menu-services.webp'),
                        'badge' => 'Gallery',
                    ],
                    [
                        'title' => 'Featured Projects',
                        'desc' => 'Flagship engineering engagements showcasing scalable design and real-world business utility.',
                        'url' => route('work.featured-projects'),
                        'img' => asset('storage/uploads/cms/mega-menu/menu-industries.webp'),
                        'badge' => 'Flagship',
                    ],
                    [
                        'title' => 'Success Stories',
                        'desc' => 'Client transformation journeys, verified feedback, and operational improvements.',
                        'url' => route('work.success-stories'),
                        'img' => asset('storage/uploads/cms/mega-menu/menu-company.webp'),
                        'badge' => 'Outcomes',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($workCategories as $wc)
                    <a href="{{ $wc['url'] }}"
                       class="group bg-white rounded-3xl border border-[#E8ECF3] shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="aspect-[16/10] bg-slate-100 overflow-hidden relative">
                                <img src="{{ $wc['img'] }}" alt="{{ $wc['title'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 text-[#0B1D3A] text-[10px] font-extrabold uppercase tracking-wider shadow-xs">
                                    {{ $wc['badge'] }}
                                </span>
                            </div>
                            <div class="p-6 space-y-2">
                                <h3 class="text-lg font-extrabold text-[#0B1D3A] group-hover:text-[#F4511E] transition-colors">{{ $wc['title'] }}</h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $wc['desc'] }}</p>
                            </div>
                        </div>
                        <div class="px-6 pb-6">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#F4511E]">
                                <span>Explore {{ $wc['title'] }}</span>
                                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. WORK SHOWCASE SECTIONS: CASE STUDIES, PORTFOLIO, FEATURED PROJECTS --}}
    @php
        $workShowcaseSections = [
            [
                'badge' => 'CLIENT IMPACT',
                'heading_prefix' => 'Case',
                'heading_accent' => 'Studies',
                'description' => 'Deep-dive architectural breakdowns showing business challenges, engineering solutions, and measurable outcomes.',
                'cta_label' => 'View All Case Studies',
                'cta_route' => route('work.case-studies'),
                'bg_class' => 'bg-white',
                'items' => $projects->where('show_on_case_studies', true)->take(3),
                'item_cta' => 'Read Case Study',
            ],
            [
                'badge' => 'DELIVERED SOLUTIONS',
                'heading_prefix' => 'Project',
                'heading_accent' => 'Portfolio',
                'description' => 'Explore web platforms, mobile apps, enterprise software, and AI systems engineered for growth.',
                'cta_label' => 'View All Portfolio',
                'cta_route' => route('work.portfolio'),
                'bg_class' => 'bg-[#F7F9FC] border-t border-b border-slate-200/70',
                'items' => $projects->where('show_on_portfolio', true)->take(3),
                'item_cta' => 'View Project',
            ],
            [
                'badge' => 'FLAGSHIP BUILDS',
                'heading_prefix' => 'Featured',
                'heading_accent' => 'Projects',
                'description' => 'Our signature high-impact transformations across FinTech, global commerce, and enterprise AI.',
                'cta_label' => 'View All Featured Projects',
                'cta_route' => route('work.featured-projects'),
                'bg_class' => 'bg-white',
                'items' => $featuredProjects->take(3),
                'item_cta' => 'Explore Project',
            ],
        ];
    @endphp

    @foreach($workShowcaseSections as $showcase)
        <section class="py-16 sm:py-20 {{ $showcase['bg_class'] }}">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2 max-w-2xl">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">{{ $showcase['badge'] }}</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1D3A]">
                            {{ $showcase['heading_prefix'] }} <span class="text-[#F4511E]">{{ $showcase['heading_accent'] }}</span>
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600">{{ $showcase['description'] }}</p>
                    </div>
                    <a href="{{ $showcase['cta_route'] }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-[#F4511E] text-[#F4511E] hover:bg-[#F4511E] hover:text-white text-xs font-bold transition-colors shrink-0">
                        <span>{{ $showcase['cta_label'] }}</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($showcase['items'] as $project)
                        <a href="{{ route('work.show', $project->slug) }}"
                           class="group rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="aspect-video bg-slate-100 overflow-hidden relative">
                                    @if(!empty($project->featured_image))
                                        <img src="{{ Str::startsWith($project->featured_image, ['http://', 'https://', '/']) ? $project->featured_image : asset('storage/' . $project->featured_image) }}"
                                             alt="{{ $project->title }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @endif
                                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 text-[#0B1D3A] text-[11px] font-bold shadow-xs">
                                        {{ $project->category ?? 'Software' }}
                                    </span>
                                </div>
                                <div class="p-6 space-y-2.5">
                                    <h3 class="text-lg font-extrabold text-[#0B1D3A] group-hover:text-[#F4511E] transition-colors">
                                        {{ $project->title }}
                                    </h3>
                                    <p class="text-sm text-slate-600 line-clamp-2">{{ $project->short_description }}</p>
                                    @if(!empty($project->technologies) && is_array($project->technologies))
                                        <div class="flex flex-wrap gap-1.5 pt-2">
                                            @foreach(array_slice($project->technologies, 0, 4) as $tech)
                                                <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-[11px] font-bold text-[#0B1D3A]">{{ $tech }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="px-6 pb-6">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#F4511E]">
                                    <span>{{ $showcase['item_cta'] }}</span>
                                    <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    {{-- 5. OUR ENGINEERING CAPABILITIES --}}
    <section class="py-16 sm:py-20 bg-[#F7F9FC] border-t border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2.5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">HOW WE DELIVER</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1D3A]">Our Engineering <span class="text-[#F4511E]">Capabilities</span></h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['title' => 'Strategy & Discovery', 'desc' => 'Business requirement mapping, technical feasibility, and milestone roadmaps.'],
                    ['title' => 'UI/UX Design', 'desc' => 'Human-centered wireframes, interactive prototypes, and responsive design systems.'],
                    ['title' => 'Software Engineering', 'desc' => 'Clean, maintainable Laravel, React, Next.js, and Flutter application architecture.'],
                    ['title' => 'AI & Automation', 'desc' => 'Practical RAG search, autonomous task agents, chatbots, and workflow automation.'],
                    ['title' => 'Testing & Quality', 'desc' => 'Security hardening, cross-device responsive checks, and regression validation.'],
                    ['title' => 'Deployment & Growth', 'desc' => 'Cloud infrastructure setup, Core Web Vitals optimization, and long-term support.'],
                ] as $cap)
                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 sm:p-7 shadow-xs space-y-2.5">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-extrabold text-sm">&check;</div>
                        <h3 class="text-lg font-extrabold text-[#0B1D3A]">{{ $cap['title'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $cap['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. OUR TECHNOLOGY STACK (16 OFFICIAL TECH LOGOS) --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1D3A]">TECHNOLOGY STACK</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1D3A]">
                    Built with <span class="text-[#F4511E]">Modern, Reliable and Scalable</span> Technologies
                </h2>
            </div>

            @php
                $workTechStack = [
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
                @foreach($workTechStack as $tech)
                    <div title="{{ $tech['label'] }}"
                         class="group rounded-2xl {{ $tech['bg'] }} bg-white/95 border border-slate-200/80 shadow-xs hover:shadow-md hover:border-[#F4511E]/40 lg:hover:-translate-y-1 transition-all duration-300 motion-reduce:transition-none flex flex-col items-center justify-center gap-2 p-3 sm:p-4">
                        <div class="w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center">
                            <x-tech-logo :name="$tech['key']" />
                        </div>
                        <span class="text-[10px] sm:text-[11px] font-bold text-[#0B1D3A] group-hover:text-[#F4511E] transition-colors text-center leading-tight">
                            {{ $tech['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. CLIENT TRUST (16 UPLOADED CLIENT LOGOS) --}}
    @if(isset($clientLogos) && $clientLogos->isNotEmpty())
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-t border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">CLIENT TRUST</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1D3A]">
                            Trusted by <span class="text-[#F4511E]">Businesses &amp; Growing Brands</span>
                        </h2>
                    </div>
                    <a href="{{ route('company.clients') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View Our Clients &rarr;</a>
                </div>

                <div class="grid grid-cols-4 lg:grid-cols-8 gap-2.5 sm:gap-3.5">
                    @foreach($clientLogos as $logo)
                        <div class="bg-white border border-[#E8ECF3] rounded-xl sm:rounded-2xl h-16 sm:h-20 p-2 sm:p-3 flex items-center justify-center shadow-xs">
                            <img src="{{ $logo->logo_url }}" alt="{{ $logo->name }}" loading="lazy" class="max-h-full max-w-full w-auto h-auto object-contain">
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 8. FINAL CTA --}}
    <x-cta-banner
        heading="Have an Idea"
        highlight="Worth Building?"
        description="Let's turn your next business idea into a powerful digital product."
        buttonText="Start Your Project"
    />
</x-app-layout>
