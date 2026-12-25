@extends('admin.layouts.app')
@section('title', 'View Pricing Plan')
@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-violet-600">{{ $pricing->category_label }}</span>
            <h1 class="text-xl font-bold text-slate-900">{{ $pricing->name }}</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.cms.pricing.edit', $pricing) }}" class="px-4 py-2 rounded-xl bg-violet-600 text-white text-xs font-bold">Edit</a>
            <a href="{{ route('admin.cms.pricing.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">Back</a>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4 text-sm text-slate-700">
        <div class="flex flex-wrap gap-6">
            <div><span class="text-xs text-slate-400 uppercase font-bold block">Price</span><strong class="text-lg text-slate-900">{{ $pricing->price }}</strong> ({{ $pricing->currency }} / {{ $pricing->billing_period }})</div>
            <div><span class="text-xs text-slate-400 uppercase font-bold block">Status</span><strong class="uppercase">{{ $pricing->status }}</strong></div>
            <div><span class="text-xs text-slate-400 uppercase font-bold block">Order</span><strong>{{ $pricing->sort_order }}</strong></div>
        </div>
        <p>{{ $pricing->description }}</p>
        @if(!empty($pricing->features))
            <div>
                <h2 class="text-xs font-bold uppercase text-slate-500 mb-2">Included Features</h2>
                <ul class="list-disc list-inside space-y-1">@foreach($pricing->features as $f)<li>{{ $f }}</li>@endforeach</ul>
            </div>
        @endif
        @if(!empty($pricing->limitations))
            <div>
                <h2 class="text-xs font-bold uppercase text-slate-500 mb-2">Limitations</h2>
                <ul class="list-disc list-inside space-y-1">@foreach($pricing->limitations as $l)<li>{{ $l }}</li>@endforeach</ul>
            </div>
        @endif
    </div>
</div>
@endsection
