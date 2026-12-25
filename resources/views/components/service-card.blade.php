@props([
    'title',
    'description',
    'link' => '#',
    'badge' => null,
    'icon' => 'code'
])

<div class="light-card p-8 rounded-2xl flex flex-col justify-between group relative overflow-hidden">

    <div class="space-y-6 relative z-10">
        <div class="flex items-center justify-between">
            <div class="w-12 h-12 rounded-xl bg-violet-50 border border-violet-100 flex items-center justify-center text-violet-700 group-hover:bg-violet-700 group-hover:text-white transition duration-300 shadow-sm">
                @if($icon === 'ai')
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                @elseif($icon === 'mobile')
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                @elseif($icon === 'cloud')
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 001-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                @elseif($icon === 'design')
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                @else
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                @endif
            </div>

            @if($badge)
                <span class="px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-700">
                    {{ $badge }}
                </span>
            @endif
        </div>

        <div>
            <h3 class="text-xl font-bold text-slate-900 group-hover:text-violet-700 transition">
                {{ $title }}
            </h3>
            <p class="text-slate-600 text-sm mt-3 leading-relaxed">
                {{ $description }}
            </p>
        </div>
    </div>

    <div class="pt-6 mt-6 border-t border-slate-100 relative z-10">
        <a href="{{ $link }}" class="inline-flex items-center gap-2 text-xs font-bold text-violet-700 group-hover:text-violet-900 transition">
            <span>Explore Solution</span>
            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </div>

</div>
