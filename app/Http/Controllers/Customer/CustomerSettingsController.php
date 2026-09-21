<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerSettingsController extends Controller
{
    public function index()
    {
        return view('customer.settings.index', [
            'user' => auth()->user(),
            'addresses' => auth()->user()->addresses()
                ->orderByDesc('is_default')
                ->orderByDesc('updated_at')
                ->get(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'theme_preference' => ['required', Rule::in(['light', 'dark', 'system'])],
        ]);

        auth()->user()->update($data);

        return back()->with('success', 'Preferences updated successfully.');
    }
}
