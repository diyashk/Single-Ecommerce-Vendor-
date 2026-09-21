<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="font-heading text-3xl font-bold text-charcoal">Create Account</h2>
        <p class="text-charcoal-light mt-2 text-sm">Join Tech Spot and start shopping</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="space-y-5">

            {{-- Name --}}
            <div>
                <x-input-label for="name" value="Full Name" class="text-charcoal text-sm font-medium" />
                <x-text-input
                    id="name"
                    name="name"
                    type="text"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    class="input-field mt-1 block w-full"
                    placeholder="John Doe"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            {{-- Email --}}
            <div>
                <x-input-label for="email" value="Email Address" class="text-charcoal text-sm font-medium" />
                <x-text-input
                    id="email"
                    name="email"
                    type="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    class="input-field mt-1 block w-full"
                    placeholder="you@example.com"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            {{-- Password --}}
            <div>
                <x-input-label for="password" value="Password" class="text-charcoal text-sm font-medium" />
                <div class="relative mt-1" x-data="{ show: false }">
                    <x-text-input
                        id="password"
                        name="password"
                        ::type="show ? 'text' : 'password'"
                        required
                        autocomplete="new-password"
                        class="input-field block w-full pr-11"
                        placeholder="Create a strong password"
                    />
                    <button
                        type="button"
                        @click="show = !show"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-charcoal-light hover:text-charcoal transition-colors"
                        tabindex="-1"
                    >
                        <template x-if="!show">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </template>
                        <template x-if="show">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </template>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            {{-- Confirm Password --}}
            <div>
                <x-input-label for="password_confirmation" value="Confirm Password" class="text-charcoal text-sm font-medium" />
                <div class="relative mt-1" x-data="{ show: false }">
                    <x-text-input
                        id="password_confirmation"
                        name="password_confirmation"
                        ::type="show ? 'text' : 'password'"
                        required
                        autocomplete="new-password"
                        class="input-field block w-full pr-11"
                        placeholder="Confirm your password"
                    />
                    <button
                        type="button"
                        @click="show = !show"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-charcoal-light hover:text-charcoal transition-colors"
                        tabindex="-1"
                    >
                        <template x-if="!show">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </template>
                        <template x-if="show">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </template>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
            </div>

            {{-- Terms --}}
            <div>
                <label for="terms" class="inline-flex items-start cursor-pointer group">
                    <input
                        id="terms"
                        type="checkbox"
                        name="terms"
                        required
                        class="mt-0.5 rounded border-border text-gold focus:ring-gold/30 transition"
                    />
                    <span class="ml-2 text-sm text-charcoal-light group-hover:text-charcoal transition-colors leading-snug">
                        I agree to the
                        <a href= "#" class="text-gold hover:text-charcoal font-medium transition-colors" target="_blank">Terms &amp; Conditions</a>
                        and
                        <a href="#" class="text-gold hover:text-charcoal font-medium transition-colors" target="_blank">Privacy Policy</a>
                    </span>
                </label>
                <x-input-error :messages="$errors->get('terms')" class="mt-1.5" />
            </div>

            {{-- Submit --}}
            <div>
                <button type="submit" class="btn-primary w-full flex items-center justify-center gap-2">
                    <span>Create Account</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </button>
            </div>
        </div>
    </form>

    <div class="mt-8 text-center">
        <p class="text-sm text-charcoal-light">
            Already have an account?
            <a href="{{ route('login') }}" class="text-gold hover:text-charcoal font-semibold transition-colors">
                Sign in
            </a>
        </p>
    </div>
</x-guest-layout>
