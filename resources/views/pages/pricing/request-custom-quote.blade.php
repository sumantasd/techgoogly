<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = route('pricing.quote');
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'WebPage', '@id' => $pageUrl . '#webpage', 'url' => $pageUrl, 'name' => $seo['title'] ?? 'Request Custom Quote | Tech Googly', 'description' => $seo['description'] ?? ''],
                ['@type' => 'BreadcrumbList', '@id' => $pageUrl . '#breadcrumb', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Pricing', 'item' => route('pricing.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Request Custom Quote', 'item' => $pageUrl],
                ]],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Request Custom Quote | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    <x-page-hero
        eyebrow="PRICING • CUSTOM QUOTE"
        title="Request a"
        highlight="Custom Project Quote"
        subtitle="Share your goals, preferred currency (USD or INR), and scope requirements. Our engineering leads will prepare a tailored proposal."
        :breadcrumbs="[['label' => 'Pricing', 'url' => route('pricing.index')], ['label' => 'Request Custom Quote']]"
    />

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] shadow-xl p-7 sm:p-10 space-y-6">
                @if(session('enquiry_success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                        {{ session('enquiry_success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <input type="hidden" name="source" value="custom_quote">
                    <input type="hidden" name="selected_tier" value="{{ old('selected_tier', $prefill['tier'] ?? '') }}">
                    <input type="hidden" name="selected_usd" value="{{ old('selected_usd', $prefill['usd'] ?? '') }}">
                    <input type="hidden" name="selected_inr" value="{{ old('selected_inr', $prefill['inr'] ?? '') }}">
                    <input type="hidden" name="source_page" value="{{ old('source_page', $prefill['source_page'] ?? '') }}">
                    <input type="hidden" name="service_slug" value="{{ old('service_slug', $prefill['service_slug'] ?? '') }}">
                    <div class="hidden" aria-hidden="true"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>

                    @if(!empty($prefill['tier']) || !empty($prefill['service']))
                        <div class="rounded-2xl bg-white border border-[#F4511E]/30 p-4 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="space-y-0.5">
                                <div class="font-extrabold uppercase tracking-wider text-[#F4511E]">Selected Package Reference</div>
                                <div class="font-bold text-[#0B1F3A]">
                                    {{ $prefill['service'] ?? '' }}
                                    @if(!empty($prefill['tier'])) &mdash; {{ $prefill['tier'] }} Tier @endif
                                </div>
                            </div>
                            @if(!empty($prefill['usd']) || !empty($prefill['inr']))
                                <div class="font-extrabold text-[#0B1F3A]">
                                    {{ $prefill['usd'] ?? '' }} <span class="text-[#F4511E]">{{ $prefill['inr'] ?? '' }}</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="q_name" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Full Name *</label>
                            <input type="text" id="q_name" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">
                        </div>
                        <div>
                            <label for="q_email" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Business Email *</label>
                            <input type="email" id="q_email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label for="q_phone" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Phone / WhatsApp</label>
                            <input type="tel" id="q_phone" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">
                        </div>
                        <div>
                            <label for="q_company" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Company Name</label>
                            <input type="text" id="q_company" name="company" value="{{ old('company') }}" class="w-full px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">
                        </div>
                        <div>
                            <label for="q_country" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Country</label>
                            <input type="text" id="q_country" name="country" value="{{ old('country') }}" placeholder="e.g. India, USA, UK" class="w-full px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="q_service" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Service Required</label>
                            <select id="q_service" name="service_interest" class="w-full px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">
                                @foreach($services as $srv)
                                    <option value="{{ $srv->title }}" @selected(old('service_interest', $prefill['service'] ?? '') === $srv->title || ($prefill['service_slug'] ?? '') === $srv->slug)>{{ $srv->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="q_engagement" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Preferred Engagement Model</label>
                            <select id="q_engagement" name="engagement_model" class="w-full px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">
                                <option value="Fixed-Price Project" @selected(old('engagement_model') === 'Fixed-Price Project')>Fixed-Price Project</option>
                                <option value="Dedicated Development Team" @selected(old('engagement_model') === 'Dedicated Development Team')>Dedicated Development Team</option>
                                <option value="Discovery & Architecture Sprint" @selected(old('engagement_model') === 'Discovery & Architecture Sprint')>Discovery &amp; Architecture Sprint</option>
                                <option value="Milestone-Based Development" @selected(old('engagement_model') === 'Milestone-Based Development')>Milestone-Based Development</option>
                                <option value="Ongoing Support & Retainer" @selected(old('engagement_model') === 'Ongoing Support & Retainer')>Ongoing Support &amp; Retainer</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="q_currency" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Preferred Currency *</label>
                            <select id="q_currency" name="preferred_currency" required class="w-full px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">
                                <option value="USD" @selected(old('preferred_currency', 'USD') === 'USD')>USD ($)</option>
                                <option value="INR" @selected(old('preferred_currency') === 'INR')>INR (₹)</option>
                            </select>
                        </div>
                        <div>
                            <label for="q_budget" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Project Budget</label>
                            <input type="text" id="q_budget" name="estimated_budget" value="{{ old('estimated_budget') }}" placeholder="e.g. $5,000 - $10,000 or ₹2,50,000" class="w-full px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">
                        </div>
                    </div>

                    <div>
                        <label for="q_message" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Project Description *</label>
                        <textarea id="q_message" name="message" rows="5" required placeholder="Describe your key features, integrations, and target goals..." class="w-full px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">{{ old('message') }}</textarea>
                    </div>

                    <div>
                        <label for="q_attachment" class="block text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Optional Attachment (Brief / RFP, max 5MB)</label>
                        <input type="file" id="q_attachment" name="attachment" class="w-full text-xs text-[#667085] bg-white border border-[#E8ECF3] rounded-xl px-4 py-2.5">
                    </div>

                    <div class="pt-1 space-y-3">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                            <span>Submit Quote Request</span><span>&rarr;</span>
                        </button>
                        <p class="text-xs text-[#667085]">
                            Your enquiry details are kept strictly confidential and used only to prepare your project quotation.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
