<?php

namespace App\Http\Controllers\Customer;

use App\Exceptions\NcmApiException;
use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Services\NcmLocationResolver;
use App\Services\NcmShipmentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CustomerCheckoutController extends Controller
{
    public function create(NcmShipmentService $shipments, NcmLocationResolver $resolver)
    {
        if (settings('cart_enabled') !== '1') {
            return back()->with('error', 'Shopping cart is currently disabled.');
        }

        $cartItems = CartItem::where('user_id', Auth::id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(fn ($item) => $item->subtotal);

        $addresses = Auth::user()->addresses()
            ->orderByDesc('is_default')
            ->orderByDesc('updated_at')
            ->get();

        $ncmEnabled = $shipments->isEnabled();
        $originBranch = $ncmEnabled ? $shipments->defaultFromBranch() : null;
        $shopLocation = $shipments->shopLocation();

        // When NCM is disabled the store falls back to its own (free) delivery,
        // so checkout stays available and no courier API calls are made.
        $deliveryConfigured = ! $ncmEnabled || $originBranch !== null;

        $addresses->each(function ($address) use ($ncmEnabled, $originBranch, $shipments, $resolver) {
            $address->setAttribute('ncm_rate', null);
            $address->setAttribute('ncm_error', null);
            $address->setAttribute('ncm_branch_name', null);
            $address->setAttribute('ncm_resolved_destination', null);

            if (! $ncmEnabled) {
                return;
            }

            if (! $originBranch) {
                $address->setAttribute('ncm_error', 'The store pickup branch is not configured yet.');

                return;
            }

            try {
                $destination = $resolver->resolve($address);

                if ($destination === null) {
                    $address->setAttribute('ncm_error', 'NCM delivery is currently not available for this location.');

                    return;
                }

                $destinationBranch = $destination['name'];
                $address->setAttribute('ncm_branch_name', $destinationBranch);
                $address->setAttribute('ncm_resolved_destination', $destinationBranch);

                $address->setAttribute('ncm_rate', $shipments->shippingRate($originBranch, $destinationBranch));
            } catch (NcmApiException $e) {
                Log::warning('NCM shipping rate failed during checkout page load', $e->logContext());
                $address->setAttribute('ncm_error', 'Unable to verify NCM delivery availability right now. Please try again later.');
            }

            if ($address->ncm_rate === null && $address->ncm_error === null) {
                $address->setAttribute('ncm_error', 'Unable to calculate the delivery charge right now. Please try again.');
            }
        });

        $selectedAddress = $addresses->firstWhere('is_default', true) ?? $addresses->first();

        $shipping = $ncmEnabled ? $selectedAddress?->ncm_rate : 0;
        $total = $subtotal + ($shipping ?? 0);

        return view('customer.checkout.index', compact(
            'cartItems', 'subtotal', 'shipping', 'total', 'addresses',
            'ncmEnabled', 'originBranch', 'shopLocation', 'deliveryConfigured'
        ));
    }
}
