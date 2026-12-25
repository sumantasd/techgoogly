@extends('admin.layouts.app')
@section('title', $clientLogo->exists ? 'Edit Client Logo' : 'Add Client Logo')
@section('content')
<div class="max-w-2xl space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ $clientLogo->exists ? 'Edit Client Logo' : 'Add Client Logo' }}</h1>
            <p class="text-xs text-slate-500 mt-1">Upload an original client logo (PNG, WebP, SVG, JPG) and configure display settings.</p>
        </div>
        <a href="{{ route('admin.cms.client-logos.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Back</a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ $clientLogo->exists ? route('admin.cms.client-logos.update', $clientLogo) : route('admin.cms.client-logos.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-5">
        @csrf
        @if($clientLogo->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Client / Company Name *</label>
            <input type="text" name="name" value="{{ old('name', $clientLogo->name) }}" required class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-violet-600">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Logo File {{ $clientLogo->exists ? '(Optional replacement)' : '*' }}</label>
            @if($clientLogo->exists && $clientLogo->logo_path)
                <div class="mb-3 p-3 rounded-xl border border-slate-200 bg-slate-50 inline-flex items-center justify-center w-40 h-20">
                    <img src="{{ $clientLogo->logo_url }}" alt="{{ $clientLogo->name }}" class="max-h-full max-w-full object-contain">
                </div>
            @endif
            <input type="file" name="logo" {{ $clientLogo->exists ? '' : 'required' }} accept=".png,.jpg,.jpeg,.webp,.svg" class="block w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Website URL (Optional)</label>
            <input type="url" name="website_url" value="{{ old('website_url', $clientLogo->website_url) }}" placeholder="https://example.com" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl font-mono focus:outline-none focus:border-violet-600">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Display Order</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $clientLogo->sort_order ?? 0) }}" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl font-mono focus:outline-none focus:border-violet-600">
            </div>
            <div class="pt-5">
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $clientLogo->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-violet-600 focus:ring-violet-600">
                    <span class="text-xs font-bold text-slate-700 uppercase">Active on Homepage</span>
                </label>
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold transition shadow-xs">
                {{ $clientLogo->exists ? 'Save Changes' : 'Upload Client Logo' }}
            </button>
        </div>
    </form>
</div>
@endsection
