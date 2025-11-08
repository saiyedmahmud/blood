<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $cities = config('cities');
        return view('profile.show', compact('user', 'cities'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:255',
            'city' => 'nullable|string|max:100',
            'blood_group' => ['required', Rule::in(['A+','A-','B+','B-','AB+','AB-','O+','O-'])],
            'last_donation_date' => 'nullable|date|before_or_equal:today',
            'password' => 'nullable|min:6|confirmed',
            'phone_visible' => 'nullable|boolean',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'] ?? null;
        $user->city = $data['city'] ?? null;
        $user->blood_group = $data['blood_group'];
        $user->last_donation_date = $data['last_donation_date'] ?? null;
        $user->phone_visible = $request->has('phone_visible') ? true : false;
        if (!empty($data['password'])) {
            $user->password = \Hash::make($data['password']);
        }
        $user->save();

        return back()->with('success', 'Profile updated.');
    }
}
