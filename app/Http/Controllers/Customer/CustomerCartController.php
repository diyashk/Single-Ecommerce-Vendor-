<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerCartController extends Controller
{
    public function index()
    {
        if (settings('cart_enabled') !== '1') {
            return back()->with('error', 'Shopping cart is currently disabled.');
        }

        $cartItems = CartItem::where('user_id', Auth::id())
            ->with('product')
            ->get();

        $subtotal = $cartItems->sum(fn ($item) => $item->subtotal);
        $total = $subtotal;

        return view('customer.cart.index', compact('cartItems', 'subtotal', 'total'));
    }

    public function store(Request $request)
    {
        if (settings('cart_enabled') !== '1') {
            return back()->with('error', 'Shopping cart is currently disabled.');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            $newQty = $cartItem->quantity + $request->quantity;
            if ($newQty > $product->stock) {
                return back()->with('error', 'Cannot add more than available stock.');
            }
            $cartItem->update(['quantity' => $newQty]);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return back()->with('success', 'Product added to cart.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if (settings('cart_enabled') !== '1') {
            return back()->with('error', 'Shopping cart is currently disabled.');
        }

        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($request->quantity > $cartItem->product->stock) {
            return back()->with('error', 'Requested quantity exceeds available stock.');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(CartItem $cartItem)
    {
        if (settings('cart_enabled') !== '1') {
            return back()->with('error', 'Shopping cart is currently disabled.');
        }

        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        if (settings('cart_enabled') !== '1') {
            return back()->with('error', 'Shopping cart is currently disabled.');
        }

        CartItem::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Your cart has been cleared.');
    }
}
