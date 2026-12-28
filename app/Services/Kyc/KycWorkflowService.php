<?php

namespace App\Services\Kyc;

use App\Models\ActivityLog;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\CustomerKycDocument;
use App\Models\CustomerKycHistory;
use App\Models\CustomerKycProfile;
use App\Models\User;
use App\Services\Email\TransactionalEmailService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KycWorkflowService
{
    public function __construct(
        private TransactionalEmailService $emailService,
    ) {}

    public function getOrCreatePartnerProfile(ChannelPartner $partner): CustomerKycProfile
    {
        return CustomerKycProfile::firstOrCreate(
            ['partner_id' => $partner->id],
            [
                'kyc_type' => $partner->company_name ? 'business' : 'individual',
                'status' => 'not_submitted',
                'contact_email' => $partner->email,
                'mobile_number' => $partner->phone,
                'full_legal_name' => $partner->contact_name,
                'business_name' => $partner->company_name,
                'gstin' => $partner->gstin,
            ]
        );
    }

    /**
     * @param array<string, UploadedFile|null> $uploadedDocs
     */
    public function savePartnerProfile(ChannelPartner $partner, array $data, array $uploadedDocs, User $actor, bool $submit = false): CustomerKycProfile
    {
        return DB::transaction(function () use ($partner, $data, $uploadedDocs, $actor, $submit) {
            $profile = $this->getOrCreatePartnerProfile($partner);
            $locked = CustomerKycProfile::lockForUpdate()->findOrFail($profile->id);
            $prevStatus = $locked->status;

            $materialChanged = $locked->status === 'verified' && (
                ($data['kyc_type'] ?? $locked->kyc_type) !== $locked->kyc_type
                || ($data['full_legal_name'] ?? $locked->full_legal_name) !== $locked->full_legal_name
                || ($data['business_name'] ?? $locked->business_name) !== $locked->business_name
                || ($data['registration_number'] ?? $locked->registration_number) !== $locked->registration_number
                || ($data['gstin'] ?? $locked->gstin) !== $locked->gstin
                || !empty($data['pan_number'])
                || !empty(array_filter($uploadedDocs))
            );

            if ($locked->status === 'verified' && !$materialChanged) {
                throw ValidationException::withMessages([
                    'kyc' => 'Verified KYC cannot be modified without material changes requiring re-verification.',
                ]);
            }

            $panInput = trim((string) ($data['pan_number'] ?? ''));
            $updateData = [
                'kyc_type' => $data['kyc_type'],
                'full_legal_name' => $data['full_legal_name'] ?? $locked->full_legal_name,
                'date_of_birth' => $data['date_of_birth'] ?? $locked->date_of_birth,
                'contact_email' => $data['contact_email'] ?? $locked->contact_email,
                'mobile_number' => $data['mobile_number'] ?? $locked->mobile_number,
                'residential_address' => $data['residential_address'] ?? $locked->residential_address,
                'identity_proof_type' => $data['identity_proof_type'] ?? $locked->identity_proof_type,
                'business_name' => $data['business_name'] ?? $locked->business_name,
                'business_type' => $data['business_type'] ?? $locked->business_type,
                'registration_number' => $data['registration_number'] ?? $locked->registration_number,
                'gstin' => $data['gstin'] ?? $locked->gstin,
                'business_email' => $data['business_email'] ?? $locked->business_email,
                'business_phone' => $data['business_phone'] ?? $locked->business_phone,
                'registered_office_address' => $data['registered_office_address'] ?? $locked->registered_office_address,
                'authorized_rep_name' => $data['authorized_rep_name'] ?? $locked->authorized_rep_name,
                'authorized_rep_designation' => $data['authorized_rep_designation'] ?? $locked->authorized_rep_designation,
                'authorized_rep_contact' => $data['authorized_rep_contact'] ?? $locked->authorized_rep_contact,
                'customer_response' => $data['customer_response'] ?? $locked->customer_response,
            ];

            if ($panInput !== '') {
                $updateData['pan_number'] = strtoupper($panInput);
                $updateData['pan_masked'] = CustomerKycProfile::maskPan($panInput);
            }

            $newStatus = $submit ? 'submitted' : 'draft';
            $updateData['status'] = $newStatus;
            if ($submit) {
                $updateData['submitted_at'] = now();
            }

            if ($materialChanged) {
                $updateData['reverification_required'] = true;
                $updateData['verified_at'] = null;
                $updateData['verified_by'] = null;
            }

            $locked->update($updateData);

            foreach ($uploadedDocs as $docType => $file) {
                if (!$file instanceof UploadedFile) {
                    continue;
                }
                $path = $file->store('private/kyc-documents/partner-' . $partner->id, 'local');
                CustomerKycDocument::create([
                    'kyc_profile_id' => $locked->id,
                    'partner_id' => $partner->id,
                    'document_type' => $docType,
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
                    'file_size' => (int) $file->getSize(),
                    'status' => 'pending',
                    'uploaded_by' => $actor->id,
                ]);
            }

            CustomerKycHistory::create([
                'kyc_profile_id' => $locked->id,
                'previous_status' => $prevStatus,
                'new_status' => $newStatus,
                'actor_user_id' => $actor->id,
                'actor_role' => 'partner',
                'review_notes' => $materialChanged ? 'Re-verification triggered due to material Partner KYC changes.' : ($submit ? 'Partner submitted KYC for verification.' : 'Partner saved KYC draft.'),
                'customer_response' => $data['customer_response'] ?? null,
                'created_at' => now(),
            ]);

            ActivityLog::record(
                $submit ? 'partner_kyc_submitted' : 'partner_kyc_draft_saved',
                'kyc',
                "Partner {$partner->partner_code} " . ($submit ? 'submitted' : 'saved draft for') . " {$locked->kyc_type} KYC",
                $locked
            );

            if ($submit && $partner->email) {
                $this->emailService->queueEventEmail(
                    'kyc_submitted',
                    $partner->email,
                    $partner->contact_name ?: $partner->company_name,
                    [
                        'kyc_type' => ucfirst($locked->kyc_type),
                        'subject' => 'Partner KYC Application Submitted — Tech Googly',
                        'cta_text' => 'View My KYC',
                        'cta_url' => route('partner.kyc.index'),
                    ],
                    'partner-kyc-submitted:' . $locked->id . ':' . now()->timestamp,
                    $locked
                );
            }

            return $locked->fresh(['documents', 'histories']);
        });
    }

    public function getOrCreateProfile(Customer $customer): CustomerKycProfile
    {
        return CustomerKycProfile::firstOrCreate(
            ['customer_id' => $customer->id],
            [
                'kyc_type' => $customer->company_name ? 'business' : 'individual',
                'status' => 'not_submitted',
                'contact_email' => $customer->email,
                'mobile_number' => $customer->phone,
                'full_legal_name' => $customer->contact_name,
                'business_name' => $customer->company_name,
                'gstin' => $customer->gstin,
            ]
        );
    }

    /**
     * @param array<string, UploadedFile|null> $uploadedDocs
     */
    public function saveProfile(Customer $customer, array $data, array $uploadedDocs, User $actor, bool $submit = false): CustomerKycProfile
    {
        return DB::transaction(function () use ($customer, $data, $uploadedDocs, $actor, $submit) {
            $profile = $this->getOrCreateProfile($customer);
            $locked = CustomerKycProfile::lockForUpdate()->findOrFail($profile->id);
            $prevStatus = $locked->status;

            $materialChanged = $locked->status === 'verified' && (
                ($data['kyc_type'] ?? $locked->kyc_type) !== $locked->kyc_type
                || ($data['full_legal_name'] ?? $locked->full_legal_name) !== $locked->full_legal_name
                || ($data['business_name'] ?? $locked->business_name) !== $locked->business_name
                || ($data['registration_number'] ?? $locked->registration_number) !== $locked->registration_number
                || ($data['gstin'] ?? $locked->gstin) !== $locked->gstin
                || !empty($data['pan_number'])
                || !empty(array_filter($uploadedDocs))
            );

            if ($locked->status === 'verified' && !$materialChanged) {
                throw ValidationException::withMessages([
                    'kyc' => 'Verified KYC cannot be modified without material changes requiring re-verification.',
                ]);
            }

            $panInput = trim((string) ($data['pan_number'] ?? ''));
            $updateData = [
                'kyc_type' => $data['kyc_type'],
                'full_legal_name' => $data['full_legal_name'] ?? $locked->full_legal_name,
                'date_of_birth' => $data['date_of_birth'] ?? $locked->date_of_birth,
                'contact_email' => $data['contact_email'] ?? $locked->contact_email,
                'mobile_number' => $data['mobile_number'] ?? $locked->mobile_number,
                'residential_address' => $data['residential_address'] ?? $locked->residential_address,
                'identity_proof_type' => $data['identity_proof_type'] ?? $locked->identity_proof_type,
                'business_name' => $data['business_name'] ?? $locked->business_name,
                'business_type' => $data['business_type'] ?? $locked->business_type,
                'registration_number' => $data['registration_number'] ?? $locked->registration_number,
                'gstin' => $data['gstin'] ?? $locked->gstin,
                'business_email' => $data['business_email'] ?? $locked->business_email,
                'business_phone' => $data['business_phone'] ?? $locked->business_phone,
                'registered_office_address' => $data['registered_office_address'] ?? $locked->registered_office_address,
                'authorized_rep_name' => $data['authorized_rep_name'] ?? $locked->authorized_rep_name,
                'authorized_rep_designation' => $data['authorized_rep_designation'] ?? $locked->authorized_rep_designation,
                'authorized_rep_contact' => $data['authorized_rep_contact'] ?? $locked->authorized_rep_contact,
                'customer_response' => $data['customer_response'] ?? $locked->customer_response,
            ];

            if ($panInput !== '') {
                $updateData['pan_number'] = strtoupper($panInput);
                $updateData['pan_masked'] = CustomerKycProfile::maskPan($panInput);
            }

            $newStatus = $submit ? 'submitted' : 'draft';
            $updateData['status'] = $newStatus;
            if ($submit) {
                $updateData['submitted_at'] = now();
            }

            if ($materialChanged) {
                $updateData['reverification_required'] = true;
                $updateData['verified_at'] = null;
                $updateData['verified_by'] = null;
            }

            $locked->update($updateData);

            foreach ($uploadedDocs as $docType => $file) {
                if (!$file instanceof UploadedFile) {
                    continue;
                }
                $path = $file->store('private/kyc-documents/' . $customer->id, 'local');
                CustomerKycDocument::create([
                    'kyc_profile_id' => $locked->id,
                    'customer_id' => $customer->id,
                    'document_type' => $docType,
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
                    'file_size' => (int) $file->getSize(),
                    'status' => 'pending',
                    'uploaded_by' => $actor->id,
                ]);
            }

            CustomerKycHistory::create([
                'kyc_profile_id' => $locked->id,
                'previous_status' => $prevStatus,
                'new_status' => $newStatus,
                'actor_user_id' => $actor->id,
                'actor_role' => 'customer',
                'review_notes' => $materialChanged ? 'Re-verification triggered due to material KYC changes.' : ($submit ? 'Customer submitted KYC for verification.' : 'Customer saved KYC draft.'),
                'customer_response' => $data['customer_response'] ?? null,
                'created_at' => now(),
            ]);

            ActivityLog::record(
                $submit ? 'kyc_submitted' : 'kyc_draft_saved',
                'kyc',
                "Customer {$customer->customer_code} " . ($submit ? 'submitted' : 'saved draft for') . " {$locked->kyc_type} KYC",
                $locked
            );

            if ($submit && $customer->email) {
                $this->emailService->queueEventEmail(
                    'kyc_submitted',
                    $customer->email,
                    $customer->contact_name,
                    [
                        'kyc_type' => ucfirst($locked->kyc_type),
                        'subject' => 'KYC Application Submitted — Tech Googly',
                        'cta_text' => 'View My KYC',
                        'cta_url' => route('client.kyc.index'),
                    ],
                    'kyc-submitted:' . $locked->id . ':' . now()->timestamp,
                    $locked
                );
            }

            return $locked->fresh(['documents', 'histories']);
        });
    }

    public function transitionByAdmin(CustomerKycProfile $profile, User $reviewer, string $action, array $payload = []): CustomerKycProfile
    {
        return DB::transaction(function () use ($profile, $reviewer, $action, $payload) {
            $locked = CustomerKycProfile::with(['customer', 'partner'])->lockForUpdate()->findOrFail($profile->id);
            $prevStatus = $locked->status;

            $newStatus = match ($action) {
                'start_review' => 'under_review',
                'verify' => 'verified',
                'reject' => 'rejected',
                'request_info' => 'more_info_required',
                default => throw ValidationException::withMessages(['action' => 'Invalid KYC review action.']),
            };

            if ($action === 'reject' && trim((string) ($payload['rejection_reason'] ?? '')) === '') {
                throw ValidationException::withMessages(['rejection_reason' => 'A rejection reason is required.']);
            }
            if ($action === 'request_info' && trim((string) ($payload['info_request_message'] ?? '')) === '') {
                throw ValidationException::withMessages(['info_request_message' => 'Please specify what additional information is required.']);
            }

            $updates = [
                'status' => $newStatus,
                'assigned_reviewer_id' => $payload['assigned_reviewer_id'] ?? $locked->assigned_reviewer_id ?? $reviewer->id,
                'reviewed_at' => now(),
                'review_notes' => $payload['review_notes'] ?? $locked->review_notes,
            ];

            if (isset($payload['internal_notes'])) {
                $updates['internal_notes'] = $payload['internal_notes'];
            }
            if ($action === 'verify') {
                $updates['verified_at'] = now();
                $updates['verified_by'] = $reviewer->id;
                $updates['reverification_required'] = false;
                $updates['rejection_reason'] = null;
                $updates['info_request_message'] = null;
            } elseif ($action === 'reject') {
                $updates['rejection_reason'] = $payload['rejection_reason'];
                $updates['verified_at'] = null;
                $updates['verified_by'] = null;
            } elseif ($action === 'request_info') {
                $updates['info_request_message'] = $payload['info_request_message'];
            }

            $locked->update($updates);

            CustomerKycHistory::create([
                'kyc_profile_id' => $locked->id,
                'previous_status' => $prevStatus,
                'new_status' => $newStatus,
                'actor_user_id' => $reviewer->id,
                'actor_role' => $reviewer->isAdmin() ? 'admin' : 'staff',
                'review_notes' => $payload['rejection_reason'] ?? $payload['info_request_message'] ?? $payload['review_notes'] ?? null,
                'created_at' => now(),
            ]);

            ActivityLog::record(
                'kyc_' . $newStatus,
                'kyc',
                "KYC for {$locked->customer->customer_code} transitioned from {$prevStatus} to {$newStatus}",
                $locked
            );

            $eventKey = match ($newStatus) {
                'under_review' => 'kyc_under_review',
                'verified' => 'kyc_verified',
                'rejected' => 'kyc_rejected',
                'more_info_required' => 'kyc_more_info_required',
                default => null,
            };

            $recipientEmail = $locked->customer?->email ?? $locked->partner?->email;
            $recipientName = $locked->customer?->contact_name ?? $locked->partner?->contact_name ?? 'Partner';
            $ctaUrl = $locked->partner_id ? route('partner.kyc.index') : route('client.kyc.index');

            if ($eventKey && $recipientEmail) {
                $this->emailService->queueEventEmail(
                    $eventKey,
                    $recipientEmail,
                    $recipientName,
                    [
                        'reason' => $locked->rejection_reason ?? '',
                        'message' => $locked->info_request_message ?? '',
                        'cta_text' => 'Open My KYC',
                        'cta_url' => $ctaUrl,
                    ],
                    $eventKey . ':' . $locked->id . ':' . now()->timestamp,
                    $locked
                );
            }

            return $locked->fresh(['documents', 'histories.actor']);
        });
    }
}
