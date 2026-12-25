@props([
    'type' => 'browser',
    'title' => 'app.techgoogly.com',
    'badge' => 'Active System',
    'badgeColor' => 'emerald'
])

@if($type === 'browser')
    <div class="browser-frame shadow-layered">
        <!-- Browser Chrome Header -->
        <div class="bg-slate-100/90 border-b border-slate-200 px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-rose-400"></span>
                <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
            </div>
            <div class="px-3 py-1 rounded-md bg-white border border-slate-200 text-[11px] font-mono text-slate-600 flex items-center gap-1.5 shadow-xs">
                <svg class="w-3 h-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <span>{{ $title }}</span>
            </div>
            <div class="flex items-center gap-2">
                @if($badge)
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-{{ $badgeColor }}-100 text-{{ $badgeColor }}-700 border border-{{ $badgeColor }}-200">
                        {{ $badge }}
                    </span>
                @endif
            </div>
        </div>

        <!-- Inner Content Area -->
        <div class="p-6 bg-white space-y-4">
            {{ $slot }}
        </div>
    </div>
@elseif($type === 'mobile')
    <div class="mobile-bezel max-w-[280px] mx-auto shadow-layered">
        <div class="bg-slate-900 rounded-[1.75rem] overflow-hidden border border-slate-800 p-4 text-white space-y-4">
            <!-- Mobile Bar -->
            <div class="flex justify-between items-center text-[10px] text-slate-400 font-mono">
                <span>9:41</span>
                <div class="w-16 h-3 bg-slate-800 rounded-full mx-auto"></div>
                <span>5G 100%</span>
            </div>
            <!-- Mobile Content Slot -->
            <div class="space-y-3">
                {{ $slot }}
            </div>
        </div>
    </div>
@elseif($type === 'ai-console')
    <div class="rounded-2xl bg-slate-900 text-slate-100 p-6 space-y-4 border border-slate-800 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-violet-500 animate-pulse"></span>
                <span class="text-xs font-bold font-mono tracking-wider text-violet-400 uppercase">TG AI Reasoning Engine</span>
            </div>
            <span class="text-[11px] font-mono text-slate-400">Node v12.4</span>
        </div>
        <div class="space-y-3 font-mono text-xs">
            {{ $slot }}
        </div>
    </div>
@endif
