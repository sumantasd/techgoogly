@props([
    'pill' => 'Capabilities',
    'title' => 'Title Here',
    'subtitle' => null,
    'align' => 'center'
])

<div class="{{ $align === 'center' ? 'text-center max-w-3xl mx-auto' : 'text-left max-w-2xl' }} mb-16 space-y-4">
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-violet-50 border border-violet-200 text-xs font-bold text-violet-700 tracking-wider uppercase">
        <span class="w-1.5 h-1.5 rounded-full bg-violet-600"></span>
        <span>{{ $pill }}</span>
    </div>

    <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
        {!! $title !!}
    </h2>

    @if($subtitle)
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
            {{ $subtitle }}
        </p>
    @endif
</div>
