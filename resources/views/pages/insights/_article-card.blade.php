<a href="{{ route('insights.show', $post->slug) }}"
   class="group rounded-3xl bg-white border border-[#E8ECF3] shadow-xs hover:shadow-xl hover:border-[#F4511E]/35 hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between">
    <div>
        <div class="aspect-video bg-[#0B1F3A] overflow-hidden relative">
            @if(!empty($post->featured_image_url))
                <img src="{{ $post->featured_image_url }}"
                     alt="{{ $post->title }}"
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            @else
                <div class="w-full h-full bg-gradient-to-br from-[#0B1F3A] to-[#1D3B6C] flex items-center justify-center text-white/75 font-bold text-xs tracking-wider">
                    TECH GOOGLY INSIGHTS
                </div>
            @endif
        </div>
        <div class="p-6 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-bold">
                <span class="px-2.5 py-0.5 rounded-full bg-orange-50 text-[#F4511E] uppercase tracking-wider">
                    {{ $post->category->name ?? 'Insights' }}
                </span>
                @if(!empty($post->reading_time))
                    <span class="text-[#667085] font-semibold">{{ $post->reading_time }}</span>
                @endif
            </div>
            <h3 class="text-lg font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E] transition-colors leading-snug">
                {{ $post->title }}
            </h3>
            @if(!empty($post->excerpt))
                <p class="text-sm text-[#667085] line-clamp-3 leading-relaxed">{{ $post->excerpt }}</p>
            @endif
        </div>
    </div>
    <div class="px-6 pb-6 pt-3 border-t border-[#F1F3F8] flex items-center justify-between gap-2 text-xs">
        <span class="text-[#667085] font-medium">
            {{ $post->published_at?->format('M d, Y') ?? $post->created_at?->format('M d, Y') }}
        </span>
        <span class="inline-flex items-center gap-1 font-bold text-[#F4511E]">
            <span>Read Article</span>
            <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
        </span>
    </div>
</a>
