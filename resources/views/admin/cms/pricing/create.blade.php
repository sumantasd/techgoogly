@extends('admin.layouts.app')
@section('title', 'Create Pricing Plan')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Create Pricing Plan</h1>
            <p class="text-xs text-slate-500 mt-1">Add a new plan or service package to the Pricing CMS.</p>
        </div>
        <a href="{{ route('admin.cms.pricing.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">Back to Plans</a>
    </div>

    <form action="{{ route('admin.cms.pricing.store') }}" method="POST">
        @csrf
        @include('admin.cms.pricing.form')
    </form>
</div>
@endsection
