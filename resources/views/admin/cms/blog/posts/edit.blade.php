@extends('admin.layouts.app')
@section('title', 'Edit Blog Post')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Edit Article</h1>
            <p class="text-xs text-slate-500 mt-1">{{ $blogPost->title }}</p>
        </div>
        <a href="{{ route('admin.cms.blog-posts.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">Back to Posts</a>
    </div>

    <form action="{{ route('admin.cms.blog-posts.update', $blogPost) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.cms.blog.posts.form')
    </form>
</div>
@endsection
