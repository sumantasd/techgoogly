@props([
    'record',
    'type', // 'customer' | 'partner' | 'staff'
    'canEdit' => false,
    'emailLogs' => collect(),
])

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Notes -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Internal Notes ({{ $record->businessNotes->count() }})</h2>
        </div>

        @if($canEdit)
            <form method="POST" action="{{ route('admin.business-notes.store') }}" class="space-y-3 bg-[#F5F6FC] p-4 rounded-xl border border-[#E8ECF3]">
                @csrf
                <input type="hidden" name="noteable_type" value="{{ $type }}">
                <input type="hidden" name="noteable_id" value="{{ $record->id }}">
                <div>
                    <textarea name="note" rows="2" required placeholder="Add an internal note or follow-up update..." class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white focus:border-[#F4511E] focus:outline-none"></textarea>
                </div>
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600">
                        <input type="checkbox" name="is_internal" value="1" checked class="rounded border-slate-300 text-[#F4511E]">
                        Internal team note
                    </label>
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">Add Note</button>
                </div>
            </form>
        @endif

        <div class="space-y-2.5 max-h-80 overflow-y-auto">
            @forelse($record->businessNotes as $note)
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs space-y-1">
                    <div class="flex items-center justify-between text-[11px] text-slate-500">
                        <span class="font-bold text-[#0B1F3A]">{{ $note->author->name ?? 'System' }}</span>
                        <div class="flex items-center gap-2">
                            <span>{{ $note->created_at?->diffForHumans() }}</span>
                            @if(auth()->user()->isAdmin() || (int) $note->user_id === (int) auth()->id())
                                <form method="POST" action="{{ route('admin.business-notes.destroy', $note) }}" onsubmit="return confirm('Delete this note?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline font-bold">Delete</button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <p class="text-slate-700 whitespace-pre-line">{{ $note->note }}</p>
                </div>
            @empty
                <p class="text-xs text-slate-400">No internal notes recorded yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Private Documents -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Private Documents ({{ $record->businessDocuments->count() }})</h2>
            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">Protected Storage</span>
        </div>

        @if($canEdit)
            <form method="POST" action="{{ route('admin.business-documents.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-[#F5F6FC] p-4 rounded-xl border border-[#E8ECF3]">
                @csrf
                <input type="hidden" name="documentable_type" value="{{ $type }}">
                <input type="hidden" name="documentable_id" value="{{ $record->id }}">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Document Title *</label>
                    <input type="text" name="title" required placeholder="e.g. MSA / KYC / Agreement" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-1.5 text-xs bg-white">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Category</label>
                    <select name="category" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-1.5 text-xs bg-white">
                        <option value="agreement">Agreement / Contract</option>
                        <option value="kyc">KYC / Compliance</option>
                        <option value="proposal">Proposal / Scope</option>
                        <option value="hr">HR / Onboarding</option>
                        <option value="general">General</option>
                    </select>
                </div>
                <div class="sm:col-span-2 flex flex-col sm:flex-row sm:items-center gap-2">
                    <input type="file" name="file" required class="flex-1 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0B1F3A] file:text-white">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#F4511E] text-white text-xs font-bold hover:opacity-95">Upload</button>
                </div>
            </form>
        @endif

        <div class="space-y-2.5 max-h-80 overflow-y-auto">
            @forelse($record->businessDocuments as $doc)
                <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-xs">
                    <div class="min-w-0">
                        <div class="font-bold text-[#0B1F3A] truncate">{{ $doc->title }}</div>
                        <div class="text-[11px] text-slate-500 truncate">
                            {{ $doc->original_name }} &bull; {{ $doc->formattedSize() }} &bull; {{ strtoupper($doc->category ?: 'general') }}
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('admin.business-documents.download', $doc) }}" class="px-3 py-1.5 rounded-lg bg-white border border-[#E8ECF3] font-bold text-[#0B1F3A] hover:border-[#F4511E]">Download</a>
                        @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('documents.delete'))
                            <form method="POST" action="{{ route('admin.business-documents.destroy', $doc) }}" onsubmit="return confirm('Remove this document?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg text-red-600 hover:bg-red-50 font-bold">Remove</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">No private documents uploaded yet.</p>
            @endforelse
        </div>
    </div>
</div>

@if($emailLogs->isNotEmpty())
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3 shadow-sm">
        <h2 class="text-base font-extrabold text-[#0B1F3A]">Communication Records ({{ $emailLogs->count() }})</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[11px] uppercase text-slate-400 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="py-2 pr-4">Subject</th>
                        <th class="py-2 pr-4">Event</th>
                        <th class="py-2 pr-4">Status</th>
                        <th class="py-2">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @foreach($emailLogs as $mail)
                        <tr>
                            <td class="py-2.5 pr-4 font-semibold text-[#0B1F3A]">{{ $mail->subject }}</td>
                            <td class="py-2.5 pr-4 font-mono text-[11px] text-slate-500">{{ $mail->event_key }}</td>
                            <td class="py-2.5 pr-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $mail->status === 'accepted' ? 'bg-emerald-50 text-emerald-700' : ($mail->status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ strtoupper($mail->status) }}
                                </span>
                            </td>
                            <td class="py-2.5 text-slate-500">{{ $mail->created_at?->format('d M Y, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
