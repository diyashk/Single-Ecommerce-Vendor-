@extends('customer.layouts.app')

@section('title', 'Settings')

@section('content')
<section class="py-12 bg-dark min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center space-x-2 text-sm text-charcoal-light mb-8">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <span class="text-charcoal font-medium">Settings</span>
        </nav>

        {{-- Page Title --}}
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-charcoal">Settings</h1>
            <p class="text-charcoal-light mt-1">Manage your account preferences.</p>
        </div>

        <div class="space-y-8">

            {{-- Appearance --}}
            <div class="card p-8">
                <h3 class="text-lg font-bold text-charcoal mb-2">Appearance</h3>
                <p class="text-sm text-charcoal-light mb-6">Choose how the store looks on your device.</p>

                <form method="POST" action="{{ route('customer.settings.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-4">
                        @php
                            $options = [
                                'light' => ['Light', 'Clean, bright interface'],
                                'dark' => ['Dark', 'Easy on the eyes, dark surfaces'],
                                'system' => ['System', 'Follow your device settings'],
                            ];
                            $current = $user->theme_preference ?? 'light';
                        @endphp

                        @foreach($options as $value => [$label, $desc])
                            <label class="relative flex items-center gap-4 p-5 rounded-btn bg-dark-100 border border-border transition-colors has-[:checked]:border-gold cursor-pointer">
                                <input type="radio" name="theme_preference" value="{{ $value }}"
                                    class="w-5 h-5 text-gold focus:ring-gold" {{ $current === $value ? 'checked' : '' }}>
                                <div>
                                    <p class="font-semibold text-charcoal">{{ $label }}</p>
                                    <p class="text-sm text-charcoal-light">{{ $desc }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @error('theme_preference')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror

                    <div class="mt-8">
                        <button type="submit" class="btn-primary">
                            Save Preferences
                        </button>
                    </div>
                </form>
            </div>

            {{-- Delivery Location --}}
            <div class="card p-8">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-charcoal mb-2">📍 Delivery Location</h3>
                        <p class="text-sm text-charcoal-light">
                            Manage the delivery addresses used at checkout. Mark one as your default.
                        </p>
                    </div>
                    <a href="{{ route('customer.addresses') }}" class="btn-primary text-sm px-5 py-2.5 shrink-0">
                        Manage Addresses
                    </a>
                </div>

                @if($addresses->count())
                <div class="space-y-3">
                    @foreach($addresses as $address)
                    <div class="flex items-start justify-between gap-4 p-5 rounded-btn bg-dark-100 border border-border">
                        <div class="flex items-start gap-4">
                            <div class="pt-0.5">
                                @if($address->label === 'Office')
                                    <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                                @else
                                    <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                                @endif
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-semibold text-charcoal">{{ $address->label }}</span>
                                    @if($address->is_default)
                                    <span class="badge-gold text-[10px] uppercase tracking-wider">Default</span>
                                    @endif
                                </div>
                                <p class="text-sm text-charcoal-light mt-1">{{ $address->full_address }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="bg-dark-100 border border-border rounded-btn p-6 text-center">
                    <p class="text-sm text-charcoal-light mb-4">You have not added a delivery address yet. A delivery address is required before placing an order.</p>
                    <a href="{{ route('customer.addresses') }}" class="btn-primary text-sm px-5 py-2.5">
                        + Add Delivery Address
                    </a>
                </div>
                @endif
            </div>

            {{-- Notifications --}}
            <div class="card p-8">
                <h3 class="text-lg font-bold text-charcoal mb-2">Notifications</h3>
                <p class="text-sm text-charcoal-light mb-4">
                    We currently send order updates through the checkout experience. Email and promotional
                    notification preferences are not yet available, and will be added when the store gains
                    email/marketing notification channels.
                </p>
                <div class="bg-dark-100 border border-border rounded-btn p-4">
                    <p class="text-sm text-charcoal-light">
                        <span class="font-medium text-charcoal">Order updates</span> — shown on your dashboard and order pages.
                    </p>
                </div>
            </div>

            {{-- Account --}}
            <div class="card p-8">
                <h3 class="text-lg font-bold text-charcoal mb-2">Account</h3>
                <p class="text-sm text-charcoal-light mb-6">
                    Manage your session. You can sign out of this device at any time.
                </p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-dark-100 text-charcoal font-medium text-sm rounded-btn border border-border transition-all duration-200 hover:bg-red-50 hover:text-red-600 hover:border-red-200 active:scale-[0.98]">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>
@endsection
