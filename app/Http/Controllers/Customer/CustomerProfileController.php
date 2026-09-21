<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerProfileController extends Controller
{
    public function edit()
    {
        return view('customer.profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'phone_country_code' => 'nullable|string|max:6',
            'phone' => 'nullable|string|max:15|regex:/^[0-9 \-]*$/',
        ]);

        $phone = null;
        if ($request->filled('phone_country_code') || $request->filled('phone')) {
            $code = trim((string) $request->phone_country_code);
            $number = trim(preg_replace('/[^0-9]/', '', (string) $request->phone));
            $phone = $number ? trim($code.' '.$number) : null;
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $phone,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }
}
