@extends('admin.layouts.app')
@section('title', $partner->exists ? 'Edit Partner' : 'Add Partner')
@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ $partner->exists ? 'Edit Partner' : 'Add Partner' }}</h1>
            <p class="text-xs text-slate-500 mt-1">Manage verified partner details and logo displayed on the Partners page.</p>
        </div>
        <a href="{{ route('admin.cms.partners.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">&larr; Back</a>
    </div>

    <form action="{{ $partner->exists ? route('admin.cms.partners.update', $partner) : route('admin.cms.partners.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs space-y-5">
        @csrf
        @if($partner->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">Partner / Platform Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $partner->name) }}" required
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div>
                <label for="relationship_type" class="block text-xs font-bold text-slate-700 mb-1.5">Relationship Type *</label>
                <select id="relationship_type" name="relationship_type" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
                    @foreach(['Official Partner', 'Integration Partner', 'Technology Ecosystem', 'Business Ecosystem'] as $relType)
                        <option value="{{ $relType }}" {{ old('relationship_type', $partner->relationship_type ?? 'Technology Ecosystem') === $relType ? 'selected' : '' }}>{{ $relType }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="category" class="block text-xs font-bold text-slate-700 mb-1.5">Category</label>
                <input type="text" id="category" name="category" value="{{ old('category', $partner->category) }}" placeholder="Payment Gateways, Cloud, Marketing..."
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-bold text-slate-700 mb-1.5">Short Description</label>
            <textarea id="description" name="description" rows="3"
                      class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">{{ old('description', $partner->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="logo" class="block text-xs font-bold text-slate-700 mb-1.5">Partner Logo</label>
                <input type="file" id="logo" name="logo" accept=".png,.jpg,.jpeg,.webp,.svg"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2 text-xs text-slate-700">
            </div>
            <div>
                <label for="badge" class="block text-xs font-bold text-slate-700 mb-1.5">Verified Badge / Certificate (Optional)</label>
                <input type="file" id="badge" name="badge" accept=".png,.jpg,.jpeg,.webp,.svg"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2 text-xs text-slate-700">
            </div>
            <div>
                <label for="website_url" class="block text-xs font-bold text-slate-700 mb-1.5">Website URL</label>
                <input type="url" id="website_url" name="website_url" value="{{ old('website_url', $partner->website_url) }}" placeholder="https://..."
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 items-center">
            <div>
                <label for="sort_order" class="block text-xs font-bold text-slate-700 mb-1.5">Display Order</label>
                <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $partner->sort_order ?? 0) }}"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div class="pt-5">
                <label class="inline-flex items-center gap-2.5 text-xs font-bold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $partner->is_active ?? true) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                    <span>Active (visible on Partners page)</span>
                </label>
            </div>
            <div class="pt-5">
                <label class="inline-flex items-center gap-2.5 text-xs font-bold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_verified" value="1" {{ old('is_verified', $partner->is_verified ?? false) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>Verified Official Partnership</span>
                </label>
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold transition shadow-xs">
                {{ $partner->exists ? 'Save Partner' : 'Create Partner' }}
            </button>
        </div>
    </form>
</div>
@endsection
