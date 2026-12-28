<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PartnerProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $partner = $user->channelPartner;
        abort_if(!$partner, 403, 'Partner profile not linked to your account.');

        return view('partner.profile.edit', compact('user', 'partner'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $partner = $user->channelPartner;
        abort_if(!$partner, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'website_url' => ['nullable', 'url', 'max:255'],
        ]);

        // Only update permitted contact fields; protected fields (role, status, verification_status, commission_*) are never touched.
        $user->update(['name' => $data['name']]);
        $partner->update([
            'contact_name' => $data['name'],
            'company_name' => $data['company_name'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'state' => $data['state'] ?? null,
            'country' => $data['country'] ?? null,
            'website_url' => $data['website_url'] ?? null,
        ]);

        ActivityLog::record('partner_profile_updated', 'partners', "Partner {$partner->partner_code} updated contact profile", $partner);

        return back()->with('success', 'Your partner profile has been updated.');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::record('partner_password_updated', 'auth', 'Partner changed account password', $user);

        return back()->with('success', 'Your password has been updated.');
    }
}
