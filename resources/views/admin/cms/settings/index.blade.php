@extends('admin.layouts.app')

@section('title', 'Global Site Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Global Site Settings</h1>
            <p class="text-xs text-slate-500 mt-1">Configure general branding, contact information, social links, and SEO defaults.</p>
        </div>
    </div>

    <form action="{{ route('admin.cms.settings.update') }}" method="POST" class="space-y-6">
        @csrf

        @foreach($settings as $group => $items)
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider font-mono pb-2 border-b border-slate-100">{{ $group }} Settings</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($items as $setting)
                        <div class="{{ $setting->type === 'textarea' ? 'sm:col-span-2' : '' }}">
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ $setting->label ?? $setting->key }}</label>
                            @if($setting->type === 'textarea')
                                <textarea name="{{ $setting->key }}" rows="3" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-violet-500">{{ old($setting->key, $setting->value) }}</textarea>
                            @elseif($setting->type === 'image')
                                <x-media-picker name="{{ $setting->key }}" label="" value="{{ old($setting->key, $setting->value) }}" />
                            @else
                                <input type="text" name="{{ $setting->key }}" value="{{ old($setting->key, $setting->value) }}" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-violet-500">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex items-center gap-3">
            <button type="submit" class="px-6 py-3 bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold rounded-xl transition shadow-xs">Save All Settings</button>
        </div>
    </form>
</div>
@endsection
