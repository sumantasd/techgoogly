<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/contact';
        $contactEmail = \App\Models\SiteSetting::get('contact_email', config('brand.contact.email', 'info@techgoogly.com'));
        $contactPhone = \App\Models\SiteSetting::get('contact_phone', config('brand.contact.phone', '+91 6295710238'));

        $contactFaqs = collect([
            (object)[
                'question' => 'How quickly will Tech Googly respond to my project enquiry?',
                'answer' => 'Our engineering leads review every enquiry directly and respond within 24 business hours with clarifying questions or a proposed discovery call slot.',
            ],
            (object)[
                'question' => 'Can we sign an NDA before sharing sensitive business requirements?',
                'answer' => 'Yes. Mutual Non-Disclosure Agreements (NDAs) are available on request before any architectural documents or proprietary workflows are shared.',
            ],
            (object)[
                'question' => 'Do you work with international clients outside West Bengal and India?',
                'answer' => 'Yes. Alongside our primary engineering hub in Ranaghat (West Bengal) and Bengaluru, we serve clients across the UAE, UK, Australia, and North America.',
            ],
        ])->merge($faqs ?? collect())->take(5);

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => $baseUrl . '/#organization',
                    'name' => 'Tech Googly',
                    'url' => $baseUrl,
                    'email' => $contactEmail,
                    'telephone' => $contactPhone,
                ],
                [
                    '@type' => 'ContactPage',
                    '@id' => $pageUrl . '#webpage',
                    'url' => $pageUrl,
                    'name' => $seo['title'] ?? 'Contact Us | Tech Googly',
                    'description' => $seo['description'] ?? '',
                    'inLanguage' => 'en',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Company', 'item' => route('company.about')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Contact', 'item' => $pageUrl],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => $pageUrl . '#faq',
                    'mainEntity' => $contactFaqs->map(fn ($f) => [
                        '@type' => 'Question',
                        'name' => $f->question,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
                    ])->values()->toArray(),
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Contact Us — Global Offices & Project Enquiry | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? 'Connect with Tech Googly across our primary office in Ranaghat (West Bengal) and international locations in Bengaluru, Dubai, London, and Sydney.' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- 1. PREMIUM CONTACT HERO --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-14 sm:pt-16 sm:pb-16 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/8 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-6">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('company.about') }}" class="hover:text-[#F4511E] transition-colors">Company</a>
                <span class="text-slate-300">/</span>
                <span class="text-[#0B1F3A] font-bold">Contact</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                <div class="lg:col-span-8 space-y-4">
                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">
                            GLOBAL OFFICES &bull; CONTACT US
                        </span>
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                        Let’s Engineer Something <span class="text-[#F4511E]">Exceptional Together</span>
                    </h1>
                    <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-2xl">
                        Share your software, AI, or digital transformation requirements below. Our senior engineering architects review every enquiry and respond within 24 hours.
                    </p>
                </div>

                <div class="lg:col-span-4 grid grid-cols-3 gap-2.5">
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-3.5 text-center shadow-xs">
                        <div class="text-base sm:text-lg font-extrabold text-[#F4511E]">&lt; 24h</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#667085]">Response SLA</div>
                    </div>
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-3.5 text-center shadow-xs">
                        <div class="text-base sm:text-lg font-extrabold text-[#0B1F3A]">{{ $offices->count() }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#667085]">Global Offices</div>
                    </div>
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] p-3.5 text-center shadow-xs">
                        <div class="text-base sm:text-lg font-extrabold text-[#0B1F3A]">NDA</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#667085]">Upon Request</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. CONTACT ENQUIRY FORM & CONTACT DETAILS --}}
    <section class="py-14 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            {{-- Form Card --}}
            <div class="lg:col-span-8 rounded-3xl bg-white border border-[#E8ECF3] p-6 sm:p-10 shadow-xl">
                <div class="space-y-1.5 pb-6 mb-6 border-b border-[#E8ECF3]">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">PROJECT ENQUIRY</span>
                    <h2 class="text-2xl font-extrabold text-[#0B1F3A]">Tell Us About Your Project</h2>
                </div>

                @if(session('enquiry_success'))
                    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                        {{ session('enquiry_success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="source" value="contact_page">
                    {{-- Honeypot spam protection --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-2">Full Name *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Rajesh Sharma"
                                   class="w-full bg-[#F5F6FC] border border-[#E8ECF3] rounded-xl px-4 py-3 text-sm text-[#0B1F3A] placeholder-slate-400 focus:outline-none focus:border-[#F4511E] transition">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-2">Business Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="name@company.com"
                                   class="w-full bg-[#F5F6FC] border border-[#E8ECF3] rounded-xl px-4 py-3 text-sm text-[#0B1F3A] placeholder-slate-400 focus:outline-none focus:border-[#F4511E] transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="phone" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-2">Phone Number</label>
                            <div class="flex gap-2">
                                <select name="country_code" aria-label="Country Code"
                                        class="w-28 shrink-0 bg-[#F5F6FC] border border-[#E8ECF3] rounded-xl px-2.5 py-3 text-xs font-bold text-[#0B1F3A] focus:outline-none focus:border-[#F4511E] transition">
                                    <option value="+91" @selected(old('country_code', '+91') === '+91')>+91 IN</option>
                                    <option value="+971" @selected(old('country_code') === '+971')>+971 AE</option>
                                    <option value="+44" @selected(old('country_code') === '+44')>+44 UK</option>
                                    <option value="+61" @selected(old('country_code') === '+61')>+61 AU</option>
                                    <option value="+1" @selected(old('country_code') === '+1')>+1 US</option>
                                </select>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="90460 04020"
                                       class="w-full bg-[#F5F6FC] border border-[#E8ECF3] rounded-xl px-4 py-3 text-sm text-[#0B1F3A] placeholder-slate-400 focus:outline-none focus:border-[#F4511E] transition">
                            </div>
                        </div>

                        <div>
                            <label for="company" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-2">Company Name</label>
                            <input type="text" id="company" name="company" value="{{ old('company') }}" placeholder="e.g. Acme Global Pvt. Ltd."
                                   class="w-full bg-[#F5F6FC] border border-[#E8ECF3] rounded-xl px-4 py-3 text-sm text-[#0B1F3A] placeholder-slate-400 focus:outline-none focus:border-[#F4511E] transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="service_interest" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-2">Service Required</label>
                            <select id="service_interest" name="service_interest"
                                    class="w-full bg-[#F5F6FC] border border-[#E8ECF3] rounded-xl px-4 py-3 text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E] transition">
                                @foreach(($services ?? collect()) as $svc)
                                    <option value="{{ $svc->title }}" @selected(old('service_interest') === $svc->title)>{{ $svc->title }}</option>
                                @endforeach
                                @if(empty($services) || $services->isEmpty())
                                    <option>Website Development</option>
                                    <option>Mobile App Development</option>
                                    <option>Custom Software Engineering</option>
                                    <option>AI Development &amp; Automation</option>
                                    <option>CRM / ERP Development</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label for="estimated_budget" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-2">Estimated Budget</label>
                            <select id="estimated_budget" name="estimated_budget"
                                    class="w-full bg-[#F5F6FC] border border-[#E8ECF3] rounded-xl px-4 py-3 text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E] transition">
                                <option value="Under $5,000">Under $5,000 / ₹4L</option>
                                <option value="$5,000 – $15,000">$5,000 – $15,000</option>
                                <option value="$15,000 – $35,000">$15,000 – $35,000</option>
                                <option value="$35,000+">$35,000+ Enterprise</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-2">Project Description *</label>
                        <textarea id="message" name="message" rows="4" required placeholder="Briefly describe your goals, required features, integrations, and timeline..."
                                  class="w-full bg-[#F5F6FC] border border-[#E8ECF3] rounded-xl px-4 py-3 text-sm text-[#0B1F3A] placeholder-slate-400 focus:outline-none focus:border-[#F4511E] transition">{{ old('message') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-extrabold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>Submit Project Enquiry</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Contact Details Card --}}
            <div class="lg:col-span-4 rounded-3xl bg-[#0B1F3A] text-white overflow-hidden shadow-2xl border border-slate-800">
                <div class="aspect-[16/9] overflow-hidden relative">
                    <img src="{{ asset('images/techgoogly-office-team.webp') }}"
                         alt="Tech Googly engineering and architecture team"
                         class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1F3A] via-[#0B1F3A]/40 to-transparent"></div>
                    <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#F4511E] text-white text-[10px] font-extrabold uppercase tracking-wider">
                        Direct Access
                    </span>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="space-y-2">
                        <h3 class="text-xl font-extrabold leading-snug">Speak Directly With Senior Software Architects</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Your requirements are reviewed directly by our engineering leads—never routed through generic call centers.
                        </p>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-white/10 text-xs">
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-[#FF8A65] shrink-0 font-bold">@</span>
                            <div>
                                <div class="text-slate-400 font-semibold">Global Email</div>
                                <a href="mailto:{{ $contactEmail }}" class="font-bold text-white hover:text-[#FF8A65] transition">{{ $contactEmail }}</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-[#FF8A65] shrink-0 font-bold">#</span>
                            <div>
                                <div class="text-slate-400 font-semibold">Direct Line</div>
                                <a href="tel:{{ preg_replace('/[^+\d]/', '', $contactPhone) }}" class="font-bold text-white hover:text-[#FF8A65] transition">{{ $contactPhone }}</a>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-white/10">
                        <x-social-icons variant="header" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. INTERNATIONAL OFFICE LOCATIONS (EXACT VERIFIED ORDER) --}}
    <section id="global-offices" class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0B1F3A]">OUR LOCATIONS</span>
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">
                    International <span class="text-[#F4511E]">Office Locations</span>
                </h2>
                <p class="text-sm sm:text-base text-[#667085]">
                    Headquartered in Ranaghat, West Bengal, with confirmed regional offices across India, UAE, the United Kingdom, Australia, and the United States.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($offices as $office)
                    @php $isPrimary = !empty($office['is_primary']); @endphp
                    <div class="rounded-3xl p-6 sm:p-7 flex flex-col justify-between space-y-5 transition-all {{ $isPrimary ? 'bg-[#0B1F3A] text-white shadow-2xl border border-[#0B1F3A]' : 'bg-white text-[#0B1F3A] border border-[#E8ECF3] shadow-xs hover:shadow-lg' }}">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-2xl" aria-hidden="true">{{ $office['flag'] ?? '' }}</span>
                                @if($isPrimary)
                                    <span class="px-3 py-1 rounded-full bg-[#F4511E] text-white text-[10px] font-extrabold uppercase tracking-wider">
                                        Primary Office
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-[#F5F6FC] text-[#0B1F3A] text-[10px] font-extrabold uppercase tracking-wider">
                                        {{ $office['label'] ?? $office['country'] }}
                                    </span>
                                @endif
                            </div>

                            <div class="space-y-2">
                                <h3 class="text-lg font-extrabold {{ $isPrimary ? 'text-white' : 'text-[#0B1F3A]' }}">
                                    {{ $office['city'] }}
                                </h3>
                                <p class="text-xs sm:text-sm leading-relaxed {{ $isPrimary ? 'text-slate-300' : 'text-[#667085]' }}">
                                    {{ $office['address'] }}
                                </p>
                            </div>
                        </div>

                        <div class="pt-4 border-t {{ $isPrimary ? 'border-white/10' : 'border-[#E8ECF3]' }} flex flex-wrap items-center justify-between gap-3 text-xs">
                            <a href="mailto:{{ $office['email'] ?? $contactEmail }}" class="font-bold {{ $isPrimary ? 'text-[#FF8A65] hover:text-white' : 'text-[#0B1F3A] hover:text-[#F4511E]' }} transition">
                                {{ $office['email'] ?? $contactEmail }}
                            </a>
                            @if(!empty($office['map_url']))
                                <a href="{{ $office['map_url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1 font-extrabold {{ $isPrimary ? 'text-white hover:text-[#FF8A65]' : 'text-[#F4511E] hover:underline' }} transition">
                                    <span>Directions</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. PROJECT CONSULTATION CTA --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-br from-[#0B1F3A] via-[#13294B] to-[#1E1B4B] text-white p-8 sm:p-12 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 shadow-2xl">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#FF8A65]">PROJECT CONSULTATION</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold">Need a Detailed Scope &amp; Budget Proposal?</h2>
                    <p class="text-sm text-slate-300">Explore our transparent engagement models or request a custom engineering quote tailored to your roadmap.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('pricing.quote') }}" class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-xs sm:text-sm transition">
                        Request Custom Quote &rarr;
                    </a>
                    <a href="{{ route('services.index') }}" class="px-6 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs sm:text-sm transition">
                        Explore Services
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. CONTACT-RELATED FAQS --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC]" x-data="{ openFaq: 0 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Common <span class="text-[#F4511E]">Questions</span></h2>
            </div>

            <div class="space-y-3">
                @foreach($contactFaqs as $idx => $faq)
                    <div class="rounded-2xl bg-white border border-[#E8ECF3] overflow-hidden">
                        <button type="button"
                                @click="openFaq = (openFaq === {{ $idx }} ? -1 : {{ $idx }})"
                                class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-extrabold text-sm sm:text-base text-[#0B1F3A]">
                            <span>{{ $faq->question }}</span>
                            <span class="text-[#F4511E] text-lg shrink-0" x-text="openFaq === {{ $idx }} ? '−' : '+'">+</span>
                        </button>
                        <div x-show="openFaq === {{ $idx }}" x-collapse class="px-6 pb-5 text-xs sm:text-sm text-[#667085] leading-relaxed">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
