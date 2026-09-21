@extends('customer.layouts.app')

@section('title', 'Profile')

@section('content')
@php
    $storedPhone = (string) (auth()->user()?->phone ?? '');
    $storedPhone = trim($storedPhone);
    $storedCode = old('phone_country_code', Str::startsWith($storedPhone, '+') ? Str::before($storedPhone, ' ') : '');
    $defaultCode = $storedCode !== '' ? $storedCode : '+977';
    $defaultNumber = old('phone', Str::startsWith($storedPhone, '+') ? Str::after($storedPhone, ' ') : $storedPhone);
@endphp
<section class="py-12 bg-dark min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center space-x-2 text-sm text-charcoal-light mb-8">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <span class="text-charcoal font-medium">Profile</span>
        </nav>

        {{-- Page Title --}}
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-charcoal">Profile</h1>
            <p class="text-charcoal-light mt-1">Manage your personal information.</p>
        </div>

        <div class="card p-8 md:p-10">
            <h3 class="text-lg font-bold text-charcoal mb-8">Personal Information</h3>

            <form action="{{ route('customer.profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="space-y-6">
                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-charcoal mb-1.5">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                            class="input-field w-full @error('name') border-red-400 @enderror"
                            placeholder="Enter your full name" required autocomplete="name">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-charcoal mb-1.5">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                            class="input-field w-full @error('email') border-red-400 @enderror"
                            placeholder="Enter your email" required autocomplete="email">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="block text-sm font-medium text-charcoal mb-1.5">Phone Number</label>
                        <div class="flex gap-2">
                            <select name="phone_country_code" id="phone_country_code"
                                    class="input-field sm:w-32 w-24 @error('phone_country_code') border-red-400 @enderror">
                                @foreach(['+977' => 'Nepal (+977)', '+91' => 'India (+91)', '+880' => 'Bangladesh (+880)', '+92' => 'Pakistan (+92)', '+86' => 'China (+86)', '+81' => 'Japan (+81)', '+82' => 'South Korea (+82)', '+1' => 'US/Canada (+1)', '+44' => 'UK (+44)', '+49' => 'Germany (+49)', '+61' => 'Australia (+61)', '+971' => 'UAE (+971)'] as $code => $label)
                                <option value="{{ $code }}" {{ $defaultCode === $code ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <input type="text" id="phone" name="phone" value="{{ $defaultNumber }}"
                                class="input-field flex-1 @error('phone') border-red-400 @enderror"
                                placeholder="9800000000" autocomplete="tel-national">
                        </div>
                        @error('phone_country_code')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" class="btn-primary">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>
@endsection
