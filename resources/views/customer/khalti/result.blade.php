@extends('customer.layouts.app')

@section('title', 'Payment Result')

@section('content')
<div class="min-h-screen bg-dark py-12">
    <div class="max-w-md w-full mx-auto px-4">
        <div class="card p-8 text-center">

            @if(session('success'))
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 rounded-full bg-emerald-50 flex items-center justify-center">
                        <svg class="w-10 h-10 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-charcoal mb-2 font-serif">Payment Successful</h1>
                <p class="text-sm text-charcoal-light mb-4">Your payment has been confirmed and your order is being processed.</p>
            @elseif(session('error'))
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center">
                        <svg class="w-10 h-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                        </svg>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-charcoal mb-2 font-serif">Payment Failed</h1>
                <p class="text-sm text-charcoal-light mb-4">{{ session('error') }}</p>
            @else
                <h1 class="text-2xl font-bold text-charcoal mb-2 font-serif">Order #{{ $order->order_number }}</h1>
            @endif

            <div class="text-left rounded-btn bg-dark-100 border border-border p-5 space-y-3 mb-6">
                <div class="flex justify-between">
                    <span class="text-sm text-charcoal-light">Order No.</span>
                    <span class="text-sm font-semibold text-charcoal">#{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-charcoal-light">Order Total</span>
                    <span class="text-sm font-semibold text-charcoal">Rs. {{ number_format($order->total, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-charcoal-light">Payment Method</span>
                    <span class="text-sm font-semibold text-charcoal uppercase">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-charcoal-light">Payment Status</span>
                    @if($order->payment_status === 'paid')
                        <span class="text-sm font-semibold text-emerald-600 uppercase">Paid</span>
                    @elseif($order->payment_status === 'failed')
                        <span class="text-sm font-semibold text-red-600 uppercase">Failed</span>
                    @else
                        <span class="text-sm font-semibold text-amber-600 uppercase">{{ $order->payment_status }}</span>
                    @endif
                </div>
                @if($order->khalti_tidx)
                    <div class="flex justify-between">
                        <span class="text-sm text-charcoal-light">Khalti Transaction ID</span>
                        <span class="text-sm font-semibold text-charcoal">{{ $order->khalti_tidx }}</span>
                    </div>
                @endif
            </div>

            <div class="space-y-3">
                <a href="{{ route('customer.orders.show', $order) }}" class="btn-primary w-full py-3">
                    View Order Details
                </a>
                @if($order->payment_status !== 'paid')
                    <a href="{{ route('customer.khalti.pay', $order) }}" class="btn-outline w-full py-3">
                        Retry Payment
                    </a>
                @endif
                <a href="{{ route('customer.orders') }}" class="btn-ghost w-full py-3">
                    Back to My Orders
                </a>
            </div>
        </div>
    </div>
</div>
@endsection