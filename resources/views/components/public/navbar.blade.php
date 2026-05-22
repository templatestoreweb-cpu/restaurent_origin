<nav
    x-data="{
        open: false,
        scrolled: false,
        cartCount: 0,
        init() {
            window.addEventListener('scroll', () => { this.scrolled = window.scrollY > 50; });
            this.fetchCartCount();
            window.addEventListener('cart-updated', () => this.fetchCartCount());
        },
        fetchCartCount() {
            fetch('/cart/count').then(r => r.json()).then(d => { this.cartCount = d.count; });
        }
    }"
    :class="scrolled ? 'bg-white/95 dark:bg-charcoal-950/95 backdrop-blur-md shadow-md py-3' : 'bg-black/40 backdrop-blur-sm py-5'"
    class="fixed top-0 left-0 right-0 z-40 transition-all duration-500"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-gold-400 to-gold-600 rounded-full flex items-center justify-center shadow-gold group-hover:shadow-gold-lg transition-shadow duration-300">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>
                </div>
                <div>
                    <span class="font-display text-xl font-semibold tracking-wide"
                          :class="scrolled ? 'text-charcoal-900 dark:text-white' : 'text-white'">
                        {{ \App\Models\Setting::get('restaurant_name', config('app.name')) }}
                    </span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex items-center gap-1">
                @php
                    $navLinks = [
                        ['route' => 'home',          'label' => 'Home'],
                        ['route' => 'menu.index',    'label' => 'Menu'],
                        ['route' => 'reservation.index','label' => 'Reservations'],
                        ['route' => 'events.index',  'label' => 'Events'],
                        ['route' => 'gallery.index', 'label' => 'Gallery'],
                        ['route' => 'blog.index',    'label' => 'Blog'],
                        ['route' => 'about',         'label' => 'About'],
                        ['route' => 'contact.index', 'label' => 'Contact'],
                    ];
                @endphp
                @foreach($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="relative px-4 py-2 text-sm font-medium transition-colors duration-200 rounded-lg group
                          {{ request()->routeIs($link['route']) ? 'text-gold-500' : '' }}"
                   :class="scrolled ? 'text-charcoal-700 dark:text-charcoal-200 hover:text-gold-500 dark:hover:text-gold-400' : 'text-white/90 hover:text-white'">
                    {{ $link['label'] }}
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 h-0.5 bg-gold-500 transition-all duration-300
                                 {{ request()->routeIs($link['route']) ? 'w-4' : 'w-0 group-hover:w-4' }}"></span>
                </a>
                @endforeach
            </div>

            {{-- Right Actions --}}
            <div class="flex items-center gap-2">

                {{-- Dark Mode Toggle --}}
                <button @click="darkMode = !darkMode"
                        class="p-2 rounded-full transition-colors duration-200"
                        :class="scrolled ? 'text-charcoal-600 dark:text-charcoal-300 hover:bg-charcoal-100 dark:hover:bg-charcoal-800' : 'text-white/80 hover:text-white hover:bg-white/10'">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>

                {{-- Cart Button --}}
                <button @click="$dispatch('open-cart')"
                        class="relative p-2 rounded-full transition-colors duration-200"
                        :class="scrolled ? 'text-charcoal-600 dark:text-charcoal-300 hover:bg-charcoal-100 dark:hover:bg-charcoal-800' : 'text-white/80 hover:text-white hover:bg-white/10'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span x-show="cartCount > 0" x-text="cartCount"
                          class="absolute -top-1 -right-1 w-5 h-5 bg-gold-500 text-white text-xs font-bold rounded-full flex items-center justify-center animate-pulse-gold"></span>
                </button>

                {{-- Auth --}}
                @auth
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-full transition-colors duration-200"
                            :class="scrolled ? 'hover:bg-charcoal-100 dark:hover:bg-charcoal-800' : 'hover:bg-white/10'">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}"
                             class="w-8 h-8 rounded-full object-cover border-2 border-gold-400">
                    </button>
                    <div x-show="open" @click.away="open = false"
                         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
                         x-transition:leave="transition ease-in duration-150" x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 bg-white dark:bg-charcoal-900 rounded-xl shadow-lg border border-charcoal-100 dark:border-charcoal-800 overflow-hidden">
                        <div class="px-4 py-3 border-b border-charcoal-100 dark:border-charcoal-800">
                            <p class="text-sm font-semibold text-charcoal-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-charcoal-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-charcoal-700 dark:text-charcoal-200 hover:bg-gold-50 dark:hover:bg-charcoal-800 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            Admin Dashboard
                        </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}"
                   class="hidden md:inline-flex items-center gap-2 px-5 py-2 rounded-full text-sm font-semibold transition-all duration-300 border
                          {{ request()->routeIs('home') && !request()->is('admin*') ? 'border-white/30 text-white hover:bg-white hover:text-charcoal-900' : 'border-gold-500 text-gold-600 dark:text-gold-400 hover:bg-gold-500 hover:text-white' }}">
                    Sign In
                </a>
                @endauth

                {{-- Reserve Button --}}
                <a href="{{ route('reservation.index') }}"
                   class="hidden md:inline-flex items-center gap-2 px-5 py-2 bg-gold-500 hover:bg-gold-600 text-white rounded-full text-sm font-semibold transition-all duration-300 shadow-gold hover:shadow-gold-lg transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Reserve
                </a>

                {{-- Mobile Menu Toggle --}}
                <button @click="open = !open" class="lg:hidden p-2 rounded-lg transition-colors"
                        :class="scrolled ? 'text-charcoal-700 dark:text-charcoal-200' : 'text-white'">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0 -translate-y-4"
         class="lg:hidden mt-2 mx-4 bg-white dark:bg-charcoal-900 rounded-2xl shadow-xl border border-charcoal-100 dark:border-charcoal-800 overflow-hidden">
        <div class="p-4 space-y-1">
            @foreach($navLinks as $link)
            <a href="{{ route($link['route']) }}"
               class="flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-colors
                      {{ request()->routeIs($link['route']) ? 'bg-gold-50 dark:bg-gold-900/20 text-gold-600 dark:text-gold-400' : 'text-charcoal-700 dark:text-charcoal-200 hover:bg-charcoal-50 dark:hover:bg-charcoal-800' }}">
                {{ $link['label'] }}
            </a>
            @endforeach
        </div>
        <div class="p-4 border-t border-charcoal-100 dark:border-charcoal-800 flex gap-3">
            @guest
            <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 border border-gold-500 text-gold-600 rounded-xl text-sm font-semibold hover:bg-gold-50 transition-colors">Sign In</a>
            @endguest
            <a href="{{ route('reservation.index') }}" class="flex-1 text-center py-2.5 bg-gold-500 text-white rounded-xl text-sm font-semibold hover:bg-gold-600 transition-colors">Reserve a Table</a>
        </div>
    </div>
</nav>
