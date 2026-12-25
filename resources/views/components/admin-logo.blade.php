@props(['class' => 'h-9 w-auto', 'dark' => false])

@php
    $logoPath = \App\Models\SiteSetting::where('group', 'general')->where('key', 'header_logo')->value('value')
        ?: 'uploads/cms/20220630-181216-3-1787769225.webp';
    $logoAlt = \App\Models\SiteSetting::where('group', 'general')->where('key', 'header_logo_alt')->value('value')
        ?: 'Tech Googly';
    $logoUrl = str_starts_with($logoPath, 'http')
        ? $logoPath
        : asset('storage/' . ltrim($logoPath, '/'));
@endphp

@if($dark)
    <span class="inline-flex items-center bg-white rounded-xl px-2.5 py-1.5 shadow-sm">
        <img src="{{ $logoUrl }}" alt="{{ $logoAlt }}" class="{{ $class }} object-contain">
    </span>
@else
    <img src="{{ $logoUrl }}" alt="{{ $logoAlt }}" class="{{ $class }} object-contain">
@endif
