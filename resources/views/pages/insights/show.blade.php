<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = route('insights.show', $post->slug);
        $canonicalUrl = $post->canonical_url ?: $pageUrl;
        $ogImgUrl = $post->og_image
            ? (\Illuminate\Support\Str::startsWith($post->og_image, ['http://', 'https://', '/']) ? $post->og_image : asset('storage/' . ltrim($post->og_image, '/')))
            : ($post->featured_image_url ?: asset('storage/uploads/cms/insights/insights-hero.webp'));

        $tocItems = [];
        $renderedContent = $post->content ?: '<p>' . e($post->excerpt) . '</p>';
        $renderedContent = preg_replace_callback('/<h2>(.*?)<\/h2>/is', function ($m) use (&$tocItems) {
            $text = trim(strip_tags($m[1]));
            $anchor = \Illuminate\Support\Str::slug($text);
            if ($anchor !== '') {
                $tocItems[] = ['id' => $anchor, 'text' => $text];
                return '<h2 id="' . e($anchor) . '" class="scroll-mt-28">' . $m[1] . '</h2>';
            }
            return $m[0];
        }, $renderedContent);

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BlogPosting',
                    '@id' => $pageUrl . '#article',
                    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $pageUrl],
                    'headline' => $post->title,
                    'description' => $post->seo_description ?: $post->excerpt,
                    'image' => $ogImgUrl ? [$ogImgUrl] : [],
                    'datePublished' => ($post->published_at ?? $post->created_at)?->toIso8601String(),
                    'dateModified' => $post->updated_at?->toIso8601String(),
                    'author' => [
                        '@type' => 'Organization',
                        'name' => $post->author ?: 'Tech Googly Engineering Team',
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'Tech Googly',
                        'url' => $baseUrl,
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $pageUrl . '#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => route('insights.index')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => $pageUrl],
                    ],
                ],
            ],
        ];
    @endphp

    <x-slot:title>{{ $post->seo_title ?: ($post->title . ' — Tech Googly Insights') }}</x-slot:title>
    <x-slot:metaDescription>{{ $post->seo_description ?: $post->excerpt }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $canonicalUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $ogImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    <article class="bg-white">
        {{-- Article Header --}}
        <header class="bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-12 sm:pt-16 sm:pb-14 border-b border-[#E8ECF3]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                    <a href="{{ route('home') }}" class="hover:text-[#F4511E]">Home</a>
                    <span class="text-slate-300">/</span>
                    <a href="{{ route('insights.index') }}" class="hover:text-[#F4511E]">Insights</a>
                    @if($post->category)
                        <span class="text-slate-300">/</span>
                        <a href="{{ route('insights.category', $post->category->slug) }}" class="hover:text-[#F4511E]">{{ $post->category->name }}</a>
                    @endif
                    <span class="text-slate-300">/</span>
                    <span class="text-[#0B1F3A] font-bold truncate max-w-[220px] sm:max-w-none">{{ $post->title }}</span>
                </nav>

                <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
                    <span class="px-3 py-1 rounded-full bg-orange-50 text-[#F4511E] uppercase tracking-wider">
                        {{ $post->category->name ?? 'Insights' }}
                    </span>
                    @if($post->reading_time)
                        <span class="text-[#667085]">{{ $post->reading_time }}</span>
                    @endif
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.14]">
                    {{ $post->title }}
                </h1>

                @if($post->excerpt)
                    <p class="text-base sm:text-lg text-[#667085] leading-relaxed">
                        {{ $post->excerpt }}
                    </p>
                @endif

                <div class="flex flex-wrap items-center gap-4 text-xs text-[#667085] pt-2 border-t border-[#E8ECF3]">
                    <span class="font-bold text-[#0B1F3A]">{{ $post->author ?: 'Tech Googly Engineering Team' }}</span>
                    <span>&bull;</span>
                    <span>Published {{ ($post->published_at ?? $post->created_at)?->format('M d, Y') }}</span>
                    @if($post->updated_at && $post->published_at && $post->updated_at->gt($post->published_at->copy()->addDay()))
                        <span>&bull;</span>
                        <span>Updated {{ $post->updated_at->format('M d, Y') }}</span>
                    @endif
                </div>
            </div>
        </header>

        {{-- Featured Image + Content --}}
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">
            @if($post->featured_image_url)
                <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-2 sm:p-3 shadow-lg">
                    <img src="{{ $post->featured_image_url }}"
                         alt="{{ $post->title }}"
                         fetchpriority="high"
                         class="w-full aspect-[16/9] rounded-2xl object-cover">
                </div>
            @endif

            @if(count($tocItems) >= 3)
                <nav aria-label="Table of Contents" class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 sm:p-6 space-y-2.5">
                    <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">In This Article</div>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1.5 text-sm">
                        @foreach($tocItems as $toc)
                            <li>
                                <a href="#{{ $toc['id'] }}" class="text-[#0B1F3A] hover:text-[#F4511E] font-semibold transition-colors inline-flex items-center gap-1.5">
                                    <span class="text-[#F4511E]">&rsaquo;</span>
                                    <span>{{ $toc['text'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <div class="prose prose-slate max-w-none prose-headings:text-[#0B1F3A] prose-headings:font-extrabold prose-a:text-[#F4511E] prose-strong:text-[#0B1F3A] text-[#334155] leading-relaxed space-y-5">
                {!! $renderedContent !!}
            </div>

            @if(!empty($post->tags) && is_array($post->tags))
                <div class="pt-6 border-t border-[#E8ECF3] flex flex-wrap items-center gap-2">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] mr-1">Topics:</span>
                    @foreach($post->tags as $tag)
                        <span class="px-3 py-1 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] text-xs font-semibold text-[#0B1F3A]">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </article>

    {{-- Related Articles --}}
    @if($relatedPosts->isNotEmpty())
        <section class="py-16 bg-[#F5F6FC] border-t border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-extrabold text-[#0B1F3A]">Related <span class="text-[#F4511E]">Insights</span></h2>
                    <a href="{{ route('insights.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All Insights &rarr;</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($relatedPosts as $rel)
                        @include('pages.insights._article-card', ['post' => $rel])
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
</x-app-layout>
