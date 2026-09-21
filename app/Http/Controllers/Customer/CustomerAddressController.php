<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAddressController extends Controller
{
    protected function ownedAddresses()
    {
        return Address::where('user_id', Auth::id());
    }

    protected function ownedAddress(int $id)
    {
        return $this->ownedAddresses()->findOrFail($id);
    }

    public function index()
    {
        $addresses = $this->ownedAddresses()->orderByDesc('is_default')->orderByDesc('updated_at')->get();

        return view('customer.addresses.index', compact('addresses'));
    }

    public function store(Request $request)
    {
        $data = $this->validateAddress($request);

        $hasAddress = $this->ownedAddresses()->exists();

        $address = Address::create([
            'user_id' => Auth::id(),
            'label' => $data['label'] ?? 'Home',
            'address_line_1' => $data['address_line_1'],
            'address_line_2' => $data['address_line_2'] ?? null,
            'city' => $data['city'],
            'state' => $data['state'],
            'postal_code' => $data['postal_code'] ?? null,
            'country' => $data['country'],
            'is_default' => ! $hasAddress,
        ]);

        return redirect()->route('customer.addresses')
            ->with('success', 'Delivery address added successfully.');
    }

    public function update(Request $request, Address $address)
    {
        $this->authorizeOwnership($address);

        $data = $this->validateAddress($request);

        $address->update([
            'label' => $data['label'] ?? 'Home',
            'address_line_1' => $data['address_line_1'],
            'address_line_2' => $data['address_line_2'] ?? null,
            'city' => $data['city'],
            'state' => $data['state'],
            'postal_code' => $data['postal_code'] ?? null,
            'country' => $data['country'],
        ]);

        return redirect()->route('customer.addresses')
            ->with('success', 'Delivery address updated successfully.');
    }

    public function destroy(Request $request, Address $address)
    {
        $this->authorizeOwnership($address);

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = $this->ownedAddresses()->orderByDesc('updated_at')->first();
            if ($next) {
                $next->update(['is_default' => true]);
            }
        }

        return redirect()->route('customer.addresses')
            ->with('success', 'Delivery address removed.');
    }

    public function setDefault(Request $request, Address $address)
    {
        $this->authorizeOwnership($address);

        $this->ownedAddresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Default delivery address updated.');
    }

    protected function validateAddress(Request $request)
    {
        return $request->validate([
            'label' => ['nullable', 'string', 'max:50'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
        ]);
    }

    protected function authorizeOwnership(Address $address): void
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
