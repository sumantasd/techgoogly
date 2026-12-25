<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = route('pricing.service', $serviceSlug);
        $serviceDetailUrl = route('services.show', $serviceSlug);

        $tierDefaults = [
            'low' => ['badge' => 'LOW • STARTER / ESSENTIAL', 'defaultName' => 'Starter', 'defaultDesc' => 'Essential foundation tailored for focused launch requirements.'],
            'medium' => ['badge' => 'MEDIUM • PROFESSIONAL / GROWTH', 'defaultName' => 'Professional', 'defaultDesc' => 'Balanced engineering scope for growing businesses and integrations.'],
            'high' => ['badge' => 'HIGH • ENTERPRISE / SCALE', 'defaultName' => 'Enterprise', 'defaultDesc' => 'Comprehensive architecture, security, and scalability for ambitious teams.'],
        ];

        $offers = [];
        foreach (['low', 'medium', 'high'] as $tk) {
            $p = $tierPlans[$tk] ?? null;
            if ($p && !$p->is_custom_quote && $p->has_complete_currency) {
                $numUsd = preg_replace('/[^0-9.]/', '', (string) $p->price_usd);
                if ($numUsd !== '' && is_numeric($numUsd)) {
                    $offers[] = [
                        '@type' => 'Offer',
                        'name' => $p->name,
                        'price' => $numUsd,
                        'priceCurrency' => 'USD',
                        'url' => $pageUrl,
                    ];
                }
            }
        }

        $serviceSchema = [
            '@type' => 'Service',
            'name' => $meta['label'],
            'description' => $seo['description'] ?? '',
            'provider' => ['@type' => 'Organization', 'name' => 'Tech Googly', 'url' => $baseUrl],
            'url' => $pageUrl,
        ];
        if (!empty($offers)) {
            $serviceSchema['hasOfferCatalog'] = [
                '@type' => 'OfferCatalog',
                'name' => $meta['label'] . ' Packages',
                'itemListElement' => $offers,
            ];
        }

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                $serviceSchema,
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Pricing', 'item' => route('pricing.index')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $meta['label'] . ' Pricing', 'item' => $pageUrl],
                    ],
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? ($meta['label'] . ' Pricing | Tech Googly') }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- SERVICE PRICING HERO --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-18 border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                <a href="{{ route('home') }}" class="hover:text-[#F4511E]">Home</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('pricing.index') }}" class="hover:text-[#F4511E]">Pricing</a>
                <span class="text-slate-300">/</span>
                <span class="text-[#0B1F3A]">{{ $meta['group_label'] }}</span>
                <span class="text-slate-300">/</span>
                <span class="text-[#0B1F3A] font-bold">{{ $meta['label'] }}</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-3xl space-y-4">
                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">{{ strtoupper($meta['group_label']) }} &bull; PRICING</span>
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                        {{ $meta['label'] }} <span class="text-[#F4511E]">Pricing</span>
                    </h1>
                    <p class="text-base sm:text-lg text-[#667085] leading-relaxed">
                        {{ $service?->short_description ?: ('Compare Starter, Professional, and Enterprise ' . $meta['label'] . ' packages in USD and INR.') }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ $serviceDetailUrl }}" class="px-6 py-3 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] text-xs font-bold transition">
                        View Service Details &rarr;
                    </a>
                    <a href="{{ route('pricing.index') }}" class="px-6 py-3 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] text-[#0B1F3A] text-xs font-bold transition">
                        All Service Groups
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- LEVEL 3: THREE TIER CARDS (LOW, MEDIUM, HIGH) --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7 items-stretch">
                @foreach(['low', 'medium', 'high'] as $tierKey)
                    @php
                        $plan = $tierPlans[$tierKey] ?? null;
                        $def = $tierDefaults[$tierKey];
                        $isRecommended = $plan ? ($hasAnyFeatured ? (bool) $plan->is_featured : $tierKey === 'medium') : ($tierKey === 'medium');
                    @endphp

                    @if($plan)
                        <div class="rounded-3xl p-7 sm:p-8 flex flex-col justify-between gap-6 transition duration-300 {{ $isRecommended ? 'bg-white border-2 border-[#F4511E] shadow-xl relative' : 'bg-white border border-[#E8ECF3] shadow-xs hover:shadow-lg' }}">
                            @if($isRecommended)
                                <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-[#F4511E] text-white text-[11px] font-extrabold uppercase tracking-wider shadow-sm whitespace-nowrap">
                                    Recommended
                                </span>
                            @endif

                            <div class="space-y-4 {{ $isRecommended ? 'pt-2' : '' }}">
                                <span class="inline-block px-3 py-1 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] text-[10px] font-extrabold uppercase tracking-wider text-[#0B1F3A]">
                                    {{ $def['badge'] }}
                                </span>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-[#0B1F3A]">{{ $plan->name }}</h2>
                                @if(!empty($plan->description))
                                    <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">{{ $plan->description }}</p>
                                @endif

                                <div class="pt-4 border-t border-[#E8ECF3] space-y-1.5">
                                    <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                        <span class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">{{ $plan->formatted_usd }}</span>
                                        <span class="text-base sm:text-lg font-extrabold text-[#F4511E]">{{ $plan->formatted_inr }}</span>
                                    </div>
                                    <div class="text-xs font-bold text-[#667085] uppercase tracking-wider">
                                        {{ $plan->billing_period === 'monthly' ? 'Monthly Starting Price' : ($plan->billing_period === 'yearly' ? 'Yearly Starting Price' : 'Starting Project Price') }}
                                    </div>
                                </div>

                                @if(!empty($plan->features) && is_array($plan->features))
                                    <ul class="space-y-2.5 text-xs sm:text-sm text-[#0B1F3A] pt-2">
                                        @foreach($plan->features as $feature)
                                            <li class="flex items-start gap-2.5">
                                                <span class="text-[#F4511E] font-extrabold shrink-0 mt-0.5">&check;</span>
                                                <span>{{ $feature }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                @if(!empty($plan->included_scope) && is_array($plan->included_scope))
                                    <div class="pt-2 border-t border-[#F1F3F8] space-y-1.5">
                                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#0B1F3A]">Included Scope</div>
                                        <ul class="space-y-1 text-xs text-[#667085]">
                                            @foreach($plan->included_scope as $inc)
                                                <li>&bull; {{ $inc }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if(!empty($plan->excluded_scope) && is_array($plan->excluded_scope))
                                    <div class="pt-2 border-t border-[#F1F3F8] space-y-1.5">
                                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#667085]">Excluded Scope</div>
                                        <ul class="space-y-1 text-xs text-[#667085]">
                                            @foreach($plan->excluded_scope as $exc)
                                                <li>&bull; {{ $exc }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            @php
                                $quoteHref = route('pricing.quote', [
                                    'service' => $meta['label'],
                                    'service_slug' => $serviceSlug,
                                    'tier' => $plan->name,
                                    'usd' => $plan->formatted_usd,
                                    'inr' => $plan->formatted_inr,
                                    'source_page' => '/pricing/services/' . $serviceSlug,
                                ]);
                            @endphp
                            <a href="{{ $quoteHref }}"
                               class="w-full py-3.5 px-5 rounded-full text-center font-bold text-xs sm:text-sm transition {{ $isRecommended ? 'bg-[#F4511E] hover:bg-[#D93D0E] text-white shadow-md shadow-[#F4511E]/25' : 'bg-[#0B1F3A] hover:bg-[#F4511E] text-white' }}">
                                {{ $plan->cta_text ?: 'Request Custom Quote' }} &rarr;
                            </a>
                        </div>
                    @else
                        <div class="rounded-3xl p-7 sm:p-8 flex flex-col justify-between gap-6 transition duration-300 {{ $isRecommended ? 'bg-white border-2 border-[#F4511E] shadow-xl relative' : 'bg-white border border-[#E8ECF3] shadow-xs' }}">
                            @if($isRecommended)
                                <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-[#F4511E] text-white text-[11px] font-extrabold uppercase tracking-wider shadow-sm whitespace-nowrap">
                                    Recommended Tier
                                </span>
                            @endif

                            <div class="space-y-4 {{ $isRecommended ? 'pt-2' : '' }}">
                                <span class="inline-block px-3 py-1 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] text-[10px] font-extrabold uppercase tracking-wider text-[#0B1F3A]">
                                    {{ $def['badge'] }}
                                </span>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-[#0B1F3A]">{{ $def['defaultName'] }}</h2>
                                <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">{{ $def['defaultDesc'] }}</p>

                                <div class="pt-4 border-t border-[#E8ECF3] space-y-1">
                                    <div class="text-2xl font-extrabold text-[#0B1F3A]">Price on Request</div>
                                    <div class="text-xs font-bold text-[#667085]">USD: Price on Request &bull; INR: Price on Request</div>
                                </div>
                            </div>

                            <a href="{{ route('pricing.quote') }}"
                               class="w-full py-3.5 px-5 rounded-full text-center font-bold text-xs sm:text-sm transition {{ $isRecommended ? 'bg-[#F4511E] hover:bg-[#D93D0E] text-white shadow-md shadow-[#F4511E]/25' : 'bg-[#0B1F3A] hover:bg-[#F4511E] text-white' }}">
                                Request Custom Quote &rarr;
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>

            <p class="text-center text-xs text-[#667085] max-w-3xl mx-auto">
                Note: Listed amounts are starting package prices. Final pricing depends on project scope, integrations, complexity, and specific business requirements.
            </p>
        </div>
    </section>

    {{-- FULL-WIDTH CUSTOM QUOTE SECTION IMMEDIATELY AFTER THE THREE CARDS --}}
    <x-cta-banner
        heading="Need Something Beyond"
        highlight="Standard Packages?"
        description="Every business has unique requirements. Tell us about your project and our team will prepare a tailored proposal."
        buttonText="Request Custom Quote"
        :buttonUrl="route('pricing.quote')"
    />
</x-app-layout>
