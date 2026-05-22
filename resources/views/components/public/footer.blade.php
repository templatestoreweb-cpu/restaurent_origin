<footer class="bg-charcoal-950 text-charcoal-300">
    {{-- Main Footer --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">

            {{-- Brand Column --}}
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-br from-gold-400 to-gold-600 rounded-full flex items-center justify-center shadow-gold">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/></svg>
                    </div>
                    <span class="font-display text-xl font-semibold text-white">{{ \App\Models\Setting::get('restaurant_name', config('app.name')) }}</span>
                </div>
                <p class="text-charcoal-400 text-sm leading-relaxed mb-6">
                    {{ \App\Models\Setting::get('footer_tagline', 'Where every meal is a masterpiece. Experience fine dining crafted with passion and the finest ingredients.') }}
                </p>
                {{-- Social Links --}}
                <div class="flex gap-3">
                    @foreach([
                        ['key' => 'social_facebook', 'icon' => 'M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z'],
                        ['key' => 'social_instagram', 'icon' => 'M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z M4 6a2 2 0 100-4 2 2 0 000 4z'],
                        ['key' => 'social_twitter', 'icon' => 'M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z'],
                    ] as $social)
                    @php $url = \App\Models\Setting::get($social['key']); @endphp
                    @if($url)
                    <a href="{{ $url }}" target="_blank" rel="noopener"
                       class="w-10 h-10 bg-charcoal-800 hover:bg-gold-500 rounded-full flex items-center justify-center transition-colors duration-300 group">
                        <svg class="w-4 h-4 text-charcoal-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $social['icon'] }}"/>
                        </svg>
                    </a>
                    @endif
                    @endforeach
                </div>
            </div>

            {{-- Quick Links --}}
            <div>
                <h4 class="text-white font-semibold mb-6 text-sm tracking-wider uppercase">Quick Links</h4>
                <ul class="space-y-3">
                    @foreach([
                        ['route' => 'home', 'label' => 'Home'],
                        ['route' => 'menu.index', 'label' => 'Our Menu'],
                        ['route' => 'reservation.index', 'label' => 'Reservations'],
                        ['route' => 'events.index', 'label' => 'Events'],
                        ['route' => 'gallery.index', 'label' => 'Gallery'],
                        ['route' => 'about', 'label' => 'About Us'],
                        ['route' => 'blog.index', 'label' => 'Blog'],
                        ['route' => 'contact.index', 'label' => 'Contact'],
                    ] as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" class="text-charcoal-400 hover:text-gold-400 text-sm transition-colors duration-200 flex items-center gap-2 group">
                            <span class="w-0 group-hover:w-3 h-px bg-gold-400 transition-all duration-300"></span>
                            {{ $link['label'] }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Opening Hours --}}
            <div>
                <h4 class="text-white font-semibold mb-6 text-sm tracking-wider uppercase">Opening Hours</h4>
                @php
                    $branch = \App\Models\Branch::where('is_main', true)->with('openingHours')->first();
                @endphp
                @if($branch)
                <ul class="space-y-2.5">
                    @foreach($branch->openingHours as $hours)
                    <li class="flex items-center justify-between text-sm">
                        <span class="text-charcoal-300 capitalize">{{ $hours->day }}</span>
                        <span class="{{ $hours->is_closed ? 'text-red-400' : 'text-gold-400' }} font-medium">
                            {{ $hours->formatted_hours }}
                        </span>
                    </li>
                    @endforeach
                </ul>
                @else
                <ul class="space-y-2.5 text-sm">
                    <li class="flex justify-between"><span class="text-charcoal-300">Mon - Thu</span><span class="text-gold-400">12:00 - 22:00</span></li>
                    <li class="flex justify-between"><span class="text-charcoal-300">Fri - Sat</span><span class="text-gold-400">12:00 - 23:30</span></li>
                    <li class="flex justify-between"><span class="text-charcoal-300">Sunday</span><span class="text-gold-400">12:00 - 21:00</span></li>
                </ul>
                @endif
            </div>

            {{-- Contact & Newsletter --}}
            <div>
                <h4 class="text-white font-semibold mb-6 text-sm tracking-wider uppercase">Contact Us</h4>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-start gap-3 text-sm">
                        <svg class="w-4 h-4 text-gold-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-charcoal-400 leading-relaxed">{{ \App\Models\Setting::get('restaurant_address', '123 Culinary Avenue, New York, NY 10001') }}</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <svg class="w-4 h-4 text-gold-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:{{ \App\Models\Setting::get('restaurant_phone') }}" class="text-charcoal-400 hover:text-gold-400 transition-colors">
                            {{ \App\Models\Setting::get('restaurant_phone', '+1 (555) 123-4567') }}
                        </a>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <svg class="w-4 h-4 text-gold-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ \App\Models\Setting::get('restaurant_email') }}" class="text-charcoal-400 hover:text-gold-400 transition-colors">
                            {{ \App\Models\Setting::get('restaurant_email', 'info@restaurant.com') }}
                        </a>
                    </li>
                </ul>

                {{-- Mini Newsletter --}}
                <div>
                    <p class="text-white text-xs font-semibold uppercase tracking-wider mb-3">Newsletter</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="email" name="email" required placeholder="Your email"
                               class="flex-1 bg-charcoal-800 border border-charcoal-700 text-white placeholder-charcoal-500 text-sm rounded-lg px-3 py-2.5 focus:outline-none focus:border-gold-500 focus:ring-1 focus:ring-gold-500 transition-colors">
                        <button type="submit" class="bg-gold-500 hover:bg-gold-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors">Go</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Divider --}}
        <div class="border-t border-charcoal-800 pt-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-charcoal-500 text-sm">
                    © {{ date('Y') }} {{ \App\Models\Setting::get('restaurant_name', config('app.name')) }}. All rights reserved.
                </p>
                <div class="flex gap-6 text-sm">
                    <a href="#" class="text-charcoal-500 hover:text-gold-400 transition-colors">Privacy Policy</a>
                    <a href="#" class="text-charcoal-500 hover:text-gold-400 transition-colors">Terms of Service</a>
                    <a href="{{ route('faq') }}" class="text-charcoal-500 hover:text-gold-400 transition-colors">FAQ</a>
                </div>
                {{-- Payment Icons --}}
                <div class="flex items-center gap-2 text-charcoal-600">
                    <span class="text-xs">Secure payments:</span>
                    @foreach(['VISA', 'MC', 'AMEX', 'GPay'] as $payment)
                    <span class="bg-charcoal-800 text-charcoal-400 text-xs px-2 py-1 rounded font-mono">{{ $payment }}</span>
                @endforeach
                </div>
            </div>
        </div>
    </div>
</footer>
