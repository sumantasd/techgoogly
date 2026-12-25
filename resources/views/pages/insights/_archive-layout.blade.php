@php
    $baseUrl = rtrim(config('app.url'), '/');
    $canonicalUrl = $baseUrl . '/' . ltrim(request()->path(), '/');
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                '@id' => $canonicalUrl . '#webpage',
                'url' => $canonicalUrl,
                'name' => $seo['title'] ?? $pageTitle,
                'description' => $seo['description'] ?? $pageSubtitle,
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $canonicalUrl . '#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => route('insights.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $breadcrumbLabel, 'item' => $canonicalUrl],
                ],
            ],
        ],
    ];
@endphp

<x-slot:title>{{ $seo['title'] ?? $pageTitle }}</x-slot:title>
<x-slot:metaDescription>{{ $seo['description'] ?? $pageSubtitle }}</x-slot:metaDescription>
<x-slot:canonical>{{ $canonicalUrl }}</x-slot:canonical>

@push('schema')
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

{{-- ARCHIVE HERO --}}
<section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-14 sm:pt-16 sm:pb-18 border-b border-[#E8ECF3]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
            <a href="{{ route('home') }}" class="hover:text-[#F4511E]">Home</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('insights.index') }}" class="hover:text-[#F4511E]">Insights</a>
            <span class="text-slate-300">/</span>
            <span class="text-[#0B1F3A] font-bold">{{ $breadcrumbLabel }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <div class="lg:col-span-7 space-y-4">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                    <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">{{ $eyebrow }}</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                    {{ $headingPrefix }} <span class="text-[#F4511E]">{{ $headingHighlight }}</span>
                </h1>
                <p class="text-base sm:text-lg text-[#667085] leading-relaxed max-w-2xl">
                    {{ $pageSubtitle }}
                </p>
            </div>

            <div class="lg:col-span-5">
                <form action="{{ url()->current() }}" method="GET" class="flex items-center gap-2 bg-white p-1.5 rounded-2xl border border-[#E8ECF3] shadow-sm">
                    <input type="search"
                           name="q"
                           value="{{ $search ?? '' }}"
                           placeholder="Search articles..."
                           aria-label="Search articles"
                           class="w-full px-3.5 py-2.5 text-sm text-[#0B1F3A] bg-transparent focus:outline-none">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold transition shrink-0">
                        Search
                    </button>
                </form>
            </div>
        </div>

        {{-- Category Filter Pills --}}
        <div class="flex flex-wrap items-center gap-2.5 pt-2">
            <a href="{{ route('insights.index') }}"
               class="px-4 py-2 rounded-full text-xs font-bold border border-[#E8ECF3] bg-white text-[#0B1F3A] hover:border-[#F4511E] hover:text-[#F4511E] transition">
                All Insights
            </a>
            <a href="{{ route('insights.technology') }}"
               class="px-4 py-2 rounded-full text-xs font-bold border transition {{ ($activeCategory?->slug ?? '') === 'technology-ai-insights' ? 'bg-[#F4511E] border-[#F4511E] text-white shadow-sm' : 'bg-white border-[#E8ECF3] text-[#0B1F3A] hover:border-[#F4511E] hover:text-[#F4511E]' }}">
                Technology &amp; AI Insights
            </a>
            <a href="{{ route('insights.engineering') }}"
               class="px-4 py-2 rounded-full text-xs font-bold border transition {{ ($activeCategory?->slug ?? '') === 'engineering-development' ? 'bg-[#F4511E] border-[#F4511E] text-white shadow-sm' : 'bg-white border-[#E8ECF3] text-[#0B1F3A] hover:border-[#F4511E] hover:text-[#F4511E]' }}">
                Engineering &amp; Development
            </a>
            <a href="{{ route('insights.category', 'business-digital-growth') }}"
               class="px-4 py-2 rounded-full text-xs font-bold border transition {{ ($activeCategory?->slug ?? '') === 'business-digital-growth' ? 'bg-[#F4511E] border-[#F4511E] text-white shadow-sm' : 'bg-white border-[#E8ECF3] text-[#0B1F3A] hover:border-[#F4511E] hover:text-[#F4511E]' }}">
                Business &amp; Digital Growth
            </a>
        </div>
    </div>
</section>

{{-- FEATURED ARTICLE --}}
@if(!empty($featuredPost) && empty($search))
    <section class="py-12 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('insights.show', $featuredPost->slug) }}"
               class="group grid grid-cols-1 lg:grid-cols-12 gap-8 items-center rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 sm:p-8 hover:bg-white hover:shadow-xl transition duration-300">
                <div class="lg:col-span-6 aspect-[16/10] rounded-2xl overflow-hidden bg-[#0B1F3A]">
                    @if($featuredPost->featured_image_url)
                        <img src="{{ $featuredPost->featured_image_url }}" alt="{{ $featuredPost->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                </div>
                <div class="lg:col-span-6 space-y-4">
                    <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
                        <span class="px-3 py-1 rounded-full bg-[#F4511E] text-white uppercase tracking-wider text-[10px]">Featured</span>
                        <span class="text-[#F4511E]">{{ $featuredPost->category->name ?? $breadcrumbLabel }}</span>
                        @if($featuredPost->reading_time)
                            <span class="text-[#667085]">&bull; {{ $featuredPost->reading_time }}</span>
                        @endif
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition leading-tight">
                        {{ $featuredPost->title }}
                    </h2>
                    @if($featuredPost->excerpt)
                        <p class="text-sm sm:text-base text-[#667085] leading-relaxed">{{ $featuredPost->excerpt }}</p>
                    @endif
                    <div class="flex items-center justify-between pt-2 text-xs">
                        <span class="text-[#667085] font-semibold">
                            @if($featuredPost->author) By {{ $featuredPost->author }} &bull; @endif
                            {{ $featuredPost->published_at?->format('M d, Y') }}
                        </span>
                        <span class="font-bold text-[#F4511E]">Read Full Article &rarr;</span>
                    </div>
                </div>
            </a>
        </div>
    </section>
@endif

{{-- ARTICLES GRID --}}
<section class="py-16 bg-white border-b border-[#E8ECF3]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        @if(!empty($search))
            <div class="flex items-center justify-between gap-4">
                <p class="text-sm text-[#667085]">Showing results for <strong class="text-[#0B1F3A]">"{{ $search }}"</strong> ({{ $posts->total() }})</p>
                <a href="{{ url()->current() }}" class="text-xs font-bold text-[#F4511E] hover:underline">Clear filter</a>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($posts as $post)
                @include('pages.insights._article-card', ['post' => $post])
            @empty
                <div class="col-span-full rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-10 text-center space-y-3">
                    <h3 class="text-lg font-extrabold text-[#0B1F3A]">Articles Coming Soon</h3>
                    <p class="text-sm text-[#667085] max-w-lg mx-auto">New articles for {{ $breadcrumbLabel }} are managed in the Blog CMS and will appear here as soon as they are published.</p>
                </div>
            @endforelse
        </div>

        <div>{{ $posts->links() }}</div>
    </div>
</section>

{{-- RELATED SERVICES --}}
@if(!empty($relatedServices))
    <section class="py-14 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div class="space-y-1">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">RELATED CAPABILITIES</span>
                    <h2 class="text-2xl font-extrabold text-[#0B1F3A]">Explore Related Services</h2>
                </div>
                <a href="{{ route('services.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All Services &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($relatedServices as $rs)
                    <a href="{{ route('services.show', $rs['slug']) }}" class="group rounded-2xl bg-white border border-[#E8ECF3] p-5 hover:border-[#F4511E]/35 hover:shadow-md transition space-y-1.5">
                        <h3 class="text-sm font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition">{{ $rs['title'] }}</h3>
                        <p class="text-xs text-[#667085]">{{ $rs['desc'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

<x-cta-banner
    heading="Have a Technology"
    highlight="Project in Mind?"
    description="Speak with our engineering and AI specialists about your software, cloud, or digital transformation goals."
    buttonText="Let's Talk"
    :buttonUrl="route('contact.index')"
/>
