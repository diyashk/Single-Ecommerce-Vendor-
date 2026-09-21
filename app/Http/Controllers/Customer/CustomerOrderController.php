<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Jobs\CreateNcmShipment;
use App\Models\Address;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\InvoiceService;
use App\Services\NcmLocationResolver;
use App\Services\NcmShipmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->where('hidden_from_customer', false)
            ->with(['items.product.category'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeCustomerOrder($order);

        $order->load('items.product');

        return view('customer.orders.show', compact('order'));
    }

    public function checkout(Request $request, NcmLocationResolver $resolver)
    {
        $user = Auth::user();

        if (settings('cart_enabled') !== '1') {
            return back()->with('error', 'Shopping cart is currently disabled.');
        }

        $ncmEnabled = settings('ncm_enabled') === '1';

        $cartItems = CartItem::where('user_id', $user->id)
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'address_id' => 'required|integer',
            'phone_country_code' => 'required|string|max:6',
            'phone' => 'required|string|max:15|regex:/^[0-9][0-9 \-]*$/',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,esewa,khalti',
        ]);

        $address = Address::where('user_id', $user->id)
            ->find($request->address_id);

        if (! $address) {
            return back()->with('error', 'Please select a valid delivery address before placing your order.');
        }

        $phoneNumber = trim($request->phone_country_code.' '.trim(preg_replace('/[^0-9]/', '', $request->phone)));

        $shippingAddress = implode(', ', array_filter([
            $address->address_line_1,
            $address->address_line_2,
            $address->city,
            $address->state,
            $address->postal_code,
            $address->country,
        ]));

        $subtotal = $cartItems->sum(fn ($item) => $item->product->effective_price * $item->quantity);

        $shipping = 0;
        $originBranch = null;
        $destinationBranch = null;

        if ($ncmEnabled) {
            $originBranch = settings('ncm_from_branch');

            if ($originBranch === '') {
                return back()->with('error', 'The store pickup branch is not configured. Please contact the store.');
            }

            try {
                $destination = $resolver->resolve($address);
            } catch (\Throwable $e) {
                Log::warning('NCM location resolution failed at checkout', [
                    'user_id' => $user->id,
                    'address_id' => $address->id,
                    'error' => $e->getMessage(),
                ]);

                return back()->with('error', 'Unable to verify NCM delivery availability right now. Please try again later.');
            }

            if ($destination === null) {
                return back()->with('error', 'NCM delivery is currently not available for this location.');
            }

            $destinationBranch = $destination['name'];

            try {
                $shipping = app(NcmShipmentService::class)->shippingRate($originBranch, $destinationBranch);
            } catch (\Throwable $e) {
                Log::warning('NCM shipping rate failed at checkout', [
                    'user_id' => $user->id,
                    'from_branch' => $originBranch,
                    'to_branch' => $destinationBranch,
                    'error' => $e->getMessage(),
                ]);

                return back()->with('error', 'Unable to calculate the delivery charge right now. Please try again.');
            }

            if ($shipping === null) {
                Log::warning('NCM shipping rate returned no charge at checkout', [
                    'user_id' => $user->id,
                    'from_branch' => $originBranch,
                    'to_branch' => $destinationBranch,
                ]);

                return back()->with('error', 'Unable to calculate the delivery charge right now. Please try again.');
            }
        }

        $total = $subtotal + $shipping;

        $paymentMethod = $request->payment_method;

        $user->update(['phone' => $phoneNumber]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-'.strtoupper(Str::random(8)),
            'total' => $total,
            'shipping' => $shipping,
            'ncm_delivery_charge' => $shipping,
            'ncm_from_branch' => $originBranch,
            'ncm_to_branch' => $destinationBranch,
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentMethod === 'cod' ? 'unpaid' : 'pending',
            'status' => 'pending',
            'shipping_address' => $shippingAddress,
            'city' => $address->city,
            'country' => $address->country,
            'phone' => $phoneNumber,
            'phone_country_code' => $request->phone_country_code,
            'notes' => $request->notes,
        ]);

        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->product->effective_price,
            ]);
        }

        if ($paymentMethod === 'esewa') {
            CartItem::where('user_id', $user->id)->delete();

            return redirect()->route('customer.esewa.pay', $order);
        }

        if ($paymentMethod === 'khalti') {
            CartItem::where('user_id', $user->id)->delete();

            return redirect()->route('customer.khalti.pay', $order);
        }

        $this->applyStockDeduction($order);

        CartItem::where('user_id', $user->id)->delete();

        $order->assignInvoiceNumber();

        if (settings('ncm_enabled') === '1') {
            CreateNcmShipment::dispatch($order->id);
        }

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Order placed successfully! Order number: '.$order->order_number);
    }

    protected function applyStockDeduction(Order $order)
    {
        foreach ($order->items as $item) {
            $item->product->decrement('stock', $item->quantity);
            $item->product->increment('sales_count', $item->quantity);
        }
    }

    protected function restoreStock(Order $order)
    {
        $order->items->each(function ($item) {
            $item->product->increment('stock', $item->quantity);
            $item->product->decrement('sales_count', $item->quantity);
        });
    }

    public function cancel(Order $order)
    {
        $this->authorizeCustomerOrder($order);

        if (settings('order_cancellation') !== '1') {
            return back()->with('error', 'Order cancellation is currently disabled.');
        }

        if (settings('order_cancellation') !== '1') {
            return back()->with('error', 'Order cancellation is currently disabled.');
        }

        if (! in_array($order->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This order can no longer be cancelled.');
        }

        if ($order->payment_status === 'paid') {
            $order->items->each(function ($item) {
                $item->product->increment('stock', $item->quantity);
                $item->product->decrement('sales_count', $item->quantity);
            });
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Order #'.$order->order_number.' has been cancelled.');
    }

    public function destroy(Order $order)
    {
        $this->authorizeCustomerOrder($order);

        if ($order->status !== 'cancelled') {
            return back()->with('error', 'Only cancelled orders can be removed from your order history.');
        }

        $order->update(['hidden_from_customer' => true]);

        return redirect()->route('customer.orders')
            ->with('success', 'Order #'.$order->order_number.' has been removed from your order history.');
    }

    public function updateLocation(Request $request, Order $order, NcmLocationResolver $resolver)
    {
        $this->authorizeCustomerOrder($order);

        if (in_array($order->status, ['cancelled', 'completed'])) {
            return back()->with('error', 'The delivery location can no longer be changed for this order.');
        }

        if ($order->ncm_order_id !== null) {
            return back()->with('error', 'The delivery location cannot be changed because the NCM shipment has already been created.');
        }

        $validated = $request->validate([
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:191',
            'country' => 'required|string|max:191',
        ]);

        $previous = [
            'shipping_address' => $order->shipping_address,
            'city' => $order->city,
            'country' => $order->country,
            'ncm_to_branch' => $order->ncm_to_branch,
        ];

        $order->update([
            'shipping_address' => trim($validated['shipping_address']),
            'city' => trim($validated['city']),
            'country' => trim($validated['country']),
        ]);

        if (settings('ncm_enabled') === '1') {
            try {
                $destination = $resolver->resolveForOrder($order->refresh());
            } catch (\Throwable $e) {
                Log::warning('NCM location re-resolution failed on order update', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage(),
                ]);

                $order->update($previous);

                return back()->with('error', 'Unable to verify NCM delivery availability right now. Please try again later.');
            }

            if ($destination === null) {
                $order->update($previous);

                return back()->with('error', 'NCM delivery is currently not available for the updated location. No changes were saved.');
            }

            $order->update(['ncm_to_branch' => $destination['name']]);
        }

        return back()->with('success', 'Delivery location updated for Order #'.$order->order_number.'.');
    }

    public function updatePhone(Request $request, Order $order)
    {
        $this->authorizeCustomerOrder($order);

        if (in_array($order->status, ['cancelled', 'completed'])) {
            return back()->with('error', 'The contact number can no longer be changed for this order.');
        }

        $validated = $request->validate([
            'phone_country_code' => 'required|string|max:6',
            'phone' => 'required|string|max:15|regex:/^[0-9][0-9 \-]*$/',
        ]);

        $phoneNumber = trim($validated['phone_country_code'].' '.trim(preg_replace('/[^0-9]/', '', $validated['phone'])));

        $order->update([
            'phone' => $phoneNumber,
            'phone_country_code' => $validated['phone_country_code'],
        ]);

        Auth::user()->update(['phone' => $phoneNumber]);

        return back()->with('success', 'Contact number updated for Order #'.$order->order_number.'.');
    }

    protected function authorizeCustomerOrder(Order $order): void
    {
        if ($order->user_id !== Auth::id() || $order->hidden_from_customer) {
            abort(403);
        }
    }

    public function invoice(Order $order, InvoiceService $invoices)
    {
        $this->authorizeCustomerOrder($order);

        if (! $order->invoice_number) {
            abort(404);
        }

        $order->load('items.product');

        return view('invoice.show', [
            'order' => $order,
            'backUrl' => route('customer.orders.show', $order),
            'downloadUrl' => route('customer.orders.invoice-download', $order),
        ]);
    }

    public function invoiceDownload(Order $order, InvoiceService $invoices)
    {
        $this->authorizeCustomerOrder($order);

        if (! $order->invoice_number) {
            abort(404);
        }

        $order->load('items.product');

        return $invoices->download($order);
    }
}
