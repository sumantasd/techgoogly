<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BusinessDocument;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\StaffProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminBusinessDocumentController extends Controller
{
    private function resolveTarget(string $type, int $id): Customer|ChannelPartner|StaffProfile|Project|ProjectTask
    {
        return match ($type) {
            'customer' => Customer::findOrFail($id),
            'partner' => ChannelPartner::findOrFail($id),
            'staff' => StaffProfile::findOrFail($id),
            'project' => Project::findOrFail($id),
            'task' => ProjectTask::findOrFail($id),
        };
    }

    private function authorizeTargetAccess($user, string $type, $target, bool $write = false): void
    {
        if ($user->isAdmin()) {
            return;
        }

        if (in_array($type, ['customer', 'partner', 'staff', 'project', 'task'], true)) {
            abort_unless($user->can($write ? 'update' : 'view', $target), 403);
            return;
        }

        abort(403);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'documentable_type' => ['required', Rule::in(['customer', 'partner', 'staff', 'project', 'task'])],
            'documentable_id' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:80'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg,webp,txt,csv', 'max:10240'],
        ]);

        $target = $this->resolveTarget($data['documentable_type'], (int) $data['documentable_id']);
        $this->authorizeTargetAccess($request->user(), $data['documentable_type'], $target, true);

        $file = $request->file('file');
        $storedPath = $file->store('private/business-documents/' . $data['documentable_type'], 'local');

        $doc = $target->businessDocuments()->create([
            'uploaded_by_user_id' => $request->user()->id,
            'title' => $data['title'],
            'category' => $data['category'] ?? 'general',
            'file_path' => $storedPath,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'is_private' => true,
        ]);

        ActivityLog::record(
            'document_uploaded',
            'documents',
            "Uploaded document '{$doc->title}' ({$doc->original_name})",
            $target,
            ['document_id' => $doc->id]
        );

        return back()->with('success', "Document '{$doc->title}' uploaded securely.");
    }

    public function download(Request $request, BusinessDocument $document)
    {
        $user = $request->user();
        $target = $document->documentable;

        if (!$target) {
            abort(404);
        }

        $type = match (true) {
            $target instanceof Customer => 'customer',
            $target instanceof ChannelPartner => 'partner',
            $target instanceof StaffProfile => 'staff',
            $target instanceof Project => 'project',
            $target instanceof ProjectTask => 'task',
            default => null,
        };

        if ($type === null) {
            abort(403);
        }

        $this->authorizeTargetAccess($user, $type, $target, false);

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document file not found.');
        }

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(Request $request, BusinessDocument $document)
    {
        $user = $request->user();
        $target = $document->documentable;

        if (!$user->isAdmin() && !$user->hasPermission('documents.delete')) {
            abort(403);
        }

        $title = $document->title;
        $document->delete();

        ActivityLog::record(
            'document_deleted',
            'documents',
            "Removed document '{$title}'",
            $target
        );

        return back()->with('success', "Document '{$title}' removed.");
    }
}
