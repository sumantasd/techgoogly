<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        return view('client.profile', compact('user', 'customer'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'billing_address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);

        $user->update([
            'name' => $data['name'],
            'phone' => $data['phone'] ?? $user->phone,
        ]);

        if ($customer) {
            $customer->update([
                'contact_name' => $data['name'],
                'phone' => $data['phone'] ?? $customer->phone,
                'billing_address' => $data['billing_address'] ?? $customer->billing_address,
                'city' => $data['city'] ?? $customer->city,
                'state' => $data['state'] ?? $customer->state,
                'country' => $data['country'] ?? $customer->country,
            ]);
        }

        ActivityLog::record('client_profile_updated', 'client', "Customer {$user->email} updated profile details", $customer ?? $user);

        return back()->with('success', 'Your profile details have been updated.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();
        $user->update(['password' => Hash::make($request->password)]);

        ActivityLog::record('client_password_updated', 'auth', "Customer {$user->email} changed password", $user);

        return back()->with('success', 'Your password has been updated.');
    }
}
