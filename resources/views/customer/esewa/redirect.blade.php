@extends('customer.layouts.app')

@section('title', 'Redirecting to eSewa')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-dark py-12">
    <div class="max-w-md w-full mx-auto px-4 text-center">
        <div class="card p-8">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 rounded-full bg-gold-50 flex items-center justify-center">
                    <svg class="w-8 h-8 text-gold animate-spin" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 0115 0m-7.5-7.5v6m3-3l-3 3m0 0l-3-3m3 3v6" />
                    </svg>
                </div>
            </div>
            <h1 class="text-2xl font-bold text-charcoal mb-2">Redirecting to eSewa…</h1>
            <p class="text-sm text-charcoal-light mb-6">Please wait while we securely transfer you to eSewa to complete your payment.</p>
            <form id="esewa-pay-form" method="POST" action="{{ $paymentUrl }}" class="hidden">
                @foreach($fields as $name => $value)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endforeach
            </form>
            <button type="button" onclick="document.getElementById('esewa-pay-form').submit();" class="btn-primary w-full py-3">
                Continue to eSewa Payment
            </button>
            <p class="text-xs text-charcoal-light mt-4">If you are not redirected automatically, click the button above.</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(function () {
            document.getElementById('esewa-pay-form').submit();
        }, 1500);
    });
</script>
@endpush
@endsection