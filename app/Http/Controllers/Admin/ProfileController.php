<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the admin's profile.
     */
    public function index()
    {
        $user = Auth::user()->load(['roles', 'state', 'district', 'city', 'pincode']);
        $states = State::where('is_active', 1)->get();
        $profileCompletion = $this->profileCompletion($user);

        return view('admin.profile.index', compact('user', 'states', 'profileCompletion'));
    }

    /**
     * Show the form for editing the profile.
     */
    public function edit()
    {
        $user = Auth::user()->load(['roles', 'state', 'district', 'city', 'pincode']);
        $states = State::where('is_active', 1)->get();
        return view('admin.profile.edit', compact('user', 'states'));
    }

    /**
     * Calculate profile completeness percentage from available fields.
     */
    private function profileCompletion(User $user): int
    {
        $fields = [
            $user->name,
            $user->email,
            $user->mobile,
            $user->image,
            $user->address,
            $user->state_id,
            $user->district_id,
            $user->city_id,
            $user->gender,
            $user->dob,
        ];

        $filled = collect($fields)->filter(fn ($value) => filled($value))->count();

        return (int) round(($filled / count($fields)) * 100);
    }

    /**
     * Update the admin's profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'mobile' => 'required|digits:10|unique:users,mobile,' . $user->id,
            'address' => 'nullable|string|max:500',
            'state_id' => 'nullable|exists:states,id',
            'district_id' => 'nullable|exists:districts,id',
            'city_id' => 'nullable|exists:cities,id',
            'pincode_id' => 'nullable|exists:pincodes,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $data = $request->only(['name', 'email', 'mobile', 'address', 'state_id', 'district_id', 'city_id', 'pincode_id']);

            // Handle profile image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($user->image && Storage::disk('public')->exists($user->image)) {
                    Storage::disk('public')->delete($user->image);
                }
                $data['image'] = $request->file('image')->store('users', 'public');
            }

            $user->update($data);

            return redirect()->route('admin.profile.index', ['edit' => 1])
                ->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update profile: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Update the admin's password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->route('admin.profile.index', ['edit' => 1])
                ->with('error', 'Current password is incorrect.');
        }

        try {
            $user->update([
                'password' => Hash::make($request->password),
                'password1' => EncryptDecrypt("encrypt", $request->password),
            ]);

            return redirect()->route('admin.profile.index', ['edit' => 1])
                ->with('success', 'Password changed successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.profile.index', ['edit' => 1])
                ->with('error', 'Failed to change password: ' . $e->getMessage());
        }
    }
}
