@props([
    'eyebrow' => 'Client Portal',
    'title',
    'subtitle' => null,
])

<div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="min-w-0">
        <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">{{ $eyebrow }}</div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#0B1F3A] tracking-tight mt-0.5 truncate">{{ $title }}</h1>
        @if($subtitle)
            <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ $subtitle }}</p>
        @endif
    </div>
    @if(isset($actions))
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{ $actions }}
        </div>
    @endif
</div>
