<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = route('insights.faqs');
        $faqEntities = $faqs->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f->question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => strip_tags($f->answer),
            ],
        ])->values()->all();

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'FAQPage',
                    '@id' => $pageUrl . '#webpage',
                    'url' => $pageUrl,
                    'name' => $seo['title'] ?? 'Frequently Asked Questions | Tech Googly',
                    'mainEntity' => $faqEntities,
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => route('insights.index')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => 'FAQs', 'item' => $pageUrl],
                    ],
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'FAQs | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    <x-page-hero
        eyebrow="INSIGHTS • FREQUENTLY ASKED QUESTIONS"
        title="Answers to Your"
        highlight="Common Questions"
        subtitle="Clear, transparent answers about our software engineering workflow, IP ownership, project timelines, and AI solutions."
        :breadcrumbs="[['label' => 'Insights', 'url' => route('insights.index')], ['label' => 'FAQs']]"
        primaryText="Ask Our Team"
        :primaryUrl="route('contact.index')"
    />

    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]"
             x-data="{ openId: {{ $faqs->first()?->id ?? 0 }}, query: '', activeCat: 'all' }">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="space-y-4">
                <input type="search"
                       x-model="query"
                       placeholder="Filter questions (e.g. source code, Laravel, AI, timeline)..."
                       aria-label="Filter FAQs"
                       class="w-full px-5 py-3.5 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] text-sm text-[#0B1F3A] focus:outline-none focus:border-[#F4511E]">

                @if($categories->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button"
                                @click="activeCat = 'all'"
                                :class="activeCat === 'all' ? 'bg-[#0B1F3A] text-white border-[#0B1F3A]' : 'bg-[#F5F6FC] text-[#0B1F3A] border-[#E8ECF3] hover:border-[#F4511E]'"
                                class="px-4 py-2 rounded-full text-xs font-bold border transition">
                            All Questions ({{ $faqs->count() }})
                        </button>
                        @foreach($categories as $cat)
                            <button type="button"
                                    @click="activeCat = '{{ $cat->id }}'"
                                    :class="activeCat === '{{ $cat->id }}' ? 'bg-[#F4511E] text-white border-[#F4511E]' : 'bg-[#F5F6FC] text-[#0B1F3A] border-[#E8ECF3] hover:border-[#F4511E]'"
                                    class="px-4 py-2 rounded-full text-xs font-bold border transition">
                                {{ $cat->name }} ({{ $cat->faqs->count() }})
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="space-y-3.5">
                @foreach($faqs as $faq)
                    <div x-show="(activeCat === 'all' || activeCat === '{{ $faq->faq_category_id }}') && (query.trim() === '' || @js(strtolower($faq->question . ' ' . $faq->answer)).includes(query.toLowerCase()))"
                         class="rounded-2xl bg-white border border-[#E8ECF3] shadow-xs overflow-hidden">
                        <button type="button"
                                @click="openId = (openId === {{ $faq->id }} ? null : {{ $faq->id }})"
                                :aria-expanded="openId === {{ $faq->id }} ? 'true' : 'false'"
                                class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors">
                            <div class="space-y-1">
                                @if($faq->category)
                                    <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-[#F4511E]">{{ $faq->category->name }}</span>
                                @endif
                                <div class="font-bold text-[#0B1F3A] text-sm sm:text-base">{{ $faq->question }}</div>
                            </div>
                            <span class="w-7 h-7 rounded-full bg-orange-50 text-[#F4511E] flex items-center justify-center font-bold shrink-0"
                                  x-text="openId === {{ $faq->id }} ? '−' : '+'"></span>
                        </button>
                        <div x-show="openId === {{ $faq->id }}" x-collapse class="px-6 pb-5 text-sm text-[#667085] leading-relaxed border-t border-[#F1F3F8] pt-3">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-banner
        heading="Still Have a"
        highlight="Specific Question?"
        description="Reach out to our team for project scoping, architecture advice, or engagement details."
        buttonText="Contact Us"
        :buttonUrl="route('contact.index')"
    />
</x-app-layout>
