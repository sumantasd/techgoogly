@props([
    'title' => 'Nothing here yet',
    'message' => 'Records will appear here once available.',
])

<div class="bg-white rounded-2xl border border-[#E8ECF3] p-8 sm:p-10 text-center space-y-2 shadow-xs">
    <div class="w-11 h-11 rounded-2xl bg-[#F5F6FC] text-slate-400 flex items-center justify-center mx-auto">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
        </svg>
    </div>
    <div class="text-sm font-extrabold text-[#0B1F3A]">{{ $title }}</div>
    <p class="text-xs text-slate-500 max-w-md mx-auto">{{ $message }}</p>
    @if(isset($action))
        <div class="pt-2">{{ $action }}</div>
    @endif
</div>
