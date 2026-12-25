@extends('admin.layouts.app')
@section('title', $job->exists ? 'Edit Job Opening' : 'Add Job Opening')
@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ $job->exists ? 'Edit Job Opening' : 'Add Job Opening' }}</h1>
            <p class="text-xs text-slate-500 mt-1">Configure role details displayed on the public Careers page.</p>
        </div>
        <a href="{{ route('admin.cms.careers.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">&larr; Back</a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ $job->exists ? route('admin.cms.careers.update', $job) : route('admin.cms.careers.store') }}"
          method="POST"
          class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs space-y-5">
        @csrf
        @if($job->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="title" class="block text-xs font-bold text-slate-700 mb-1.5">Job Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $job->title) }}" required
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div>
                <label for="department" class="block text-xs font-bold text-slate-700 mb-1.5">Department</label>
                <input type="text" id="department" name="department" value="{{ old('department', $job->department) }}" placeholder="Engineering, AI, Design, Marketing"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div>
                <label for="employment_type" class="block text-xs font-bold text-slate-700 mb-1.5">Employment Type *</label>
                <input type="text" id="employment_type" name="employment_type" value="{{ old('employment_type', $job->employment_type) }}" required placeholder="Full-time / Contract / Internship"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div>
                <label for="work_location" class="block text-xs font-bold text-slate-700 mb-1.5">Work Location *</label>
                <input type="text" id="work_location" name="work_location" value="{{ old('work_location', $job->work_location) }}" required placeholder="Ranaghat, West Bengal / Hybrid"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div>
                <label for="experience_requirements" class="block text-xs font-bold text-slate-700 mb-1.5">Experience Requirements</label>
                <input type="text" id="experience_requirements" name="experience_requirements" value="{{ old('experience_requirements', $job->experience_requirements) }}" placeholder="e.g. 2+ years in Laravel & MySQL"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div>
                <label for="application_deadline" class="block text-xs font-bold text-slate-700 mb-1.5">Application Deadline</label>
                <input type="date" id="application_deadline" name="application_deadline" value="{{ old('application_deadline', optional($job->application_deadline)->format('Y-m-d')) }}"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-bold text-slate-700 mb-1.5">Job Description *</label>
            <textarea id="description" name="description" rows="3" required
                      class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">{{ old('description', $job->description) }}</textarea>
        </div>

        <div>
            <label for="responsibilities" class="block text-xs font-bold text-slate-700 mb-1.5">Responsibilities (one per line)</label>
            <textarea id="responsibilities" name="responsibilities" rows="3"
                      class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">{{ old('responsibilities', $job->responsibilities) }}</textarea>
        </div>

        <div>
            <label for="required_skills" class="block text-xs font-bold text-slate-700 mb-1.5">Required Skills (comma-separated)</label>
            <input type="text" id="required_skills" name="required_skills" value="{{ old('required_skills', $job->required_skills) }}" placeholder="Laravel, PHP, MySQL, Tailwind CSS, Git"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center">
            <div>
                <label for="sort_order" class="block text-xs font-bold text-slate-700 mb-1.5">Display Order</label>
                <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $job->sort_order ?? 0) }}"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 focus:border-violet-600 focus:outline-none">
            </div>
            <div class="pt-5">
                <label class="inline-flex items-center gap-2.5 text-xs font-bold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $job->is_active ?? true) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                    <span>Active (visible on Careers page)</span>
                </label>
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold transition shadow-xs">
                {{ $job->exists ? 'Save Job Opening' : 'Create Job Opening' }}
            </button>
        </div>
    </form>
</div>
@endsection
