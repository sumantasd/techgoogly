@props([
    'title',
    'category',
    'description',
    'metric',
    'metricLabel',
    'tags' => [],
    'link' => '#'
])

<div class="light-card rounded-2xl overflow-hidden group flex flex-col justify-between border border-slate-200 hover:border-violet-300">

    <!-- Card Header / Visual Mockup Placeholder Container -->
    <div class="h-56 bg-slate-100 relative p-6 flex flex-col justify-between overflow-hidden border-b border-slate-200">

        <div class="flex items-center justify-between relative z-10">
            <span class="px-3 py-1 rounded-full bg-white text-xs font-bold text-violet-700 shadow-sm border border-slate-200">
                {{ $category }}
            </span>
            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-slate-700 shadow-sm group-hover:text-violet-700 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </div>
        </div>

        <!-- Metric Badge -->
        <div class="relative z-10 bg-white/90 backdrop-blur-md rounded-xl p-3 border border-slate-200 shadow-sm max-w-[200px]">
            <div class="text-2xl font-black text-violet-700 font-sans">{{ $metric }}</div>
            <div class="text-[11px] text-slate-500 font-semibold">{{ $metricLabel }}</div>
        </div>

    </div>

    <!-- Card Body -->
    <div class="p-6 space-y-4 flex-grow flex flex-col justify-between">

        <div>
            <h3 class="text-xl font-bold text-slate-900 group-hover:text-violet-700 transition">
                <a href="{{ $link }}">{{ $title }}</a>
            </h3>
            <p class="text-slate-600 text-sm mt-2 leading-relaxed line-clamp-2">
                {{ $description }}
            </p>
        </div>

        <!-- Tech tags -->
        <div class="flex flex-wrap gap-2 pt-2">
            @foreach($tags as $tag)
                <span class="px-2.5 py-1 rounded-md bg-slate-100 text-[11px] text-slate-700 font-medium border border-slate-200">
                    {{ $tag }}
                </span>
            @endforeach
        </div>

    </div>

</div>
