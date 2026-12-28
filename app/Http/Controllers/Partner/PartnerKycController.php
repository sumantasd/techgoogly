<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\CustomerKycDocument;
use App\Models\CustomerKycProfile;
use App\Services\Kyc\KycWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PartnerKycController extends Controller
{
    public function index(Request $request, KycWorkflowService $kycService)
    {
        $partner = $request->user()->channelPartner;
        abort_unless($partner !== null, 403, 'Partner profile not found.');

        $profile = $kycService->getOrCreatePartnerProfile($partner);
        $profile->load(['documents', 'histories.actor']);

        return view('partner.kyc.index', compact('partner', 'profile'));
    }

    public function submit(Request $request, KycWorkflowService $kycService)
    {
        $partner = $request->user()->channelPartner;
        abort_unless($partner !== null, 403, 'Partner profile not found.');

        $profile = $kycService->getOrCreatePartnerProfile($partner);
        $profile->load(['documents', 'histories.actor']);

        return view('partner.kyc.submit', compact('partner', 'profile'));
    }

    public function save(Request $request, KycWorkflowService $kycService)
    {
        $partner = $request->user()->channelPartner;
        abort_unless($partner !== null, 403);

        $submit = $request->input('action') === 'submit';
        $isBusiness = $request->input('kyc_type') === 'business';

        $rules = [
            'kyc_type' => ['required', Rule::in(['individual', 'business'])],
            'full_legal_name' => [$isBusiness ? 'nullable' : 'required', 'string', 'max:180'],
            'date_of_birth' => ['nullable', 'date'],
            'contact_email' => ['nullable', 'email', 'max:180'],
            'mobile_number' => ['nullable', 'string', 'max:30'],
            'residential_address' => ['nullable', 'string', 'max:2000'],
            'pan_number' => ['nullable', 'string', 'max:20'],
            'identity_proof_type' => ['nullable', Rule::in(array_keys(CustomerKycProfile::IDENTITY_PROOF_TYPES))],
            'business_name' => [$isBusiness ? 'required' : 'nullable', 'string', 'max:200'],
            'business_type' => ['nullable', 'string', 'max:80'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'gstin' => ['nullable', 'string', 'max:30'],
            'business_email' => ['nullable', 'email', 'max:180'],
            'business_phone' => ['nullable', 'string', 'max:30'],
            'registered_office_address' => ['nullable', 'string', 'max:2000'],
            'authorized_rep_name' => ['nullable', 'string', 'max:160'],
            'authorized_rep_designation' => ['nullable', 'string', 'max:120'],
            'authorized_rep_contact' => ['nullable', 'string', 'max:60'],
            'customer_response' => ['nullable', 'string', 'max:2000'],
        ];

        foreach (array_keys(CustomerKycDocument::TYPES) as $docType) {
            $rules['documents.' . $docType] = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'];
        }

        $data = $request->validate($rules);
        $files = $request->file('documents', []);

        $kycService->savePartnerProfile($partner, $data, is_array($files) ? $files : [], $request->user(), $submit);

        return redirect()->route('partner.kyc.index')
            ->with('success', $submit ? 'Your Partner KYC application has been submitted for verification.' : 'Partner KYC draft saved.');
    }

    public function history(Request $request, KycWorkflowService $kycService)
    {
        $partner = $request->user()->channelPartner;
        abort_unless($partner !== null, 403, 'Partner profile not found.');

        $profile = $kycService->getOrCreatePartnerProfile($partner);
        $profile->load(['documents', 'histories.actor']);

        return view('partner.kyc.history', compact('partner', 'profile'));
    }

    public function downloadDocument(Request $request, CustomerKycDocument $document)
    {
        $partner = $request->user()->channelPartner;
        abort_unless($partner !== null && (int) $document->partner_id === (int) $partner->id, 403);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
