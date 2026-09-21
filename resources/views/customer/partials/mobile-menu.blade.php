{{-- Mobile Slide-Out Menu --}}
<div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
    {{-- Backdrop --}}
    <div x-show="mobileMenuOpen" x-transition:enter="transition-opacity ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @click="mobileMenuOpen = false" class="absolute inset-0 bg-charcoal/30 backdrop-blur-sm"></div>

    {{-- Panel --}}
    <div x-show="mobileMenuOpen" x-transition:enter="transition-transform ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
         x-transition:leave="transition-transform ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
         class="absolute inset-y-0 left-0 w-[300px] max-w-[85vw] bg-dark-100 shadow-elevated flex flex-col">

        {{-- Close + Logo --}}
        <div class="flex items-center justify-between px-6 h-16 border-b border-border/40">
            <a href="{{ route('home') }}" class="font-heading text-lg font-bold tracking-[0.08em] text-charcoal">TECH SPOT</a>
            <button @click="mobileMenuOpen = false" class="btn-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto py-4 px-4">
            <div class="space-y-1">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('home') ? 'bg-gold-50 text-gold' : 'text-charcoal hover:bg-dark-200' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                    Home
                </a>
                <a href="{{ route('shop') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('shop*') ? 'bg-gold-50 text-gold' : 'text-charcoal hover:bg-dark-200' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.015A3.001 3.001 0 0021 9.35m-18 0V6a3 3 0 013-3h9a3 3 0 013 3v3.35"/></svg>
                    Shop
                </a>
                <a href="{{ route('categories') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('categories*') ? 'bg-gold-50 text-gold' : 'text-charcoal hover:bg-dark-200' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                    Categories
                </a>
                <a href="{{ route('customer.orders') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('customer.orders*') ? 'bg-gold-50 text-gold' : 'text-charcoal hover:bg-dark-200' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                    Order Tracker
                </a>
            </div>

            <div class="my-4 border-t border-border/40"></div>

            @auth
            @if(settings('wishlist_enabled') === '1' || settings('cart_enabled') === '1')
            <p class="px-3 mb-2 text-[11px] font-semibold text-charcoal-300 uppercase tracking-wider">My Shopping</p>
            <div class="space-y-1">
                @if(settings('wishlist_enabled') === '1')
                <a href="{{ route('customer.wishlist') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('customer.wishlist*') ? 'bg-gold-50 text-gold' : 'text-charcoal hover:bg-dark-200' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                    Wishlist
                </a>
                @endif
                @if(settings('cart_enabled') === '1')
                <a href="{{ route('customer.cart') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('customer.cart*') ? 'bg-gold-50 text-gold' : 'text-charcoal hover:bg-dark-200' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                    Cart
                </a>
                @endif
            </div>

            <div class="my-4 border-t border-border/40"></div>
            @endif

            <p class="px-3 mb-2 text-[11px] font-semibold text-charcoal-300 uppercase tracking-wider">Account</p>
            <div class="space-y-1">
                <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('customer.dashboard') ? 'bg-gold-50 text-gold' : 'text-charcoal hover:bg-dark-200' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('customer.orders') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('customer.orders*') ? 'bg-gold-50 text-gold' : 'text-charcoal hover:bg-dark-200' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
                    My Orders
                </a>
                <a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('customer.profile*') ? 'bg-gold-50 text-gold' : 'text-charcoal hover:bg-dark-200' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    Profile
                </a>
                <a href="{{ route('customer.settings') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('customer.settings*') ? 'bg-gold-50 text-gold' : 'text-charcoal hover:bg-dark-200' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Settings
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-3 py-2.5 text-sm font-medium rounded-btn transition-colors text-charcoal hover:bg-red-50 hover:text-red-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                        Sign Out
                    </button>
                </form>
            </div>
            @else
            <div class="space-y-2 px-3">
                <a href="{{ route('login') }}" class="btn-primary w-full text-center text-sm">Sign In</a>
                <a href="{{ route('register') }}" class="btn-secondary w-full text-center text-sm">Create Account</a>
            </div>
            @endauth
        </nav>
    </div>
</div>
