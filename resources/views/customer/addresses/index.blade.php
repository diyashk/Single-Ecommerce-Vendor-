@extends('customer.layouts.app')

@section('title', 'Delivery Addresses')

@section('content')
<section class="py-12 bg-dark min-h-screen" x-data="{ addOpen: {{ $errors->any() ? 'true' : 'false' }} }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center space-x-2 text-sm text-charcoal-light mb-8">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('customer.settings') }}" class="hover:text-gold transition-colors">Settings</a>
            <span>/</span>
            <span class="text-charcoal font-medium">Delivery Addresses</span>
        </nav>

        {{-- Page Title --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-charcoal">📍 Delivery Addresses</h1>
                <p class="text-charcoal-light mt-1">Your saved delivery locations. One default is selected at checkout.</p>
            </div>
            <button @click="addOpen = true" class="btn-primary text-sm px-5 py-2.5 inline-flex items-center gap-2 self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add New Address
            </button>
        </div>

        @if(session('success'))
            <div class="mb-6 px-5 py-4 rounded-btn bg-emerald-50 border border-emerald-200 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-6 px-5 py-4 rounded-btn bg-red-50 border border-red-200 text-sm text-red-600">{{ session('error') }}</div>
        @endif

        {{-- Address List --}}
        @if($addresses->count())
        <div class="space-y-5">
            @foreach($addresses as $address)
            <div class="card p-6" x-data="{ editOpen: false }">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-dark-100 flex items-center justify-center flex-shrink-0">
                            @if($address->label === 'Office')
                                <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                            @else
                                <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                            @endif
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-heading font-semibold text-charcoal">{{ $address->label }}</span>
                                @if($address->is_default)
                                <span class="badge-gold text-[10px] uppercase tracking-wider">Default</span>
                                @endif
                            </div>
                            <div class="mt-1.5 space-y-0.5 text-sm text-charcoal-light">
                                <p>{{ $address->address_line_1 }}{{ $address->address_line_2 ? ', ' . $address->address_line_2 : '' }}</p>
                                <p>{{ $address->city }}{{ $address->state ? ', ' . $address->state : '' }}</p>
                                <p>{{ $address->country }}{{ $address->postal_code ? ' — ' . $address->postal_code : '' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2 flex-wrap shrink-0">
                        @if(!$address->is_default)
                        <form action="{{ route('customer.addresses.default', $address) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-ghost text-xs px-3 py-2">Set as Default</button>
                        </form>
                        @endif
                        <button @click="editOpen = !editOpen" class="btn-secondary text-xs px-3 py-2">Edit</button>
                        <form action="{{ route('customer.addresses.destroy', $address) }}" method="POST"
                              onsubmit="return confirm('Remove this delivery address?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-ghost text-red-600 hover:bg-red-50 text-xs px-3 py-2">Delete</button>
                        </form>
                    </div>
                </div>

                {{-- Inline Edit Form --}}
                <div class="mt-5">
                    <div x-show="editOpen" x-cloak x-transition class="border-t border-border pt-5">
                        <h4 class="text-sm font-semibold text-charcoal mb-4">Edit {{ $address->label }} address</h4>
                        <form method="POST" action="{{ route('customer.addresses.update', $address) }}">
                            @method('PATCH')
                            @include('customer.addresses._form', ['address' => $address])
                            <div class="flex items-center gap-3 mt-6">
                                <button type="submit" class="btn-primary text-sm px-5 py-2.5">Save Changes</button>
                                <button type="button" @click="editOpen = false" class="btn-ghost text-sm">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="card p-12 text-center">
            <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-dark-100 flex items-center justify-center">
                <svg class="w-10 h-10 text-charcoal-light" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
            </div>
            <h2 class="text-xl font-bold text-charcoal mb-2">No delivery addresses yet</h2>
            <p class="text-charcoal-light mb-6 max-w-sm mx-auto">Add a delivery address — it's required before placing an order.</p>
            <button @click="addOpen = true" class="btn-primary text-sm px-6 py-2.5 inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add New Address
            </button>
        </div>
        @endif

        {{-- Add Address Modal --}}
        <div x-show="addOpen" x-cloak class="fixed inset-0 z-[60]"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="absolute inset-0 bg-charcoal/40 backdrop-blur-sm" @click="addOpen = false"></div>
            <div class="relative min-h-full flex items-center justify-center p-4">
                <div class="w-full max-w-lg bg-dark-100 rounded-card shadow-elevated border border-border p-6 md:p-8 max-h-[90vh] overflow-y-auto"
                     x-show="addOpen"
                     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-charcoal">Add New Address</h3>
                        <button @click="addOpen = false" class="btn-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('customer.addresses.store') }}">
                        @include('customer.addresses._form', ['address' => null])
                        <div class="flex items-center gap-3 mt-6">
                            <button type="submit" class="btn-primary">Save Address</button>
                            <button type="button" @click="addOpen = false" class="btn-ghost">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
