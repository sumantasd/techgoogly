@extends('admin.layouts.app')

@section('title', 'Expense Categories')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Expense Categories</h1>
        <p class="text-sm text-slate-500">Standardized expense classification for reporting and GST tracking.</p>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Category</th>
                        <th class="px-5 py-3 font-bold">Type</th>
                        <th class="px-5 py-3 font-bold text-right">Expenses</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @foreach($categories as $cat)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-[#0B1F3A]">{{ $cat->name }}</td>
                            <td class="px-5 py-3 text-xs text-slate-500">{{ $cat->is_system ? 'System' : 'Custom' }}</td>
                            <td class="px-5 py-3 text-xs font-bold text-right">{{ $cat->expenses_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @can('create', \App\Models\Expense::class)
            <form method="POST" action="{{ route('admin.expenses.categories.store') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 space-y-3 h-fit">
                @csrf
                <h2 class="text-sm font-extrabold text-[#0B1F3A]">Add Custom Category</h2>
                <input type="text" name="name" required placeholder="Category Name" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                <input type="text" name="description" placeholder="Optional description" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Add Category</button>
            </form>
        @endcan
    </div>
</div>
@endsection
