<x-app-layout>
    <x-slot:title>{{ $seo['title'] ?? 'Insights & Journal — Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? 'Browse all published engineering guides, AI insights, and business perspectives.' }}</x-slot:metaDescription>

    <section class="relative bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-14 border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-[#F4511E]">Home</a>
                <span>/</span>
                <a href="{{ route('insights.index') }}" class="hover:text-[#F4511E]">Insights</a>
                <span>/</span>
                <span class="text-[#0B1F3A] font-bold">Journal</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-2xl space-y-3">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">TECH GOOGLY JOURNAL</span>
                    <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight">
                        All Insights &amp; <span class="text-[#F4511E]">Articles</span>
                    </h1>
                    <p class="text-sm sm:text-base text-[#667085]">
                        Practical engineering guides, AI architecture deep dives, and business transformation perspectives.
                    </p>
                </div>

                <form method="GET" action="{{ route('insights.journal') }}" class="flex flex-wrap gap-2.5 w-full lg:w-auto">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Search articles..."
                           class="w-full sm:w-64 rounded-full border border-[#E8ECF3] bg-white px-4 py-2.5 text-xs font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A]">
                    <select name="category" class="rounded-full border border-[#E8ECF3] bg-white px-4 py-2.5 text-xs font-semibold text-[#0B1F3A]">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected($activeCategory === $cat->slug)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @if($tags->isNotEmpty())
                        <select name="tag" class="rounded-full border border-[#E8ECF3] bg-white px-4 py-2.5 text-xs font-semibold text-[#0B1F3A]">
                            <option value="">All Tags</option>
                            @foreach($tags as $tg)
                                <option value="{{ $tg->slug }}" @selected($activeTag === $tg->slug)>{{ $tg->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <button type="submit" class="px-5 py-2.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs font-bold cursor-pointer">Filter</button>
                </form>
            </div>
        </div>
    </section>

    <section class="py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @if($featuredPost && $search === '' && $activeCategory === '' && $activeTag === '' && $posts->currentPage() === 1)
                <a href="{{ route('insights.show', $featuredPost->slug) }}"
                   class="group grid grid-cols-1 lg:grid-cols-12 gap-8 items-center rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 sm:p-8 hover:shadow-xl transition-all">
                    <div class="lg:col-span-6 aspect-video rounded-2xl overflow-hidden bg-slate-200">
                        @if($featuredPost->featured_image_url)
                            <img src="{{ $featuredPost->featured_image_url }}" alt="{{ $featuredPost->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @endif
                    </div>
                    <div class="lg:col-span-6 space-y-3">
                        <span class="inline-flex px-3 py-1 rounded-full bg-[#F4511E] text-white text-[11px] font-bold uppercase tracking-wider">Featured Article</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors">{{ $featuredPost->title }}</h2>
                        <p class="text-sm text-[#667085] leading-relaxed">{{ $featuredPost->excerpt }}</p>
                        <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-slate-500 pt-1">
                            <span>{{ $featuredPost->author ?: 'Tech Googly' }}</span>
                            <span>&bull;</span>
                            <span>{{ $featuredPost->published_at?->format('M d, Y') }}</span>
                            @if($featuredPost->reading_time)
                                <span>&bull;</span>
                                <span>{{ $featuredPost->reading_time }}</span>
                            @endif
                        </div>
                    </div>
                </a>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($posts as $post)
                    <a href="{{ route('insights.show', $post->slug) }}"
                       class="group rounded-3xl bg-white border border-[#E8ECF3] shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="aspect-video bg-slate-100 overflow-hidden relative">
                                @if($post->featured_image_url)
                                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                @if($post->category)
                                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 text-[#0B1F3A] text-[11px] font-bold shadow-xs">{{ $post->category->name }}</span>
                                @endif
                            </div>
                            <div class="p-6 space-y-2.5">
                                <h3 class="text-lg font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors line-clamp-2">{{ $post->title }}</h3>
                                <p class="text-sm text-[#667085] line-clamp-2">{{ $post->excerpt }}</p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 flex items-center justify-between text-xs font-semibold text-slate-500">
                            <span>{{ $post->published_at?->format('M d, Y') }}</span>
                            <span class="text-[#F4511E] font-bold">Read Article &rarr;</span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-3xl border border-[#E8ECF3] bg-[#F5F6FC] p-10 text-center text-sm text-[#667085]">
                        No published articles matched your filters.
                    </div>
                @endforelse
            </div>

            <div class="pt-4">{{ $posts->links() }}</div>
        </div>
    </section>
</x-app-layout>
