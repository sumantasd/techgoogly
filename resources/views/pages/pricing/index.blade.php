<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = route('pricing.index');
        $heroImgUrl = asset('storage/uploads/cms/company/company-hero.webp');

        $serviceTags = [
            'website-development' => ['Laravel', 'Responsive UI', 'CMS'],
            'mobile-app-development' => ['Flutter', 'Android', 'iOS'],
            'custom-software-engineering' => ['Architecture', 'APIs', 'Workflows'],
            'saas-platform-development' => ['Multi-Tenant', 'Billing', 'Cloud'],
            'api-backend-development' => ['REST APIs', 'Security', 'Queues'],
            'ai-development' => ['LLMs', 'ML Pipelines', 'Python'],
            'autonomous-ai-agents' => ['Tool Calling', 'Agents', 'Guardrails'],
            'rag-knowledge-systems' => ['Vector DB', 'Citations', 'Search'],
            'ai-chatbots' => ['Web Chat', 'WhatsApp', 'CRM Sync'],
            'workflow-automation' => ['Webhooks', 'Triggers', 'Sync'],
            'crm-development' => ['Pipelines', 'Leads', 'Invoicing'],
            'erp-development' => ['Operations', 'Inventory', 'HR'],
            'business-management-software' => ['Tasks', 'Approvals', 'Reports'],
            'finance-accounting-systems' => ['GST / Tax', 'Ledgers', 'Billing'],
            'inventory-pos-systems' => ['POS', 'Stock', 'Multi-Branch'],
            'ui-ux-design' => ['Figma', 'Design System', 'Flows'],
            'product-design' => ['MVP UX', 'Prototypes', 'SaaS UI'],
            'digital-marketing' => ['Google Ads', 'Meta Ads', 'GA4'],
            'technical-seo' => ['Core Web Vitals', 'Schema', 'Crawling'],
            'brand-growth-strategy' => ['Positioning', 'Funnels', 'GTM'],
        ];

        $offers = [];
        foreach ($universalNumerical as $uPlan) {
            $numUsd = preg_replace('/[^0-9.]/', '', (string) $uPlan->price_usd);
            if ($numUsd !== '' && is_numeric($numUsd)) {
                $offers[] = [
                    '@type' => 'Offer',
                    'name' => $uPlan->name,
                    'price' => $numUsd,
                    'priceCurrency' => 'USD',
                    'url' => $pageUrl . '#universal-pricing',
                ];
            }
        }

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    '@id' => $pageUrl . '#webpage',
                    'url' => $pageUrl,
                    'name' => $seo['title'] ?? 'Pricing Models — Tech Googly',
                    'description' => $seo['description'] ?? '',
                ],
                [
                    '@type' => 'OfferCatalog',
                    'name' => 'Tech Googly Universal Reference Pricing',
                    'itemListElement' => $offers,
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Pricing', 'item' => $pageUrl],
                    ],
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Pricing Models — Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- 1. PRICING HERO SECTION --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-14 pb-20 sm:pt-20 sm:pb-24 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/6 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
            <div class="lg:col-span-6 space-y-6">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-[#667085]">
                    <a href="{{ route('home') }}" class="hover:text-[#F4511E]">Home</a>
                    <span class="text-slate-300">/</span>
                    <span class="text-[#0B1F3A] font-bold">Pricing</span>
                </nav>

                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                    <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">PRICING &amp; INVESTMENT OPTIONS</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                    The Right Investment for Your <span class="text-[#F4511E]">Digital Growth</span>
                </h1>

                <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-xl">
                    Flexible technology investment options designed to help businesses build, innovate and scale with confidence.
                </p>

                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="#universal-pricing" class="inline-flex items-center gap-2 px-7 py-4 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                        <span>Explore Pricing</span><span>&rarr;</span>
                    </a>
                    <a href="{{ route('pricing.quote') }}" class="inline-flex items-center gap-2 px-7 py-4 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm transition">
                        <span>Request Custom Quote</span><span>&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-3 sm:p-4">
                    <img src="{{ $heroImgUrl }}" alt="Tech Googly engineering leadership and project planning" width="1400" height="933" fetchpriority="high" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- 2 & 3. UNIVERSAL PRICING (STARTER, BUSINESS, CORPORATE) + CUSTOM QUOTE BANNER --}}
    <section id="universal-pricing" class="py-20 sm:py-24 bg-[#F5F6FC] border-b border-[#E8ECF3] scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">UNIVERSAL REFERENCE PRICING</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0B1F3A]">Clear Starting Tiers in <span class="text-[#F4511E]">USD &amp; INR</span></h2>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">General starting tiers across solutions. Individual services below maintain their own dedicated pricing and scope.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">
                @foreach($universalNumerical as $plan)
                    @php
                        $isRecommended = (bool) $plan->is_featured;
                        $tierTag = match ($plan->tier_level) {
                            'low' => 'LOW • STARTER',
                            'medium' => 'MEDIUM • BUSINESS',
                            'high' => 'HIGH • CORPORATE',
                            default => strtoupper($plan->name),
                        };
                    @endphp
                    <div class="rounded-3xl p-8 sm:p-10 flex flex-col justify-between gap-7 transition duration-300 {{ $isRecommended ? 'bg-white border-2 border-[#F4511E] shadow-2xl relative md:col-span-2 lg:col-span-1' : 'bg-white border border-[#E8ECF3] shadow-sm hover:shadow-xl' }}">
                        @if($isRecommended)
                            <span class="absolute -top-4 left-1/2 -translate-x-1/2 px-4 py-1.5 rounded-full bg-[#F4511E] text-white text-[11px] font-extrabold uppercase tracking-wider shadow-md whitespace-nowrap">
                                Recommended Tier
                            </span>
                        @endif

                        <div class="space-y-5 {{ $isRecommended ? 'pt-2' : '' }}">
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] text-[11px] font-extrabold uppercase tracking-wider text-[#0B1F3A]">
                                {{ $tierTag }}
                            </span>
                            <div class="space-y-2">
                                <h3 class="text-2xl sm:text-[28px] font-extrabold text-[#0B1F3A] leading-tight">{{ $plan->name }}</h3>
                                @if(!empty($plan->description))
                                    <p class="text-sm text-[#667085] leading-relaxed">{{ $plan->description }}</p>
                                @endif
                            </div>

                            <div class="py-5 border-y border-[#E8ECF3] space-y-1.5">
                                <div class="text-3xl sm:text-4xl font-extrabold text-[#0B1F3A]">{{ $plan->formatted_usd }}</div>
                                <div class="text-xl sm:text-2xl font-extrabold text-[#F4511E]">{{ $plan->formatted_inr }}</div>
                                <div class="text-[11px] font-bold text-[#667085] uppercase tracking-wider pt-0.5">Starting Reference Price</div>
                            </div>

                            @if(!empty($plan->features) && is_array($plan->features))
                                <ul class="space-y-3.5 text-sm text-[#0B1F3A]">
                                    @foreach($plan->features as $feature)
                                        <li class="flex items-start gap-3">
                                            <span class="w-5 h-5 rounded-full bg-orange-50 text-[#F4511E] font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">&check;</span>
                                            <span class="leading-snug">{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <a href="{{ $plan->cta_url ?: route('pricing.quote') }}"
                           class="w-full py-4 px-6 rounded-full text-center font-bold text-sm transition {{ $isRecommended ? 'bg-[#F4511E] hover:bg-[#D93D0E] text-white shadow-lg shadow-[#F4511E]/25' : 'bg-[#0B1F3A] hover:bg-[#F4511E] text-white' }}">
                            {{ $plan->cta_text ?: 'Get Started' }} &rarr;
                        </a>
                    </div>
                @endforeach
            </div>

            {{-- 3. CUSTOM QUOTE BANNER (EXACTLY ONCE) --}}
            @if($universalCustom)
                <div class="rounded-3xl bg-gradient-to-r from-[#FFF8F4] via-white to-[#FFF3EC] border border-[#F4511E]/25 shadow-lg p-8 sm:p-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
                    <div class="space-y-3.5 max-w-2xl">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="px-3.5 py-1 rounded-full bg-[#0B1F3A] text-white text-[11px] font-extrabold uppercase tracking-wider">{{ $universalCustom->name }}</span>
                            <span class="text-xs font-extrabold text-[#F4511E]">USD: {{ $universalCustom->formatted_usd }} &bull; INR: {{ $universalCustom->formatted_inr }}</span>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] leading-snug">{{ $universalCustom->description }}</h3>
                        @if(!empty($universalCustom->features) && is_array($universalCustom->features))
                            <div class="flex flex-wrap gap-x-6 gap-y-2 text-xs sm:text-sm font-semibold text-[#667085] pt-1">
                                @foreach($universalCustom->features as $cf)
                                    <span class="inline-flex items-center gap-2"><span class="text-[#F4511E] font-extrabold">&check;</span>{{ $cf }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <a href="{{ $universalCustom->cta_url ?: route('pricing.quote') }}"
                       class="px-8 py-4 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition shrink-0">
                        {{ $universalCustom->cta_text ?: 'Request Custom Quote' }} &rarr;
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- 4. ALL 20 INDIVIDUAL SERVICE PRICING DIRECTORY --}}
    <section class="py-20 sm:py-24 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">ALL 20 INDIVIDUAL SERVICES</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0B1F3A]">Explore Pricing for <span class="text-[#F4511E]">Every Service</span></h2>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">Explore transparent starting prices, package features and engagement options for each of our technology and digital services.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($serviceMap as $slug => $meta)
                    @php
                        $srv = $servicesBySlug->get($slug);
                        $imgRel = $srv?->imageMedia?->path ?? $srv?->featured_image;
                        $imgUrl = $imgRel ? asset('storage/' . ltrim($imgRel, '/')) : $heroImgUrl;
                        $tags = $serviceTags[$slug] ?? [$meta['group_label']];
                    @endphp
                    <div class="group rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] overflow-hidden flex flex-col justify-between hover:bg-white hover:shadow-xl hover:border-[#F4511E]/35 transition duration-300">
                        <div>
                            <div class="aspect-[16/10] bg-[#0B1F3A] overflow-hidden">
                                <img src="{{ $imgUrl }}"
                                     alt="{{ $meta['label'] }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-5 space-y-2.5">
                                <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-[#F4511E]">{{ $meta['group_label'] }}</span>
                                <h3 class="text-base font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition leading-snug">{{ $meta['label'] }}</h3>
                                <p class="text-xs text-[#667085] line-clamp-3 leading-relaxed">
                                    {{ $srv?->short_description ?: ('Explore Starter, Professional, and Enterprise packages for ' . $meta['label'] . '.') }}
                                </p>
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach($tags as $tag)
                                        <span class="px-2 py-0.5 rounded-full bg-white border border-[#E8ECF3] text-[10px] font-bold text-[#0B1F3A]">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="px-5 pb-5 pt-2">
                            <a href="{{ route('pricing.service', $slug) }}"
                               class="inline-flex items-center justify-center gap-1.5 w-full py-2.5 px-4 rounded-full bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold transition">
                                <span>Explore Service Pricing</span><span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. FLEXIBLE ENGAGEMENT MODELS --}}
    <section class="py-20 sm:py-24 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">COLLABORATION OPTIONS</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0B1F3A]">Flexible <span class="text-[#F4511E]">Engagement Models</span></h2>
                    <p class="text-sm sm:text-base text-[#667085]">Choose the delivery and billing structure that aligns best with your project scope and roadmap.</p>
                </div>
                <a href="{{ route('pricing.engagement') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs sm:text-sm font-bold transition shrink-0">
                    <span>Explore Engagement Models</span><span>&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                @foreach([
                    ['title' => 'Fixed-Price Project', 'desc' => 'Defined scope, deliverables & milestone schedule.'],
                    ['title' => 'Dedicated Development Team', 'desc' => 'Ongoing engineering capacity & reporting.'],
                    ['title' => 'Discovery & Architecture Sprint', 'desc' => 'Technical planning before full build.'],
                    ['title' => 'Milestone-Based Development', 'desc' => 'Phased delivery with milestone approvals.'],
                    ['title' => 'Ongoing Support & Retainer', 'desc' => 'Continuous maintenance & enhancements.'],
                ] as $em)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 sm:p-7 space-y-2.5 hover:bg-white hover:shadow-md transition">
                        <h3 class="text-base font-extrabold text-[#0B1F3A] leading-snug">{{ $em['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">{{ $em['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. FINAL CTA SECTION --}}
    <x-cta-banner
        heading="Have a Project That Needs a"
        highlight="Custom Approach?"
        description="Tell us about your business goals, technical requirements and expected outcomes. Our team will prepare a tailored project proposal."
        buttonText="Request Custom Quote"
        :buttonUrl="route('pricing.quote')"
    />
</x-app-layout>
