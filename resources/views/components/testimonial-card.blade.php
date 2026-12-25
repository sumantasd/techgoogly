@props([
    'name',
    'role',
    'company',
    'content',
    'rating' => 5
])

<div class="light-card p-8 rounded-2xl flex flex-col justify-between relative space-y-6">

    <!-- Quote Icon -->
    <div class="text-violet-200">
        <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
    </div>

    <p class="text-slate-700 text-base leading-relaxed italic">
        "{{ $content }}"
    </p>

    <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
        <div>
            <div class="font-bold text-slate-900 text-base">{{ $name }}</div>
            <div class="text-xs text-violet-700 font-semibold">{{ $role }} &bull; {{ $company }}</div>
        </div>

        <div class="flex items-center text-amber-400 text-xs">
            @for($i = 0; $i < $rating; $i++)
                ★
            @endfor
        </div>
    </div>

</div>
