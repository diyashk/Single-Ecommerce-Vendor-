{{-- Mobile Bottom Navigation --}}
@php
    $navCount = 3
        + (settings('wishlist_enabled') === '1' ? 1 : 0)
        + (settings('cart_enabled') === '1' ? 1 : 0);
    $navCols = $navCount === 5 ? 'grid-cols-5' : ($navCount === 4 ? 'grid-cols-4' : 'grid-cols-3');
@endphp
<nav class="fixed bottom-0 left-0 right-0 z-40 bg-dark-100/95 backdrop-blur-md border-t border-border/40 lg:hidden">
    <div class="grid {{ $navCols }} h-16">
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition-colors {{ request()->routeIs('home') ? 'text-gold' : 'text-charcoal-300' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
            Home
        </a>
        <a href="{{ route('shop') }}" class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition-colors {{ request()->routeIs('shop*') ? 'text-gold' : 'text-charcoal-300' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.015A3.001 3.001 0 0021 9.35m-18 0V6a3 3 0 013-3h9a3 3 0 013 3v3.35"/></svg>
            Shop
        </a>
        @if(settings('wishlist_enabled') === '1')
        <a href="{{ route('customer.wishlist') }}" class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition-colors {{ request()->routeIs('customer.wishlist*') ? 'text-gold' : 'text-charcoal-300' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
            Wishlist
        </a>
        @endif
        @if(settings('cart_enabled') === '1')
        <a href="{{ route('customer.cart') }}" class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition-colors relative {{ request()->routeIs('customer.cart*') ? 'text-gold' : 'text-charcoal-300' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
            Cart
        </a>
        @endif
        <a href="{{ route('customer.dashboard') }}" class="flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition-colors {{ request()->routeIs('customer.dashboard') || request()->routeIs('customer.profile*') ? 'text-gold' : 'text-charcoal-300' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
            Account
        </a>
    </div>
</nav>
