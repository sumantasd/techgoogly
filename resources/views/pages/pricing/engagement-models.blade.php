<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = route('pricing.engagement');
        $engagementModels = [
            [
                'badge' => 'DEFINED DELIVERABLES',
                'title' => 'Fixed-Price Project',
                'suitable' => 'Clearly defined projects with agreed deliverables, scope, and budget.',
                'points' => ['Defined project scope', 'Agreed deliverables', 'Milestone planning', 'Agreed payment schedule', 'Project completion and handover'],
            ],
            [
                'badge' => 'ONGOING CAPACITY',
                'title' => 'Dedicated Development Team',
                'suitable' => 'Businesses requiring continuous engineering capacity and direct team collaboration.',
                'points' => ['Dedicated developers or engineering team', 'Defined responsibilities', 'Ongoing development', 'Regular communication', 'Progress reporting'],
            ],
            [
                'badge' => 'PLANNING & BLUEPRINT',
                'title' => 'Discovery & Architecture Sprint',
                'suitable' => 'Complex projects that require technical planning before full-scale development.',
                'points' => ['Requirement discovery', 'Technical feasibility', 'Architecture planning', 'Scope definition', 'Development roadmap'],
            ],
            [
                'badge' => 'PHASED DELIVERY',
                'title' => 'Milestone-Based Development',
                'suitable' => 'Larger initiatives delivered in structured, reviewable phases.',
                'points' => ['Project phase breakdown', 'Milestone-based deliverables', 'Progress reviews', 'Milestone approvals', 'Agreed payment stages'],
            ],
            [
                'badge' => 'CONTINUOUS CARE',
                'title' => 'Ongoing Support & Retainer',
                'suitable' => 'Businesses needing reliable post-launch technical assistance and enhancements.',
                'points' => ['Maintenance and updates', 'Technical support', 'Monitoring where included', 'Improvements and enhancements', 'Agreed recurring service scope'],
            ],
        ];

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'WebPage', '@id' => $pageUrl . '#webpage', 'url' => $pageUrl, 'name' => $seo['title'] ?? 'Engagement Models — Tech Googly', 'description' => $seo['description'] ?? ''],
                ['@type' => 'BreadcrumbList', '@id' => $pageUrl . '#breadcrumb', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Pricing', 'item' => route('pricing.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Engagement Models', 'item' => $pageUrl],
                ]],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Engagement Models | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- 1. PREMIUM HERO --}}
    <x-page-hero
        eyebrow="PRICING • ENGAGEMENT MODELS"
        title="Flexible Ways to"
        highlight="Work With Our Team"
        subtitle="Choose a collaboration model aligned with your project clarity, governance requirements, and long-term product roadmap."
        :breadcrumbs="[['label' => 'Pricing', 'url' => route('pricing.index')], ['label' => 'Engagement Models']]"
        primaryText="Request Custom Quote"
        :primaryUrl="route('pricing.quote')"
        secondaryText="Explore Pricing Models"
        :secondaryUrl="route('pricing.index')"
    />

    {{-- 2. INTRODUCTION TO OUR ENGAGEMENT PHILOSOPHY --}}
    <section class="py-14 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3">
            <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">ENGAGEMENT PHILOSOPHY</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Structured Collaboration Without Rigid Overhead</h2>
            <p class="text-sm sm:text-base text-[#667085] leading-relaxed max-w-3xl mx-auto">
                Whether you have a fixed set of requirements or an evolving SaaS and AI roadmap, our engagement models give you clear accountability, transparent deliverables, and direct communication with the engineers building your system.
            </p>
        </div>
    </section>

    {{-- 3. FIVE ENGAGEMENT MODEL CARDS --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FIVE COLLABORATION OPTIONS</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Choose Your <span class="text-[#F4511E]">Engagement Model</span></h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($engagementModels as $model)
                    <div class="rounded-3xl bg-white border border-[#E8ECF3] p-7 sm:p-8 flex flex-col justify-between gap-6 shadow-xs hover:shadow-xl hover:border-[#F4511E]/35 transition duration-300">
                        <div class="space-y-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-orange-50 text-[#F4511E] text-[10px] font-extrabold uppercase tracking-wider">{{ $model['badge'] }}</span>
                            <h3 class="text-xl font-extrabold text-[#0B1F3A]">{{ $model['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">{{ $model['suitable'] }}</p>
                            <ul class="space-y-2 pt-2 border-t border-[#F1F3F8] text-xs font-semibold text-[#0B1F3A]">
                                @foreach($model['points'] as $pt)
                                    <li class="flex items-start gap-2"><span class="text-[#F4511E] font-extrabold">&check;</span><span>{{ $pt }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                        <a href="{{ route('pricing.quote') }}" class="inline-flex items-center justify-center gap-2 py-3 px-5 rounded-full bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold transition">
                            <span>Discuss This Model</span><span>&rarr;</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. HOW ENGAGEMENT WORKS --}}
    <section class="py-16 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="space-y-1.5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">GETTING STARTED</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">How Engagement <span class="text-[#F4511E]">Works</span></h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach([
                    ['num' => '01', 'title' => 'Requirement Review', 'desc' => 'Share your business objectives, target users, and functional priorities.'],
                    ['num' => '02', 'title' => 'Model & Scope Alignment', 'desc' => 'Select the right engagement structure and document clear deliverables.'],
                    ['num' => '03', 'title' => 'Execution & Reviews', 'desc' => 'Iterative development with regular demos, testing, and feedback loops.'],
                    ['num' => '04', 'title' => 'Handover & Continuity', 'desc' => 'Clean deployment, source code ownership, and optional ongoing support.'],
                ] as $step)
                    <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#0B1F3A] text-white text-[10px] font-extrabold">{{ $step['num'] }}</span>
                        <h3 class="text-sm font-extrabold text-[#0B1F3A]">{{ $step['title'] }}</h3>
                        <p class="text-xs text-[#667085] leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5, 6 & 7. COMMUNICATION, WORKFLOW & BILLING APPROACH --}}
    <section class="py-16 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-3xl bg-white border border-[#E8ECF3] p-7 space-y-3 shadow-xs">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">COMMUNICATION</span>
                <h2 class="text-lg font-extrabold text-[#0B1F3A]">Project Communication &amp; Reporting</h2>
                <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">Scheduled check-ins, shared progress summaries, and direct channels with project leads keep stakeholders aligned without unnecessary meetings.</p>
            </div>
            <div class="rounded-3xl bg-white border border-[#E8ECF3] p-7 space-y-3 shadow-xs">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">WORKFLOW</span>
                <h2 class="text-lg font-extrabold text-[#0B1F3A]">Development Workflow</h2>
                <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">Version-controlled repositories, staging previews for client verification, and structured QA before production releases.</p>
            </div>
            <div class="rounded-3xl bg-white border border-[#E8ECF3] p-7 space-y-3 shadow-xs">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">BILLING</span>
                <h2 class="text-lg font-extrabold text-[#0B1F3A]">Payment &amp; Billing Approach</h2>
                <p class="text-xs sm:text-sm text-[#667085] leading-relaxed">Clear invoicing in your agreed currency (USD or INR), structured around milestone approvals or monthly retainer cycles with zero hidden charges.</p>
            </div>
        </div>
    </section>

    {{-- 8. FAQS --}}
    @if($faqs->isNotEmpty())
        <section class="py-16 bg-white border-b border-[#E8ECF3]" x-data="{ openId: {{ $faqs->first()->id }} }">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Engagement <span class="text-[#F4511E]">FAQs</span></h2>
                    <a href="{{ route('insights.faqs') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All FAQs &rarr;</a>
                </div>
                <div class="space-y-3">
                    @foreach($faqs as $faq)
                        <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] overflow-hidden">
                            <button type="button" @click="openId = openId === {{ $faq->id }} ? null : {{ $faq->id }}" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-bold text-sm text-[#0B1F3A]">
                                <span>{{ $faq->question }}</span>
                                <span class="text-[#F4511E]" x-text="openId === {{ $faq->id }} ? '−' : '+'"></span>
                            </button>
                            <div x-show="openId === {{ $faq->id }}" x-collapse class="px-6 pb-4 pt-2 text-xs sm:text-sm text-[#667085] bg-white border-t border-[#E8ECF3]">{{ $faq->answer }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 9. FINAL CUSTOM QUOTE CTA --}}
    <x-cta-banner
        heading="Ready to Choose Your"
        highlight="Engagement Model?"
        description="Share your goals and our team will recommend the clearest structure for your project."
        buttonText="Request Custom Quote"
        :buttonUrl="route('pricing.quote')"
    />
</x-app-layout>
