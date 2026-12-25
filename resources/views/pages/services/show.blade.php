<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/services/' . $service->slug;
        $resolveImg = function (?string $path) use ($baseUrl): ?string {
            if (empty($path)) {
                return null;
            }
            if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
                return $path;
            }
            if (\Illuminate\Support\Str::startsWith($path, '/')) {
                return file_exists(public_path(ltrim($path, '/'))) ? $baseUrl . $path : null;
            }
            $clean = ltrim($path, '/');
            if (file_exists(public_path('storage/' . $clean))) {
                return asset('storage/' . $clean);
            }
            if (file_exists(public_path($clean))) {
                return asset($clean);
            }
            return null;
        };

        $heroImgUrl = $resolveImg($service->featured_image ?: $service->effective_image_url);
        $collabRel = $service->slug === 'business-management-software'
            ? 'uploads/cms/services/business-management-software/business-management-collaboration.webp'
            : "uploads/cms/services/{$service->slug}/{$service->slug}-collaboration.webp";
        $introImgUrl = file_exists(public_path('storage/' . $collabRel))
            ? asset('storage/' . $collabRel)
            : asset('images/techgoogly-office-team.webp');

        $serviceTypes = is_array($service->service_types) ? $service->service_types : [];
        $features = is_array($service->features) ? $service->features : [];
        $benefits = is_array($service->benefits) ? $service->benefits : [];
        $processSteps = is_array($service->process) && !empty($service->process) ? $service->process : [
            ['title' => 'Discovery & Scope', 'description' => 'Audit goals, workflows, and technical constraints.'],
            ['title' => 'Planning & Architecture', 'description' => 'Define data models, UX flows, and milestones.'],
            ['title' => 'UI/UX & Prototyping', 'description' => 'Craft clean interfaces and interactive journeys.'],
            ['title' => 'Engineering & Integration', 'description' => 'Build frontend, backend, APIs, and security controls.'],
            ['title' => 'Testing & QA', 'description' => 'Verify responsiveness, performance, and edge cases.'],
            ['title' => 'Launch & Support', 'description' => 'Deploy to production with monitoring and ongoing care.'],
        ];

        $techKeyMap = [
            'laravel' => 'laravel',
            'php' => 'php',
            'react' => 'react',
            'react native' => 'react',
            'next.js' => 'nextjs',
            'vue.js' => 'vuejs',
            'javascript' => 'javascript',
            'html5' => 'html5',
            'css3' => 'css3',
            'tailwind css' => 'tailwindcss',
            'flutter' => 'flutter',
            'node.js' => 'nodejs',
            'mysql' => 'mysql',
            'postgresql' => 'mysql',
            'wordpress' => 'wordpress',
            'aws' => 'aws',
            'docker' => 'docker',
            'git' => 'git',
            'redis' => 'redis',
            'python' => 'python',
            'kubernetes' => 'kubernetes',
            'angular' => 'angular',
        ];
        $rawTechs = is_array($service->technologies) ? $service->technologies : [];
        $faqItems = is_array($service->faqs) && !empty($service->faqs) ? $service->faqs : [
            ['q' => "How does Tech Googly approach {$service->title}?", 'a' => 'We start with requirement discovery, define a clear technical architecture and milestone plan, and build with clean, maintainable code.'],
            ['q' => 'Do we own 100% of the custom source code?', 'a' => 'Yes. Upon milestone completion and settlement, full custom source code and intellectual property belong to your organization.'],
            ['q' => 'How can we request a custom quote?', 'a' => 'Use our Request Custom Quote or Contact page to share your requirements and our engineering team will respond within 24 hours.'],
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
                    'name' => $seo['title'] ?? $service->title,
                    'description' => $seo['description'] ?? $service->short_description,
                ],
                [
                    '@type' => 'Service',
                    '@id' => $pageUrl . '#service',
                    'name' => $service->title,
                    'serviceType' => $service->category?->name ?? $service->title,
                    'description' => $seo['description'] ?? $service->short_description,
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
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $service->title, 'item' => $pageUrl],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => $pageUrl . '#faq',
                    'mainEntity' => collect($faqItems)->map(fn ($f) => [
                        '@type' => 'Question',
                        'name' => $f['q'] ?? $f['question'] ?? '',
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a'] ?? $f['answer'] ?? ''],
                    ])->toArray(),
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? ($service->title . ' | Tech Googly') }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? $service->short_description }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- 1. PREMIUM TWO-COLUMN HERO --}}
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
                        <span class="text-[#0B1F3A] font-bold">{{ $service->title }}</span>
                    </nav>

                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">
                            {{ $service->eyebrow ?: strtoupper($service->title) }}
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[46px] font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                        {{ $service->title }} <span class="text-[#F4511E]">Engineered for Scale</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-xl">
                        {{ $service->short_description ?: $service->description }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="{{ route('pricing.quote') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>Discuss Your Project</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        @if(isset(\App\Models\PricingPlan::allServiceMap()[$service->slug]))
                            <a href="{{ route('pricing.service', $service->slug) }}"
                               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                                <span>View Pricing</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                        <a href="{{ route('work.portfolio') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>Explore Our Work</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                @php
                    $vectorHeroSlugs = [];
                @endphp
                <div class="lg:col-span-6">
                    @if($heroImgUrl && !in_array($service->slug, $vectorHeroSlugs, true))
                        <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                            <img src="{{ $heroImgUrl }}"
                                 alt="{{ $service->image_alt ?: $service->title }}"
                                 width="1400"
                                 height="933"
                                 fetchpriority="high"
                                 class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                        </div>
                    @else
                        <x-services.hero-visual :service="$service" />
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SERVICE INTRODUCTION --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">BUSINESS CHALLENGE &amp; APPROACH</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                    Solving Real Operational Challenges with <span class="text-[#F4511E]">{{ $service->title }}</span>
                </h2>
                @if(!empty($service->business_value))
                    <div class="p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] space-y-1">
                        <div class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A]">The Problem We Solve</div>
                        <p class="text-sm text-[#667085] leading-relaxed">{{ $service->business_value }}</p>
                    </div>
                @endif
                @if(!empty($service->technical_approach))
                    <div class="p-4 rounded-2xl bg-orange-50/60 border border-orange-200/70 space-y-1">
                        <div class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">How Tech Googly Engineers It</div>
                        <p class="text-sm text-[#0B1F3A] leading-relaxed">{{ $service->technical_approach }}</p>
                    </div>
                @endif
                @if(!empty($benefits))
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                        @foreach($benefits as $ben)
                            <div class="flex items-start gap-2 text-xs font-bold text-[#0B1F3A]">
                                <span class="text-[#F4511E]">&check;</span>
                                <span>{{ is_array($ben) ? ($ben['title'] ?? '') : $ben }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-3 shadow-lg">
                    <img src="{{ $introImgUrl }}"
                         alt="{{ $service->slug === 'business-management-software' ? 'Software engineering and business operations team collaborating on enterprise management workflows' : ('Tech Googly engineering team collaborating on ' . $service->title) }}"
                         width="1400"
                         height="934"
                         loading="lazy"
                         class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- 3. ALTERNATING SERVICE TYPES / SOLUTIONS --}}
    @foreach($serviceTypes as $tIdx => $stype)
        @php
            $isEven = ($tIdx % 2 === 1);
            $bgClass = $isEven ? 'bg-white' : 'bg-[#F5F6FC]';
            $stImg = $resolveImg($stype['img'] ?? null);
        @endphp
        <section class="py-16 sm:py-20 {{ $bgClass }} border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                    <div class="lg:col-span-6 {{ $isEven ? 'lg:order-2' : 'lg:order-1' }}">
                        @if($stImg)
                            <x-subservice-visual
                                :img="$stImg"
                                :alt="$stype['img_alt'] ?? $stype['title'] ?? $service->title"
                                :eyebrow="$stype['eyebrow'] ?? ''"
                                :title="$stype['title'] ?? ''"
                                :tech="$stype['tech'] ?? ''"
                                :features="$stype['features'] ?? []"
                                :cleanPhoto="true"
                            />
                        @else
                            <x-services.subservice-illustration
                                :slug="$service->slug"
                                :index="$tIdx"
                                :title="$stype['title'] ?? ''"
                                :eyebrow="$stype['eyebrow'] ?? ''"
                                :tech="$stype['tech'] ?? ''"
                                :features="$stype['features'] ?? []"
                            />
                        @endif
                    </div>

                    <div class="lg:col-span-6 {{ $isEven ? 'lg:order-1' : 'lg:order-2' }} space-y-5">
                        @if(!empty($stype['eyebrow']))
                            <div class="inline-flex items-center gap-2.5">
                                <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">{{ $stype['eyebrow'] }}</span>
                            </div>
                        @endif
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] leading-tight">
                            {{ $stype['title'] ?? '' }}
                        </h2>
                        <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                            {{ $stype['desc'] ?? '' }}
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @if(!empty($stype['use_cases']))
                                <div class="rounded-2xl bg-white border border-[#E8ECF3] p-4 space-y-2 shadow-xs">
                                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">Use Cases</h3>
                                    <ul class="space-y-1.5 text-xs font-semibold text-[#0B1F3A]">
                                        @foreach($stype['use_cases'] as $uc)
                                            <li class="flex items-start gap-2"><span class="text-[#F4511E]">&bull;</span><span>{{ $uc }}</span></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if(!empty($stype['features']))
                                <div class="rounded-2xl bg-white border border-[#E8ECF3] p-4 space-y-2 shadow-xs">
                                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A]">Key Features</h3>
                                    <ul class="space-y-1.5 text-xs font-semibold text-[#0B1F3A]">
                                        @foreach($stype['features'] as $ft)
                                            <li class="flex items-start gap-2"><span class="text-emerald-600">&check;</span><span>{{ $ft }}</span></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                            @if(!empty($stype['tech']))
                                <div class="text-xs font-bold text-[#667085]"><span class="text-[#0B1F3A]">Tech:</span> {{ $stype['tech'] }}</div>
                            @endif
                            <a href="{{ route('pricing.quote') }}"
                               class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#F4511E]/20 transition-all">
                                <span>Discuss This Solution</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    {{-- 4. FEATURES & CAPABILITIES --}}
    @if(!empty($features))
        <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="max-w-2xl space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">CAPABILITIES</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                        Key Features &amp; <span class="text-[#F4511E]">Capabilities</span>
                    </h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($features as $feat)
                        <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 space-y-2">
                            <span class="w-8 h-8 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-extrabold text-xs">&check;</span>
                            <p class="text-sm font-bold text-[#0B1F3A]">{{ is_array($feat) ? ($feat['title'] ?? '') : $feat }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 5. TECHNOLOGIES & TOOLS (AUTHENTIC SVGS) --}}
    @if(!empty($rawTechs))
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">TECHNOLOGY STACK</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">
                        Technologies Used for <span class="text-[#F4511E]">{{ $service->title }}</span>
                    </h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3 sm:gap-4">
                    @foreach($rawTechs as $tLabel)
                        @php $svgKey = $techKeyMap[strtolower(trim($tLabel))] ?? null; @endphp
                        <div class="rounded-2xl bg-white border border-[#E8ECF3] p-4 flex flex-col items-center justify-center gap-2 shadow-xs">
                            @if($svgKey)
                                <div class="w-10 h-10 flex items-center justify-center">
                                    <x-tech-logo :name="$svgKey" />
                                </div>
                            @else
                                <span class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-extrabold text-xs">&lt;/&gt;</span>
                            @endif
                            <span class="text-xs font-bold text-[#0B1F3A] text-center">{{ $tLabel }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 6. DEVELOPMENT / DELIVERY PROCESS --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">DELIVERY PROCESS</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    How We Deliver <span class="text-[#F4511E]">{{ $service->title }}</span>
                </h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ min(count($processSteps), 6) }} gap-4">
                @foreach($processSteps as $sIdx => $step)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 space-y-2 shadow-xs">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full bg-[#F4511E] text-white text-[11px] font-extrabold">0{{ $sIdx + 1 }}</span>
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $step['title'] ?? '' }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed">{{ $step['description'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. INDUSTRIES WE SERVE --}}
    @if(isset($industries) && $industries->isNotEmpty())
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">INDUSTRIES WE SERVE</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Sector Applications</h2>
                    </div>
                    <a href="{{ route('industries.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">Explore All Industries &rarr;</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($industries as $ind)
                        <a href="{{ route('industries.show', $ind->slug) }}"
                           class="p-5 rounded-2xl bg-white border border-[#E8ECF3] hover:border-[#F4511E]/40 hover:shadow-md transition-all space-y-1.5">
                            <h3 class="text-sm font-extrabold text-[#0B1F3A] hover:text-[#F4511E]">{{ $ind->title }}</h3>
                            <p class="text-xs text-[#667085] line-clamp-2">{{ $ind->short_description }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 8. RELATED PROJECTS --}}
    @if(isset($relatedProjects) && $relatedProjects->isNotEmpty())
        <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">SELECTED WORK</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Related Projects</h2>
                    </div>
                    <a href="{{ route('work.portfolio') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All Work &rarr;</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedProjects as $proj)
                        <a href="{{ route('work.show', $proj->slug) }}"
                           class="group rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] overflow-hidden hover:shadow-xl transition-all flex flex-col justify-between">
                            <div>
                                @if(!empty($proj->featured_image))
                                    <div class="aspect-video bg-slate-100 overflow-hidden">
                                        <img src="{{ Str::startsWith($proj->featured_image, ['http://', 'https://', '/']) ? $proj->featured_image : asset('storage/' . $proj->featured_image) }}"
                                             alt="{{ $proj->title }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    </div>
                                @endif
                                <div class="p-6 space-y-2">
                                    <span class="text-[11px] font-bold text-[#F4511E] uppercase">{{ $proj->category }}</span>
                                    <h3 class="text-base font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E]">{{ $proj->title }}</h3>
                                    <p class="text-xs text-[#667085] line-clamp-2">{{ $proj->short_description }}</p>
                                </div>
                            </div>
                            <div class="px-6 pb-6 text-xs font-bold text-[#F4511E]">View Project &rarr;</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 9. CLIENT TESTIMONIALS --}}
    @if(isset($testimonials) && $testimonials->isNotEmpty())
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] text-center">What Our <span class="text-[#F4511E]">Clients Say</span></h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($testimonials as $t)
                        <div class="rounded-3xl bg-white border border-[#E8ECF3] p-6 space-y-4 shadow-xs">
                            <p class="text-sm text-[#0B1F3A] leading-relaxed">“{{ $t->testimonial }}”</p>
                            <div class="pt-3 border-t border-[#E8ECF3]">
                                <div class="text-sm font-extrabold text-[#0B1F3A]">{{ $t->client_name }}</div>
                                <div class="text-xs text-[#667085]">{{ trim(($t->designation ?? '') . ($t->company ? ' • ' . $t->company : ''), ' •') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 10. SEO-FOCUSED FAQ + RELATED SERVICES & LOCAL SEO --}}
    <section class="py-16 sm:py-20 bg-white" x-data="{ openSrvFaq: 0 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">
                    Questions About <span class="text-[#F4511E]">{{ $service->title }}</span>
                </h2>
            </div>

            <div class="space-y-3">
                @foreach($faqItems as $fIdx => $fItem)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] overflow-hidden">
                        <button type="button"
                                @click="openSrvFaq = (openSrvFaq === {{ $fIdx }} ? null : {{ $fIdx }})"
                                :aria-expanded="openSrvFaq === {{ $fIdx }} ? 'true' : 'false'"
                                class="w-full px-6 py-4 text-left flex items-center justify-between gap-4">
                            <span class="font-bold text-[#0B1F3A] text-sm sm:text-base">{{ $fItem['q'] ?? $fItem['question'] ?? '' }}</span>
                            <span class="w-7 h-7 rounded-full bg-white text-[#F4511E] flex items-center justify-center font-bold shrink-0"
                                  x-text="openSrvFaq === {{ $fIdx }} ? '−' : '+'"></span>
                        </button>
                        <div x-show="openSrvFaq === {{ $fIdx }}" x-collapse class="px-6 pb-5 pt-2 text-sm text-[#667085] leading-relaxed">
                            {{ $fItem['a'] ?? $fItem['answer'] ?? '' }}
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Related Services + Local SEO --}}
            <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 sm:p-8 space-y-3">
                <div class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">Ranaghat, Nadia, West Bengal &amp; India</div>
                <p class="text-sm text-[#667085] leading-relaxed">
                    Tech Googly delivers {{ strtolower($service->title) }} from <strong>Ranaghat, Nadia, West Bengal</strong> for businesses across West Bengal and India.
                </p>
                @if(isset($relatedServices) && $relatedServices->isNotEmpty())
                    <div class="flex flex-wrap gap-2 pt-1">
                        @foreach($relatedServices as $rel)
                            <a href="{{ route('services.show', $rel->slug) }}" class="px-3.5 py-1.5 rounded-full bg-white border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] hover:border-[#F4511E] hover:text-[#F4511E] transition-colors">
                                {{ $rel->title }} &rarr;
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 11. FINAL CONVERSION CTA --}}
    <x-cta-banner
        :heading="$service->cta_title ?: ('Ready to start ' . $service->title . '?')"
        highlight="Let's build it."
        description="Speak directly with our engineering team to scope your requirements, timeline, and architecture."
        buttonText="Discuss Your Project"
        :buttonUrl="route('pricing.quote')"
    />
</x-app-layout>
