<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminProfileController extends Controller
{
    /**
     * Display Profile & Settings Page.
     */
    public function index()
    {
        $user = Auth::user();
        $activityLogs = ActivityLog::where('user_id', $user->id)->latest()->take(10)->get();
        $allUsers = $user->isAdmin() ? User::latest()->get() : collect();

        return view('admin.profile', compact('user', 'activityLogs', 'allUsers'));
    }

    /**
     * Update Profile Info.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'Updated Profile',
            'module' => 'User Profile',
            'description' => 'Updated administrator name or email address',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Profile details updated successfully!');
    }

    /**
     * Update User Password.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'Changed Password',
            'module' => 'Security',
            'description' => 'Successfully updated account authentication password',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Password updated successfully!');
    }
}
