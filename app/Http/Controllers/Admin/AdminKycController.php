<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerKycDocument;
use App\Models\CustomerKycProfile;
use App\Models\User;
use App\Services\Kyc\KycWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminKycController extends Controller
{
    public function dashboard()
    {
        $this->authorize('viewAny', CustomerKycProfile::class);

        $stats = [
            'total' => CustomerKycProfile::count(),
            'pending_review' => CustomerKycProfile::whereIn('status', ['submitted', 'under_review'])->count(),
            'more_info' => CustomerKycProfile::where('status', 'more_info_required')->count(),
            'verified' => CustomerKycProfile::where('status', 'verified')->count(),
            'rejected' => CustomerKycProfile::where('status', 'rejected')->count(),
        ];

        $recent = CustomerKycProfile::with(['customer:id,customer_code,company_name,contact_name', 'assignedReviewer:id,name'])
            ->latest('submitted_at')
            ->limit(10)
            ->get();

        return view('admin.kyc.dashboard', compact('stats', 'recent'));
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', CustomerKycProfile::class);

        $query = CustomerKycProfile::with(['customer:id,customer_code,company_name,contact_name,email', 'assignedReviewer:id,name']);

        if ($status = $request->input('status')) {
            if ($status === 'pending_review') {
                $query->whereIn('status', ['submitted', 'under_review']);
            } else {
                $query->where('status', $status);
            }
        }
        if ($type = $request->input('kyc_type')) {
            $query->where('kyc_type', $type);
        }
        if ($customerId = $request->input('customer_id')) {
            $query->where('customer_id', $customerId);
        }
        if ($reviewerId = $request->input('reviewer_id')) {
            $query->where('assigned_reviewer_id', $reviewerId);
        }
        if ($from = $request->input('submitted_from')) {
            $query->whereDate('submitted_at', '>=', $from);
        }

        $profiles = $query->latest('id')->paginate(15)->withQueryString();
        $customers = Customer::orderBy('company_name')->get(['id', 'company_name', 'contact_name']);
        $reviewers = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['admin', 'manager']))->orderBy('name')->get(['id', 'name']);

        return view('admin.kyc.index', compact('profiles', 'customers', 'reviewers'));
    }

    public function show(CustomerKycProfile $kyc)
    {
        $this->authorize('view', $kyc);
        $kyc->load(['customer', 'assignedReviewer', 'verifier', 'documents.uploader', 'histories.actor']);

        return view('admin.kyc.show', compact('kyc'));
    }

    public function review(Request $request, CustomerKycProfile $kyc, KycWorkflowService $kycService)
    {
        $action = (string) $request->input('action');
        if (in_array($action, ['verify', 'reject'], true)) {
            $this->authorize('verify', $kyc);
        } else {
            $this->authorize('review', $kyc);
        }

        $data = $request->validate([
            'action' => ['required', 'in:start_review,verify,reject,request_info'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
            'rejection_reason' => ['nullable', 'string', 'max:2000'],
            'info_request_message' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $updated = $kycService->transitionByAdmin($kyc, $request->user(), $action, $data);

        return back()->with('success', "KYC status updated to {$updated->statusLabel()}.");
    }

    public function downloadDocument(CustomerKycDocument $document)
    {
        $this->authorize('viewAny', CustomerKycProfile::class);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
