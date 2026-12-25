@extends('admin.layouts.app')
@section('title', 'Candidate Applications')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Candidate Applications</h1>
            <p class="text-xs text-slate-500 mt-1">Review submitted applications and securely download candidate resumes.</p>
        </div>
        <a href="{{ route('admin.cms.careers.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">&larr; Job Openings</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                    <tr>
                        <th class="px-6 py-3.5">Candidate</th>
                        <th class="px-6 py-3.5">Role Applied</th>
                        <th class="px-6 py-3.5">Links</th>
                        <th class="px-6 py-3.5">Submitted</th>
                        <th class="px-6 py-3.5 text-right">Resume</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($applications as $app)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $app->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $app->email }} @if($app->phone) &bull; {{ $app->phone }} @endif</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $app->jobListing?->title ?? 'Open / General Application' }}</td>
                            <td class="px-6 py-4 space-y-0.5">
                                @if($app->linkedin_url) <div><a href="{{ $app->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="text-violet-700 hover:underline">LinkedIn</a></div> @endif
                                @if($app->portfolio_url) <div><a href="{{ $app->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="text-slate-700 hover:underline">Portfolio</a></div> @endif
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $app->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.cms.careers.resume', $app) }}" class="px-3 py-1.5 rounded-lg bg-violet-50 hover:bg-violet-100 text-violet-700 font-bold">Download CV</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-slate-400">No applications submitted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
