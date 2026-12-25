<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = route('insights.index');
        $heroImgUrl = asset('storage/uploads/cms/insights/insights-hero.webp');

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    '@id' => $pageUrl . '#webpage',
                    'url' => $pageUrl,
                    'name' => $seo['title'] ?? 'Insights & Journal — Tech Googly',
                    'description' => $seo['description'] ?? '',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => $pageUrl],
                    ],
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Insights & Journal — Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- SECTION A: HERO --}}
    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3] overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/6 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-[#667085]">
                        <a href="{{ route('home') }}" class="hover:text-[#F4511E]">Home</a>
                        <span class="text-slate-300">/</span>
                        <span class="text-[#0B1F3A] font-bold">Insights</span>
                    </nav>

                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">INSIGHTS &amp; JOURNAL</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                        Insights, Ideas &amp; Knowledge for a <span class="text-[#F4511E]">Digital Future</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-2xl">
                        Explore practical technology insights, engineering knowledge and business perspectives to make smarter digital decisions.
                    </p>

                    <form action="{{ route('insights.index') }}" method="GET" class="flex items-center gap-2 max-w-xl bg-white p-1.5 rounded-2xl border border-[#E8ECF3] shadow-sm">
                        <input type="search"
                               name="q"
                               value="{{ $search ?? '' }}"
                               placeholder="Search articles on AI, Laravel, cloud, automation..."
                               aria-label="Search insights articles"
                               class="w-full px-4 py-2.5 text-sm text-[#0B1F3A] bg-transparent focus:outline-none">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold transition shrink-0">
                            Search
                        </button>
                    </form>

                    <div class="flex flex-wrap gap-3 pt-1">
                        <a href="{{ route('insights.technology') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#0B1F3A] hover:bg-[#132C52] text-white font-bold text-xs sm:text-sm transition">
                            <span>Technology &amp; AI Insights</span><span>&rarr;</span>
                        </a>
                        <a href="{{ route('insights.engineering') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-xs sm:text-sm transition">
                            <span>Engineering &amp; Development</span><span>&rarr;</span>
                        </a>
                    </div>
                </div>

                {{-- Featured Article Card --}}
                <div class="lg:col-span-5">
                    @if($featuredPost)
                        <a href="{{ route('insights.show', $featuredPost->slug) }}" class="group block rounded-3xl bg-white border border-[#E8ECF3] shadow-xl overflow-hidden hover:shadow-2xl transition">
                            <div class="aspect-[16/10] bg-[#0B1F3A] overflow-hidden relative">
                                <img src="{{ $featuredPost->featured_image_url ?: $heroImgUrl }}"
                                     alt="{{ $featuredPost->title }}"
                                     fetchpriority="high"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-[#F4511E] text-white text-[10px] font-extrabold uppercase tracking-wider shadow-sm">
                                    Featured Article
                                </span>
                            </div>
                            <div class="p-6 space-y-2.5">
                                <div class="flex items-center justify-between text-[11px] font-bold text-[#F4511E]">
                                    <span class="uppercase tracking-wider">{{ $featuredPost->category->name ?? 'Insights' }}</span>
                                    @if($featuredPost->reading_time)
                                        <span class="text-[#667085]">{{ $featuredPost->reading_time }}</span>
                                    @endif
                                </div>
                                <h2 class="text-lg font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition leading-snug">
                                    {{ $featuredPost->title }}
                                </h2>
                                @if($featuredPost->excerpt)
                                    <p class="text-xs sm:text-sm text-[#667085] line-clamp-2">{{ $featuredPost->excerpt }}</p>
                                @endif
                            </div>
                        </a>
                    @else
                        <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-xl p-3">
                            <img src="{{ $heroImgUrl }}" alt="Tech Googly Insights &amp; Journal" fetchpriority="high" class="w-full aspect-[16/10] rounded-2xl object-cover">
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- SEARCH RESULTS (ONLY WHEN SEARCHING) --}}
    @if($searchPosts !== null)
        <section class="py-14 bg-white border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-extrabold text-[#0B1F3A]">Search Results for <span class="text-[#F4511E]">"{{ $search }}"</span></h2>
                    <a href="{{ route('insights.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">Clear Search</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @forelse($searchPosts as $post)
                        @include('pages.insights._article-card', ['post' => $post])
                    @empty
                        <div class="col-span-full rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-8 text-center text-sm text-[#667085]">
                            No published articles matched "{{ $search }}".
                        </div>
                    @endforelse
                </div>
                {{ $searchPosts->links() }}
            </div>
        </section>
    @endif

    {{-- SECTION B: TECHNOLOGY & AI INSIGHTS --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">EMERGING TECH &amp; CLOUD</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Technology &amp; <span class="text-[#F4511E]">AI Insights</span></h2>
                    <p class="text-sm sm:text-base text-[#667085]">Explore AI, emerging technologies, cloud platforms and digital innovation.</p>
                </div>
                <a href="{{ route('insights.technology') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#F5F6FC] hover:bg-[#F4511E] text-[#0B1F3A] hover:text-white border border-[#E8ECF3] font-bold text-xs sm:text-sm transition shrink-0">
                    <span>Explore Technology &amp; AI Insights</span><span>&rarr;</span>
                </a>
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach(['AI & Machine Learning', 'Generative AI & AI Agents', 'RAG & Knowledge Systems', 'Cloud Computing', 'SaaS & Digital Transformation', 'Business Automation', 'Emerging Technology Trends'] as $topic)
                    <span class="px-3 py-1.5 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] text-[11px] font-bold text-[#0B1F3A]">{{ $topic }}</span>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($techPosts as $post)
                    @include('pages.insights._article-card', ['post' => $post])
                @empty
                    <div class="col-span-full rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-8 text-center text-sm text-[#667085]">
                        Technology &amp; AI articles are managed in the Blog CMS and appear here once published.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- SECTION C: ENGINEERING & DEVELOPMENT --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">ARCHITECTURE &amp; CODE</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Engineering &amp; <span class="text-[#F4511E]">Development</span></h2>
                    <p class="text-sm sm:text-base text-[#667085]">Technical knowledge, development practices and software engineering guides.</p>
                </div>
                <a href="{{ route('insights.engineering') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white hover:bg-[#F4511E] text-[#0B1F3A] hover:text-white border border-[#E8ECF3] font-bold text-xs sm:text-sm transition shrink-0">
                    <span>Explore Engineering Articles</span><span>&rarr;</span>
                </a>
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach(['Laravel & PHP', 'Web Development', 'Mobile App Development', 'API & Backend Development', 'Database Architecture', 'Software Security', 'Performance Optimization', 'DevOps & Deployment'] as $topic)
                    <span class="px-3 py-1.5 rounded-full bg-white border border-[#E8ECF3] text-[11px] font-bold text-[#0B1F3A]">{{ $topic }}</span>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($engPosts as $post)
                    @include('pages.insights._article-card', ['post' => $post])
                @empty
                    <div class="col-span-full rounded-2xl bg-white border border-[#E8ECF3] p-8 text-center text-sm text-[#667085]">
                        Engineering &amp; Development articles are managed in the Blog CMS and appear here once published.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- SECTION D: BUSINESS & DIGITAL GROWTH --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">STRATEGY &amp; OPERATIONS</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Business &amp; <span class="text-[#F4511E]">Digital Growth</span></h2>
                    <p class="text-sm sm:text-base text-[#667085]">Discover how technology, automation and digital strategies help businesses grow.</p>
                </div>
                <a href="{{ route('insights.category', 'business-digital-growth') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#F5F6FC] hover:bg-[#F4511E] text-[#0B1F3A] hover:text-white border border-[#E8ECF3] font-bold text-xs sm:text-sm transition shrink-0">
                    <span>Explore Business Insights</span><span>&rarr;</span>
                </a>
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach(['Business Automation', 'CRM & ERP', 'E-Commerce & Retail', 'Digital Marketing & SEO', 'Industry Insights', 'Business Guides & Comparisons', 'Case Studies', 'Research & Reports'] as $topic)
                    <span class="px-3 py-1.5 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] text-[11px] font-bold text-[#0B1F3A]">{{ $topic }}</span>
                @endforeach
            </div>

            @if($bizPosts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($bizPosts as $post)
                        @include('pages.insights._article-card', ['post' => $post])
                    @endforeach
                </div>
            @else
                <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <h3 class="text-base font-extrabold text-[#0B1F3A]">Business &amp; Digital Growth Archive</h3>
                        <p class="text-sm text-[#667085]">Guides on CRM/ERP adoption, workflow automation, e-commerce scaling, and technical SEO will appear here once published in the Blog CMS.</p>
                    </div>
                    <a href="{{ route('work.case-studies') }}" class="text-xs font-bold text-[#F4511E] hover:underline shrink-0">Explore Case Studies &rarr;</a>
                </div>
            @endif
        </div>
    </section>

    {{-- SECTION E: FAQ PREVIEW --}}
    @if($previewFaqs->isNotEmpty())
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]" x-data="{ openFaq: {{ $previewFaqs->first()->id }} }">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-1.5">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FREQUENTLY ASKED QUESTIONS</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Quick Answers <span class="text-[#F4511E]">Before We Start</span></h2>
                    </div>
                    <a href="{{ route('insights.faqs') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#F4511E] hover:underline shrink-0">
                        <span>View All FAQs</span><span>&rarr;</span>
                    </a>
                </div>

                <div class="space-y-3">
                    @foreach($previewFaqs as $faq)
                        <div class="rounded-2xl bg-white border border-[#E8ECF3] shadow-xs overflow-hidden">
                            <button type="button"
                                    @click="openFaq = openFaq === {{ $faq->id }} ? null : {{ $faq->id }}"
                                    :aria-expanded="openFaq === {{ $faq->id }} ? 'true' : 'false'"
                                    class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="space-y-1">
                                    @if($faq->category)
                                        <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-[#F4511E]">{{ $faq->category->name }}</span>
                                    @endif
                                    <div class="font-bold text-[#0B1F3A] text-sm sm:text-base">{{ $faq->question }}</div>
                                </div>
                                <span class="w-7 h-7 rounded-full bg-orange-50 text-[#F4511E] flex items-center justify-center font-bold shrink-0" x-text="openFaq === {{ $faq->id }} ? '−' : '+'"></span>
                            </button>
                            <div x-show="openFaq === {{ $faq->id }}" x-collapse class="px-6 pb-5 pt-3 text-sm text-[#667085] leading-relaxed border-t border-[#F1F3F8]">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- SECTION F: PROJECT ENQUIRY CTA --}}
    <x-cta-banner
        heading="Have a Technology"
        highlight="Project in Mind?"
        description="Discuss your custom software, AI automation, web or mobile platform requirements with our engineering team."
        buttonText="Let's Talk"
        :buttonUrl="route('contact.index')"
    />
</x-app-layout>
