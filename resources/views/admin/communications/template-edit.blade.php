@extends('admin.layouts.app')

@section('title', 'Edit Email Template')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Edit Template — {{ $template->name }}</h1>
        <a href="{{ route('admin.communications.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold">Back</a>
    </div>

    <form method="POST" action="{{ route('admin.communications.templates.update', $template) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Subject *</label>
            <input type="text" name="subject" value="{{ old('subject', $template->subject) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">HTML Body *</label>
            <textarea name="html_body" rows="8" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs font-mono">{{ old('html_body', $template->html_body) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Plain Text Body</label>
            <textarea name="text_body" rows="4" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs font-mono">{{ old('text_body', $template->text_body) }}</textarea>
        </div>
        <label class="flex items-center gap-2 text-sm font-semibold text-[#0B1F3A]">
            <input type="checkbox" name="is_active" value="1" @checked($template->is_active)>
            <span>Template Active</span>
        </label>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] text-white text-sm font-bold">Save Template</button>
    </form>
</div>
@endsection
