<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CustomerKycDocument;
use App\Services\Kyc\KycWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ClientKycController extends Controller
{
    public function index(Request $request, KycWorkflowService $kycService)
    {
        $customer = $request->user()->customer;
        abort_unless($customer !== null, 403, 'Customer profile not found.');

        $profile = $kycService->getOrCreateProfile($customer);
        $profile->load(['documents', 'histories.actor']);

        return view('client.kyc.index', compact('customer', 'profile'));
    }

    public function save(Request $request, KycWorkflowService $kycService)
    {
        $customer = $request->user()->customer;
        abort_unless($customer !== null, 403);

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
            'identity_proof_type' => ['nullable', Rule::in(array_keys(\App\Models\CustomerKycProfile::IDENTITY_PROOF_TYPES))],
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

        $kycService->saveProfile($customer, $data, is_array($files) ? $files : [], $request->user(), $submit);

        return back()->with('success', $submit ? 'Your KYC application has been submitted for verification.' : 'KYC draft saved.');
    }

    public function downloadDocument(Request $request, CustomerKycDocument $document)
    {
        $customer = $request->user()->customer;
        abort_unless($customer !== null && (int) $document->customer_id === (int) $customer->id, 403);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
