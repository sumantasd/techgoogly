<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BusinessNote;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Project;
use App\Models\StaffProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminBusinessNoteController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'noteable_type' => ['required', Rule::in(['customer', 'partner', 'staff', 'project'])],
            'noteable_id' => ['required', 'integer', 'min:1'],
            'note' => ['required', 'string', 'max:3000'],
            'is_internal' => ['nullable', 'boolean'],
        ]);

        $target = match ($data['noteable_type']) {
            'customer' => Customer::findOrFail((int) $data['noteable_id']),
            'partner' => ChannelPartner::findOrFail((int) $data['noteable_id']),
            'staff' => StaffProfile::findOrFail((int) $data['noteable_id']),
            'project' => Project::findOrFail((int) $data['noteable_id']),
        };

        $user = $request->user();
        if (!$user->isAdmin()) {
            abort_unless($user->can('update', $target), 403);
        }

        $note = $target->businessNotes()->create([
            'user_id' => $user->id,
            'note' => $data['note'],
            'is_internal' => $request->boolean('is_internal', true),
        ]);

        ActivityLog::record(
            'note_added',
            $data['noteable_type'] . 's',
            'Added internal note',
            $target,
            ['note_id' => $note->id]
        );

        return back()->with('success', 'Note added to timeline.');
    }

    public function destroy(Request $request, BusinessNote $note)
    {
        $user = $request->user();
        if (!$user->isAdmin() && (int) $note->user_id !== (int) $user->id) {
            abort(403);
        }

        $note->delete();

        return back()->with('success', 'Note removed.');
    }
}
