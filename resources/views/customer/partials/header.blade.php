<header class="sticky top-0 z-40 bg-dark-100/95 backdrop-blur-md border-b border-border/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-[72px]">

            {{-- Mobile Menu Toggle --}}
            <button @click="mobileMenuOpen = true" class="lg:hidden btn-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
            </button>

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="font-heading text-xl lg:text-2xl font-bold tracking-[0.08em] text-charcoal">TECH SPOT</span>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}"
                   class="px-4 py-2 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('home') ? 'text-gold bg-gold-50' : 'text-charcoal-light hover:text-charcoal hover:bg-dark-200' }}">
                    Home
                </a>
                <a href="{{ route('shop') }}"
                   class="px-4 py-2 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('shop*') ? 'text-gold bg-gold-50' : 'text-charcoal-light hover:text-charcoal hover:bg-dark-200' }}">
                    Shop
                </a>
                <a href="{{ route('categories') }}"
                   class="px-4 py-2 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('categories*') ? 'text-gold bg-gold-50' : 'text-charcoal-light hover:text-charcoal hover:bg-dark-200' }}">
                    Categories
                </a>
                <a href="{{ route('shop', ['sort' => 'newest']) }}"
                   class="px-4 py-2 text-sm font-medium rounded-btn transition-colors text-charcoal-light hover:text-charcoal hover:bg-dark-200">
                    New Arrivals
                </a>
                <a href="{{ route('customer.orders') }}"
                   class="px-4 py-2 text-sm font-medium rounded-btn transition-colors {{ request()->routeIs('customer.orders*') ? 'text-gold bg-gold-50' : 'text-charcoal-light hover:text-charcoal hover:bg-dark-200' }}">
                    Order Tracker
                </a>
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-1">
                {{-- Search --}}
                <button @click="searchOpen = true" class="btn-icon relative group" title="Search">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </button>

                {{-- Wishlist --}}
                @auth
                @if(settings('wishlist_enabled') === '1')
                <a href="{{ route('customer.wishlist') }}" class="btn-icon relative group hidden sm:flex" title="Wishlist">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                    @php $wlCount = Auth::user()->wishlists()->count(); @endphp
                    @if($wlCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-gold text-white text-[9px] font-bold rounded-full flex items-center justify-center">{{ $wlCount > 9 ? '9+' : $wlCount }}</span>
                    @endif
                </a>
                @endif
                @endauth

                {{-- Cart --}}
                @if(settings('cart_enabled') === '1')
                <a href="{{ route('customer.cart') }}" class="btn-icon relative group" title="Cart">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                    </svg>
                    @auth
                    @php $cartCount = Auth::user()->cartItems()->count(); @endphp
                    @if($cartCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-gold text-white text-[9px] font-bold rounded-full flex items-center justify-center">{{ $cartCount > 9 ? '9+' : $cartCount }}</span>
                    @endif
                    @endauth
                </a>
                @endif

                {{-- Theme Toggle (guests) --}}
                @guest
                <button
                    class="btn-icon relative group"
                    title="Toggle theme"
                    @click="window.TsTheme.cycle()"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                    </svg>
                </button>
                @endguest

                {{-- Account --}}
                @auth
                <div x-data="{ open: false }" class="relative hidden sm:block">
                    <button @click="open = !open" class="btn-icon relative">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                        </svg>
                    </button>
                    <div x-show="open" @click.away="open = false"
                         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-56 bg-dark-100 rounded-card shadow-elevated border border-border/50 py-2 z-50" style="display: none;">
                        <div class="px-4 py-3 border-b border-border/40">
                            <p class="text-sm font-semibold text-charcoal">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-charcoal-light mt-0.5">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-charcoal-light hover:text-charcoal hover:bg-dark-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('customer.orders') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-charcoal-light hover:text-charcoal hover:bg-dark-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
                            My Orders
                        </a>
                        <a href="{{ route('customer.profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-charcoal-light hover:text-charcoal hover:bg-dark-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            Profile
                        </a>
                        <a href="{{ route('customer.settings') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-charcoal-light hover:text-charcoal hover:bg-dark-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Settings
                        </a>
                        <div class="my-1 border-t border-border/40"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-2.5 w-full px-4 py-2.5 text-sm text-charcoal-light hover:text-red-600 hover:bg-red-50/50 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex btn-primary text-xs px-4 py-2">Sign In</a>
                @endauth
            </div>
        </div>
    </div>
</header>
