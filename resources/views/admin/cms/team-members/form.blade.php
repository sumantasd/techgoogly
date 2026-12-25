@extends('admin.layouts.app')
@section('title', $teamMember->exists ? 'Edit Team Member' : 'Add Team Member')
@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ $teamMember->exists ? 'Edit Team Member' : 'Add Team Member' }}</h1>
            <p class="text-xs text-slate-500 mt-1">Manage team member profile details and portrait displayed in the Company page Team Carousel.</p>
        </div>
        <a href="{{ route('admin.cms.team-members.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">&larr; Back</a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ $teamMember->exists ? route('admin.cms.team-members.update', $teamMember) : route('admin.cms.team-members.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs space-y-5">
        @csrf
        @if($teamMember->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">Full Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $teamMember->name) }}" required
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div>
                <label for="designation" class="block text-xs font-bold text-slate-700 mb-1.5">Designation *</label>
                <input type="text" id="designation" name="designation" value="{{ old('designation', $teamMember->designation) }}" required
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label for="bio" class="block text-xs font-bold text-slate-700 mb-1.5">Short Biography</label>
            <textarea id="bio" name="bio" rows="3"
                      class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">{{ old('bio', $teamMember->bio) }}</textarea>
        </div>

        <div>
            <label for="photo" class="block text-xs font-bold text-slate-700 mb-1.5">Profile Photograph (JPG, PNG, WebP)</label>
            @if($teamMember->photo_url)
                <div class="mb-3 flex items-center gap-4">
                    <img src="{{ $teamMember->photo_url }}" alt="{{ $teamMember->name }}" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                    <span class="text-xs text-slate-500">Current portrait (upload a new file to replace)</span>
                </div>
            @endif
            <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2 text-xs text-slate-700">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="linkedin_url" class="block text-xs font-bold text-slate-700 mb-1.5">LinkedIn Profile URL</label>
                <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $teamMember->linkedin_url) }}" placeholder="https://www.linkedin.com/in/..."
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div>
                <label for="facebook_url" class="block text-xs font-bold text-slate-700 mb-1.5">Facebook Profile URL</label>
                <input type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $teamMember->facebook_url) }}" placeholder="https://www.facebook.com/..."
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div>
                <label for="instagram_url" class="block text-xs font-bold text-slate-700 mb-1.5">Instagram Profile URL</label>
                <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $teamMember->instagram_url) }}" placeholder="https://www.instagram.com/..."
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div>
                <label for="x_url" class="block text-xs font-bold text-slate-700 mb-1.5">X (Twitter) Profile URL</label>
                <input type="url" id="x_url" name="x_url" value="{{ old('x_url', $teamMember->x_url) }}" placeholder="https://x.com/..."
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label for="social_url" class="block text-xs font-bold text-slate-700 mb-1.5">Optional Social / Profile URL</label>
                <input type="url" id="social_url" name="social_url" value="{{ old('social_url', $teamMember->social_url) }}" placeholder="https://..."
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center">
            <div>
                <label for="sort_order" class="block text-xs font-bold text-slate-700 mb-1.5">Display Order</label>
                <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $teamMember->sort_order ?? 0) }}"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div class="pt-5">
                <label class="inline-flex items-center gap-2.5 text-xs font-bold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $teamMember->is_active ?? true) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                    <span>Active (visible on Company page)</span>
                </label>
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold transition shadow-xs">
                {{ $teamMember->exists ? 'Save Changes' : 'Create Team Member' }}
            </button>
        </div>
    </form>
</div>
@endsection
