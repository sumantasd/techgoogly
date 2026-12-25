<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/company/partners';
        $heroImgUrl = asset('storage/uploads/cms/company/inner/partners-hero.webp');

        $officialPartners = $partners->where('relationship_type', 'Official Partner')->values();
        if ($officialPartners->isEmpty()) {
            $officialPartners = collect([
                (object)['name' => 'Meta', 'description' => 'Social advertising, conversion API & business messaging ecosystem.', 'logo_url' => asset('storage/uploads/cms/partners/meta.svg'), 'website_url' => 'https://www.meta.com/', 'is_verified' => false, 'badge_url' => null],
                (object)['name' => 'Google Ads', 'description' => 'Search, display & performance campaign attribution and conversion tracking.', 'logo_url' => asset('storage/uploads/cms/partners/google-ads.svg'), 'website_url' => 'https://ads.google.com/', 'is_verified' => false, 'badge_url' => null],
                (object)['name' => 'Zoho', 'description' => 'CRM, Books, Inventory & enterprise workflow automation integrations.', 'logo_url' => asset('storage/uploads/cms/partners/zoho.svg'), 'website_url' => 'https://www.zoho.com/', 'is_verified' => false, 'badge_url' => null],
                (object)['name' => 'AWS', 'description' => 'Scalable cloud hosting, serverless compute, S3 storage & managed databases.', 'logo_url' => asset('storage/uploads/cms/partners/aws.svg'), 'website_url' => 'https://aws.amazon.com/', 'is_verified' => false, 'badge_url' => null],
                (object)['name' => 'Razorpay', 'description' => 'UPI, cards, subscriptions & automated payment gateway webhooks.', 'logo_url' => asset('storage/uploads/cms/partners/razorpay.svg'), 'website_url' => 'https://razorpay.com/', 'is_verified' => false, 'badge_url' => null],
                (object)['name' => 'PhonePe', 'description' => 'Fast UPI intent, merchant checkout & digital payment integrations.', 'logo_url' => asset('storage/uploads/cms/partners/phonepe.svg'), 'website_url' => 'https://www.phonepe.com/', 'is_verified' => false, 'badge_url' => null],
            ]);
        }
        $cmsPaymentPartners = $partners->where('relationship_type', 'Integration Partner')->values();
        $cmsTechPartners = $partners->where('relationship_type', 'Technology Ecosystem')->values();
        $cmsMarketingPartners = $partners->where('relationship_type', 'Business Ecosystem')->where('category', 'Marketing & Communication')->values();
        $cmsBusinessPartners = $partners->where('relationship_type', 'Business Ecosystem')->where('category', '!=', 'Marketing & Communication')->values();

        $localPartnerLogos = [
            'meta' => asset('storage/uploads/cms/partners/meta.svg'),
            'google ads' => asset('storage/uploads/cms/partners/google-ads.svg'),
            'zoho' => asset('storage/uploads/cms/partners/zoho.svg'),
            'aws' => asset('storage/uploads/cms/partners/aws.svg'),
            'razorpay' => asset('storage/uploads/cms/partners/razorpay.svg'),
            'phonepe' => asset('storage/uploads/cms/partners/phonepe.svg'),
            'cashfree' => asset('storage/uploads/cms/partners/cashfree-logo.webp'),
            'payu' => asset('storage/uploads/cms/partners/payu.svg'),
            'stripe' => asset('storage/uploads/cms/partners/stripe.svg'),
            'google cloud' => asset('storage/uploads/cms/partners/google-cloud.svg'),
            'microsoft azure' => asset('storage/uploads/cms/partners/microsoft-azure.svg'),
            'cloudflare' => asset('storage/uploads/cms/partners/cloudflare.svg'),
            'digitalocean' => asset('storage/uploads/cms/partners/digitalocean.svg'),
            'laravel' => asset('storage/uploads/cms/partners/laravel.svg'),
            'wordpress' => asset('storage/uploads/cms/partners/wordpress.svg'),
            'woocommerce' => asset('storage/uploads/cms/partners/woocommerce.svg'),
            'react' => asset('storage/uploads/cms/partners/react.svg'),
            'flutter' => asset('storage/uploads/cms/partners/flutter.svg'),
            'node.js' => asset('storage/uploads/cms/partners/nodejs.svg'),
            'google analytics' => asset('storage/uploads/cms/partners/google-analytics.svg'),
            'whatsapp business platform' => asset('storage/uploads/cms/partners/whatsapp.svg'),
            'google workspace' => asset('storage/uploads/cms/partners/google-workspace.svg'),
            'microsoft 365' => asset('storage/uploads/cms/partners/microsoft-365.svg'),
            'salesforce' => asset('storage/uploads/cms/partners/salesforce.svg'),
            'hubspot' => asset('storage/uploads/cms/partners/hubspot.svg'),
            'shopify' => asset('storage/uploads/cms/partners/shopify.svg'),
        ];

        $paymentGateways = $cmsPaymentPartners->isNotEmpty()
            ? $cmsPaymentPartners
            : collect([
                (object)['name' => 'Razorpay', 'description' => 'UPI, cards, subscriptions & automated payment webhooks', 'logo_url' => null, 'website_url' => null],
                (object)['name' => 'PhonePe', 'description' => 'UPI intent & merchant checkout integrations', 'logo_url' => null, 'website_url' => null],
                (object)['name' => 'Cashfree', 'description' => 'Payment gateway, payouts & auto-reconciliation APIs', 'logo_url' => null, 'website_url' => null],
                (object)['name' => 'PayU', 'description' => 'Domestic & multi-currency online payment processing', 'logo_url' => null, 'website_url' => null],
                (object)['name' => 'Stripe', 'description' => 'Global card billing, SaaS subscriptions & webhooks', 'logo_url' => null, 'website_url' => null],
            ]);

        $techEcosystem = $cmsTechPartners->isNotEmpty()
            ? $cmsTechPartners
            : collect([
                (object)['name' => 'AWS', 'logo_url' => null],
                (object)['name' => 'Google Cloud', 'logo_url' => null],
                (object)['name' => 'Microsoft Azure', 'logo_url' => null],
                (object)['name' => 'Cloudflare', 'logo_url' => null],
                (object)['name' => 'DigitalOcean', 'logo_url' => null],
                (object)['name' => 'Laravel', 'logo_url' => null],
                (object)['name' => 'WordPress', 'logo_url' => null],
                (object)['name' => 'WooCommerce', 'logo_url' => null],
                (object)['name' => 'React', 'logo_url' => null],
                (object)['name' => 'Flutter', 'logo_url' => null],
                (object)['name' => 'Node.js', 'logo_url' => null],
            ]);

        $marketingEcosystem = $cmsMarketingPartners->isNotEmpty()
            ? $cmsMarketingPartners
            : collect([
                (object)['name' => 'Meta', 'description' => 'Ad conversion tracking & lead form integrations', 'logo_url' => null],
                (object)['name' => 'Google Ads', 'description' => 'Campaign attribution & landing page conversion events', 'logo_url' => null],
                (object)['name' => 'Google Analytics', 'description' => 'GA4 event instrumentation & funnel reporting', 'logo_url' => null],
                (object)['name' => 'WhatsApp Business Platform', 'description' => 'Automated notifications, CRM & chatbot messaging', 'logo_url' => null],
                (object)['name' => 'Google Workspace', 'description' => 'Business email, calendar & SMTP/OAuth integration', 'logo_url' => null],
                (object)['name' => 'Microsoft 365', 'description' => 'Enterprise identity, mail & productivity sync', 'logo_url' => null],
            ]);

        $businessEcosystem = $cmsBusinessPartners->isNotEmpty()
            ? $cmsBusinessPartners
            : collect([
                (object)['name' => 'Zoho', 'description' => 'CRM, Books & inventory API integrations', 'logo_url' => null],
                (object)['name' => 'Salesforce', 'description' => 'Enterprise CRM lead & pipeline synchronization', 'logo_url' => null],
                (object)['name' => 'HubSpot', 'description' => 'Marketing funnel & contact lifecycle sync', 'logo_url' => null],
                (object)['name' => 'Shopify', 'description' => 'Custom apps, order webhooks & ERP inventory sync', 'logo_url' => null],
            ]);

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'WebPage', '@id' => $pageUrl . '#webpage', 'url' => $pageUrl, 'name' => 'Partners & Technology Ecosystem — Tech Googly', 'description' => $seo['description'] ?? ''],
                ['@type' => 'BreadcrumbList', '@id' => $pageUrl . '#breadcrumb', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Company', 'item' => $baseUrl . '/company'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Partners', 'item' => $pageUrl],
                ]],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Partners & Technology Ecosystem — Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- 1. HERO SECTION --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/6 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                    <a href="{{ route('home') }}" class="hover:text-[#F4511E]">Home</a>
                    <span class="text-slate-300">/</span>
                    <a href="{{ route('company.index') }}" class="hover:text-[#F4511E]">Company</a>
                    <span class="text-slate-300">/</span>
                    <span class="text-[#0B1F3A] font-bold">Partners</span>
                </nav>
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">PARTNER &amp; INTEGRATION ECOSYSTEM</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                    Building Stronger <span class="text-[#F4511E]">Digital Partnerships</span>
                </h1>
                <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-xl">
                    Collaborating with leading technology platforms and business ecosystems to deliver connected, scalable and innovative digital solutions.
                </p>
                <div class="flex flex-wrap gap-3.5 pt-1">
                    <a href="#partner-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                        <span>Become a Partner</span><span>&rarr;</span>
                    </a>
                    <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm transition">
                        <span>Explore Capabilities</span><span>&rarr;</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                    <img src="{{ $heroImgUrl }}" alt="Business and technology partners reviewing joint strategy" width="1400" height="933" fetchpriority="high" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- 2. OFFICIAL PARTNERS (ONLY VERIFIED RECORDS DISPLAY BADGES) --}}
    <section class="py-14 sm:py-16 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">KEY PLATFORM ECOSYSTEM</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Official <span class="text-[#F4511E]">Partners</span></h2>
                    <p class="text-xs sm:text-sm text-[#667085] max-w-2xl">Core platforms we integrate and build with across advertising, cloud infrastructure, business software, and digital payments.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($officialPartners as $op)
                    @php $opLogo = $op->logo_url ?: ($localPartnerLogos[strtolower(trim($op->name))] ?? null); @endphp
                    <div class="group rounded-3xl bg-white border border-[#E8ECF3] p-6 flex flex-col justify-between gap-4 shadow-xs hover:shadow-xl hover:border-[#F4511E]/35 transition duration-300">
                        <div class="space-y-4">
                            <div class="h-12 flex items-center justify-between gap-3">
                                @if($opLogo)
                                    <div class="h-11 flex items-center">
                                        <img src="{{ $opLogo }}" alt="{{ $op->name }} logo" class="max-h-9 max-w-[140px] w-auto object-contain">
                                    </div>
                                @endif
                                @if(!empty($op->is_verified) && $op->badge_url)
                                    <img src="{{ $op->badge_url }}" alt="{{ $op->name }} Verified Badge" class="max-h-11 max-w-[60px] object-contain">
                                @endif
                            </div>
                            <div class="space-y-1.5">
                                @if(!empty($op->is_verified))
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase">Verified Partner</span>
                                @endif
                                <h3 class="text-base font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition">{{ $op->name }}</h3>
                                @if(!empty($op->description))
                                    <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">{{ $op->description }}</p>
                                @endif
                            </div>
                        </div>
                        @if(!empty($op->website_url))
                            <div class="pt-2 border-t border-[#F1F3F8]">
                                <a href="{{ $op->website_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0B1F3A] hover:text-[#F4511E] transition">
                                    <span>Official Website</span><span>&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. PAYMENT GATEWAY INTEGRATIONS --}}
    <section class="py-14 sm:py-16 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">SUPPORTED GATEWAYS</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Payment Gateway <span class="text-[#F4511E]">Integrations</span></h2>
                <p class="text-xs sm:text-sm text-[#667085]">Secure checkout, UPI, recurring billing, and webhook reconciliation supported across our custom platforms.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($paymentGateways as $pg)
                    @php $pgLogo = $pg->logo_url ?: ($localPartnerLogos[strtolower(trim($pg->name))] ?? null); @endphp
                    <div class="group rounded-2xl bg-white border border-[#E8ECF3] p-5 space-y-3 shadow-xs hover:shadow-lg hover:border-[#F4511E]/30 transition duration-300">
                        <div class="h-11 flex items-center py-0.5">
                            @if($pgLogo)
                                <img src="{{ $pgLogo }}" alt="{{ $pg->name }} logo" class="max-h-9 max-w-[140px] w-auto object-contain">
                            @endif
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-sm font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition">{{ $pg->name }}</h3>
                            @if(!empty($pg->description))
                                <p class="text-xs text-[#667085] leading-relaxed">{{ $pg->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. TECHNOLOGY ECOSYSTEM --}}
    <section class="py-14 sm:py-16 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">CLOUD &amp; ENGINEERING</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Technology <span class="text-[#F4511E]">Ecosystem</span></h2>
                <p class="text-xs sm:text-sm text-[#667085]">Cloud infrastructure, backend frameworks, commerce engines, and frontend stacks we engineer with daily.</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($techEcosystem as $tech)
                    @php $tLogo = $tech->logo_url ?: ($localPartnerLogos[strtolower(trim($tech->name))] ?? null); @endphp
                    <div class="group rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 flex flex-col items-center justify-center gap-3 text-center hover:bg-white hover:shadow-lg hover:border-[#F4511E]/30 transition duration-300">
                        <div class="h-11 flex items-center justify-center">
                            @if($tLogo)
                                <img src="{{ $tLogo }}" alt="{{ $tech->name }} logo" class="max-h-9 max-w-[96px] w-auto object-contain group-hover:scale-105 transition duration-300">
                            @endif
                        </div>
                        <span class="text-xs font-bold text-[#0B1F3A]">{{ $tech->name }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. MARKETING & COMMUNICATION + 6. BUSINESS INTEGRATION ECOSYSTEM --}}
    <section class="py-14 sm:py-16 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="space-y-6">
                <div class="space-y-1">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">GROWTH &amp; MESSAGING</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Marketing &amp; Communication <span class="text-[#F4511E]">Ecosystem</span></h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($marketingEcosystem as $mc)
                        @php $mcLogo = $mc->logo_url ?: ($localPartnerLogos[strtolower(trim($mc->name))] ?? null); @endphp
                        <div class="group rounded-2xl bg-white border border-[#E8ECF3] p-5 space-y-3 shadow-xs hover:shadow-lg hover:border-[#F4511E]/30 transition duration-300">
                            <div class="h-10 flex items-center">
                                @if($mcLogo)
                                    <img src="{{ $mcLogo }}" alt="{{ $mc->name }} logo" class="max-h-8 max-w-[120px] w-auto object-contain">
                                @endif
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-sm font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition">{{ $mc->name }}</h3>
                                @if(!empty($mc->description))
                                    <p class="text-xs text-[#667085] leading-relaxed">{{ $mc->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="space-y-1">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">CRM, COMMERCE &amp; OPS</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Business Integration <span class="text-[#F4511E]">Ecosystem</span></h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($businessEcosystem as $be)
                        @php $beLogo = $be->logo_url ?: ($localPartnerLogos[strtolower(trim($be->name))] ?? null); @endphp
                        <div class="group rounded-2xl bg-white border border-[#E8ECF3] p-5 space-y-3 shadow-xs hover:shadow-lg hover:border-[#F4511E]/30 transition duration-300">
                            <div class="h-10 flex items-center">
                                @if($beLogo)
                                    <img src="{{ $beLogo }}" alt="{{ $be->name }} logo" class="max-h-8 max-w-[120px] w-auto object-contain">
                                @endif
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-sm font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition">{{ $be->name }}</h3>
                                @if(!empty($be->description))
                                    <p class="text-xs text-[#667085] leading-relaxed">{{ $be->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 7. BECOME A PARTNER CTA & ENQUIRY FORM --}}
    <section id="partner-enquiry" class="py-16 sm:py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center space-y-3">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">PARTNER WITH US</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Let’s Build Something <span class="text-[#F4511E]">Better Together</span></h2>
                <p class="text-sm sm:text-base text-[#667085] max-w-2xl mx-auto">
                    Interested in collaborating with Tech Googly? Let’s explore opportunities to create meaningful business and technology solutions.
                </p>
            </div>

            <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 sm:p-10 shadow-lg space-y-6">
                @if(session('partner_success'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                        {{ session('partner_success') }}
                    </div>
                @endif

                <form action="{{ route('company.partners.enquire') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="hidden" aria-hidden="true"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="p_name" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Your Name *</label>
                            <input type="text" id="p_name" name="name" required class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]">
                        </div>
                        <div>
                            <label for="p_email" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Business Email *</label>
                            <input type="email" id="p_email" name="email" required class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]">
                        </div>
                        <div>
                            <label for="p_company" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Company / Agency Name *</label>
                            <input type="text" id="p_company" name="company" required class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]">
                        </div>
                        <div>
                            <label for="p_type" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Partnership Type</label>
                            <select id="p_type" name="partnership_type" class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]">
                                <option value="Agency Delivery">Agency Delivery Partner</option>
                                <option value="Technology Integration">Technology &amp; Integration Partner</option>
                                <option value="Business Consulting">Business &amp; ERP Consulting</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="p_msg" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Collaboration Details *</label>
                        <textarea id="p_msg" name="message" rows="3" required class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]"></textarea>
                    </div>
                    <button type="submit" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                        <span>Become a Partner</span><span>&rarr;</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
