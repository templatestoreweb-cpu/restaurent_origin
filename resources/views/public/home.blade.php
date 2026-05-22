@extends('layouts.public')

@section('content')

{{-- ══════════════════════════════════════════════
    HERO SECTION
══════════════════════════════════════════════ --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-charcoal-950">
    {{-- Background Image with Parallax --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ \App\Models\Setting::get('hero_image', asset('images/hero-bg.jpg')) }}"
             alt="Restaurant atmosphere"
             class="w-full h-full object-cover scale-110 transition-transform duration-[2s]"
             id="hero-bg"
             onerror="this.style.display='none'">
        {{-- Gradient Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/30"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
    </div>

    {{-- Decorative Elements --}}
    <div class="absolute top-1/4 right-10 w-64 h-64 border border-gold-400/20 rounded-full animate-spin-slow hidden lg:block"></div>
    <div class="absolute top-1/3 right-20 w-32 h-32 border border-gold-400/10 rounded-full animate-spin-slow hidden lg:block" style="animation-direction: reverse; animation-duration: 12s;"></div>

    {{-- Hero Content --}}
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <div class="max-w-3xl">
            {{-- Eyebrow --}}
            <div class="flex items-center gap-3 mb-6 animate-fade-up" style="animation-delay: 0.1s; animation-fill-mode: both;">
                <div class="h-px w-12 bg-gold-400"></div>
                <span class="text-gold-400 text-sm font-medium tracking-[0.3em] uppercase">
                    {{ \App\Models\Setting::get('hero_eyebrow', 'Fine Dining Experience') }}
                </span>
            </div>

            {{-- Main Headline --}}
            <h1 class="font-display text-6xl md:text-7xl lg:text-8xl font-bold text-white leading-[1.05] mb-6 animate-fade-up" style="animation-delay: 0.2s; animation-fill-mode: both;">
                {!! nl2br(e(\App\Models\Setting::get('hero_title', "Where Every\nMeal Tells\na Story"))) !!}
            </h1>

            {{-- Subtitle --}}
            <p class="text-white/80 text-lg md:text-xl leading-relaxed mb-10 max-w-xl animate-fade-up" style="animation-delay: 0.35s; animation-fill-mode: both;">
                {{ \App\Models\Setting::get('hero_subtitle', 'Savor the finest ingredients crafted by award-winning chefs in an atmosphere of timeless elegance.') }}
            </p>

            {{-- CTA Buttons --}}
            <div class="flex flex-wrap gap-4 animate-fade-up" style="animation-delay: 0.5s; animation-fill-mode: both;">
                <a href="{{ route('reservation.index') }}"
                   class="group inline-flex items-center gap-3 bg-gold-500 hover:bg-gold-400 text-white px-8 py-4 rounded-full font-semibold text-sm tracking-wide transition-all duration-300 shadow-gold hover:shadow-gold-lg transform hover:-translate-y-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Reserve a Table
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="{{ route('menu.index') }}"
                   class="group inline-flex items-center gap-3 border border-white/30 backdrop-blur-sm text-white hover:bg-white hover:text-charcoal-900 px-8 py-4 rounded-full font-semibold text-sm tracking-wide transition-all duration-300 transform hover:-translate-y-1">
                    Explore Menu
                </a>
            </div>

            {{-- Stats --}}
            <div class="flex flex-wrap gap-8 mt-16 animate-fade-up" style="animation-delay: 0.65s; animation-fill-mode: both;">
                @foreach([
                    ['value' => \App\Models\Setting::get('stat_years', '15+'), 'label' => 'Years of Excellence'],
                    ['value' => \App\Models\Setting::get('stat_dishes', '200+'), 'label' => 'Signature Dishes'],
                    ['value' => \App\Models\Setting::get('stat_awards', '12'), 'label' => 'Awards Won'],
                    ['value' => \App\Models\Setting::get('stat_guests', '50K+'), 'label' => 'Happy Guests'],
                ] as $stat)
                <div class="text-center">
                    <div class="font-display text-3xl font-bold text-gold-400">{{ $stat['value'] }}</div>
                    <div class="text-white/60 text-xs mt-1 tracking-wider">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Scroll Indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <div class="w-6 h-10 border-2 border-white/30 rounded-full flex justify-center pt-2">
            <div class="w-1 h-3 bg-white/50 rounded-full"></div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
    MENU CATEGORIES STRIP
══════════════════════════════════════════════ --}}
<section class="py-20 bg-white dark:bg-charcoal-950" x-data="animateOnScroll()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" x-intersect="animate">
            <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase mb-3 block">Explore</span>
            <h2 class="font-display text-5xl font-bold text-charcoal-900 dark:text-white">Our Menu Categories</h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 lg:gap-6">
            @foreach($categories as $index => $category)
            <a href="{{ route('menu.index', ['category' => $category->slug]) }}"
               class="group relative overflow-hidden rounded-2xl aspect-square shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2"
               style="animation-delay: {{ $index * 0.1 }}s">
                {{-- Background Image --}}
                <img src="{{ $category->image_url }}" alt="{{ $category->name }}"
                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                {{-- Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                {{-- Content --}}
                <div class="absolute inset-0 flex flex-col items-center justify-end p-5">
                    <h3 class="font-display text-xl font-semibold text-white mb-1">{{ $category->name }}</h3>
                    <span class="text-gold-400 text-xs font-medium">{{ $category->menu_items_count }} dishes</span>
                    <div class="mt-3 w-8 h-0.5 bg-gold-400 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
    FEATURED DISHES
══════════════════════════════════════════════ --}}
<section class="py-24 bg-cream-50 dark:bg-charcoal-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-14">
            <div>
                <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase mb-3 block">Chef's Selection</span>
                <h2 class="font-display text-5xl font-bold text-charcoal-900 dark:text-white">Featured Dishes</h2>
            </div>
            <a href="{{ route('menu.index') }}" class="group mt-6 md:mt-0 inline-flex items-center gap-2 text-gold-600 dark:text-gold-400 font-semibold hover:gap-4 transition-all duration-300">
                View Full Menu
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredDishes as $dish)
            <div class="group bg-white dark:bg-charcoal-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2"
                 x-data="{ inCart: false }">
                {{-- Image --}}
                <div class="relative aspect-[4/3] overflow-hidden">
                    <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    {{-- Badges --}}
                    <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                        @if($dish->is_on_sale)
                        <span class="bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">-{{ $dish->discount_percentage }}%</span>
                        @endif
                        @if($dish->is_new)
                        <span class="bg-blue-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">New</span>
                        @endif
                        @if($dish->is_popular)
                        <span class="bg-orange-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">🔥 Popular</span>
                        @endif
                    </div>
                    {{-- Dietary Icons --}}
                    <div class="absolute top-3 right-3 flex gap-1">
                        @if($dish->is_vegetarian)
                        <span class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-white text-xs" title="Vegetarian">V</span>
                        @endif
                        @if($dish->is_vegan)
                        <span class="w-6 h-6 bg-emerald-500 rounded-full flex items-center justify-center text-white text-xs" title="Vegan">VG</span>
                        @endif
                        @if($dish->is_gluten_free)
                        <span class="w-6 h-6 bg-yellow-500 rounded-full flex items-center justify-center text-white text-xs" title="Gluten Free">GF</span>
                        @endif
                    </div>
                    {{-- Quick Add Overlay --}}
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                        <button @click="addToCart({{ $dish->id }})"
                                class="bg-gold-500 hover:bg-gold-600 text-white px-5 py-2.5 rounded-full font-semibold text-sm transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 shadow-gold">
                            + Add to Cart
                        </button>
                    </div>
                </div>

                {{-- Content --}}
                <div class="p-5">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div>
                            <p class="text-xs text-gold-500 font-medium mb-1">{{ $dish->category->name }}</p>
                            <h3 class="font-display text-lg font-semibold text-charcoal-900 dark:text-white leading-tight">
                                <a href="{{ route('menu.show', $dish->slug) }}" class="hover:text-gold-600 transition-colors">{{ $dish->name }}</a>
                            </h3>
                        </div>
                        <div class="text-right flex-shrink-0">
                            @if($dish->is_on_sale)
                            <span class="text-charcoal-400 text-sm line-through">${{ number_format($dish->price, 2) }}</span>
                            @endif
                            <div class="font-display text-xl font-bold text-gold-600">${{ number_format($dish->effective_price, 2) }}</div>
                        </div>
                    </div>

                    @if($dish->short_description)
                    <p class="text-charcoal-500 dark:text-charcoal-400 text-sm leading-relaxed mb-3 line-clamp-2">{{ $dish->short_description }}</p>
                    @endif

                    <div class="flex items-center justify-between">
                        {{-- Rating --}}
                        @if($dish->reviews_count > 0)
                        <div class="flex items-center gap-1">
                            <div class="flex">
                                @foreach($dish->star_rating as $star)
                                <svg class="w-3.5 h-3.5 {{ $star === 'full' ? 'text-gold-400' : ($star === 'half' ? 'text-gold-300' : 'text-charcoal-200 dark:text-charcoal-600') }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endforeach
                            </div>
                            <span class="text-xs text-charcoal-500">({{ $dish->reviews_count }})</span>
                        </div>
                        @else
                        <span class="text-xs text-charcoal-400">{{ $dish->preparation_time ?? '20-25 min' }}</span>
                        @endif

                        {{-- Wishlist --}}
                        @auth
                        <button class="p-1.5 rounded-full hover:bg-red-50 dark:hover:bg-red-900/20 text-charcoal-400 hover:text-red-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
    ABOUT / STORY SECTION
══════════════════════════════════════════════ --}}
<section class="py-24 bg-white dark:bg-charcoal-950 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            {{-- Images Grid --}}
            <div class="relative h-[600px]">
                <img src="{{ \App\Models\Setting::get('about_image_1', asset('images/about-1.jpg')) }}"
                     alt="Our restaurant" class="absolute top-0 left-0 w-3/4 h-3/4 object-cover rounded-2xl shadow-xl">
                <img src="{{ \App\Models\Setting::get('about_image_2', asset('images/about-2.jpg')) }}"
                     alt="Our cuisine" class="absolute bottom-0 right-0 w-3/5 h-3/5 object-cover rounded-2xl shadow-xl border-4 border-white dark:border-charcoal-950">
                {{-- Gold Accent --}}
                <div class="absolute bottom-[34%] left-[54%] -translate-x-1/2 translate-y-1/2 w-28 h-28 bg-gold-500 rounded-full flex flex-col items-center justify-center text-white shadow-2xl z-20 ring-4 ring-white dark:ring-charcoal-950">
                    <span class="font-display text-3xl font-bold leading-none">{{ \App\Models\Setting::get('about_years', '15') }}</span>
                    <span class="text-[10px] font-semibold tracking-[0.2em] uppercase mt-1 opacity-90">YEARS</span>
                </div>
            </div>

            {{-- Content --}}
            <div>
                <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase mb-4 block">Our Story</span>
                <h2 class="font-display text-5xl font-bold text-charcoal-900 dark:text-white leading-tight mb-6">
                    {{ \App\Models\Setting::get('about_title', 'Passion for Culinary Excellence') }}
                </h2>
                <p class="text-charcoal-600 dark:text-charcoal-300 text-lg leading-relaxed mb-6">
                    {{ \App\Models\Setting::get('about_text_1', 'Founded in the heart of the city, our restaurant has been a beacon of culinary excellence for over a decade. We believe that every meal is an opportunity to create memories.') }}
                </p>
                <p class="text-charcoal-600 dark:text-charcoal-300 leading-relaxed mb-10">
                    {{ \App\Models\Setting::get('about_text_2', 'Our chefs source only the finest seasonal ingredients, crafting dishes that honor tradition while embracing innovation. Every plate tells a story of craftsmanship, passion, and love for food.') }}
                </p>

                {{-- Features --}}
                <div class="grid grid-cols-2 gap-4 mb-10">
                    @foreach([
                        ['icon' => '🌿', 'title' => 'Farm to Table', 'desc' => 'Locally sourced, seasonal ingredients'],
                        ['icon' => '👨‍🍳', 'title' => 'Expert Chefs', 'desc' => 'Award-winning culinary team'],
                        ['icon' => '🍷', 'title' => 'Fine Wine', 'desc' => 'Curated wine collection'],
                        ['icon' => '⭐', 'title' => 'Michelin Quality', 'desc' => 'World-class dining experience'],
                    ] as $feature)
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-cream-50 dark:bg-charcoal-900 border border-cream-100 dark:border-charcoal-800">
                        <span class="text-2xl">{{ $feature['icon'] }}</span>
                        <div>
                            <h4 class="font-semibold text-charcoal-900 dark:text-white text-sm">{{ $feature['title'] }}</h4>
                            <p class="text-charcoal-500 text-xs mt-0.5">{{ $feature['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <a href="{{ route('about') }}"
                   class="inline-flex items-center gap-2 bg-charcoal-900 dark:bg-gold-500 hover:bg-gold-500 dark:hover:bg-gold-400 text-white px-8 py-4 rounded-full font-semibold transition-all duration-300 group">
                    Discover Our Story
                    <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
    CHEFS SECTION
══════════════════════════════════════════════ --}}
@if($chefs->count())
<section class="py-24 bg-charcoal-950 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-gold-400 text-sm font-medium tracking-[0.3em] uppercase mb-4 block">The Talent</span>
            <h2 class="font-display text-5xl font-bold">Meet Our Chefs</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($chefs as $chef)
            <div class="group text-center">
                <div class="relative w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden shadow-xl">
                    <img src="{{ $chef->image_url }}" alt="{{ $chef->name }}"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gold-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-full"></div>
                    {{-- Social Links --}}
                    @if($chef->social_links)
                    <div class="absolute inset-0 flex items-center justify-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        @foreach(($chef->social_links ?? []) as $platform => $url)
                        <a href="{{ $url }}" target="_blank" class="w-8 h-8 bg-white/90 rounded-full flex items-center justify-center text-charcoal-800 hover:bg-gold-500 hover:text-white transition-colors text-xs font-bold">
                            {{ strtoupper(substr($platform, 0, 1)) }}
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>
                <h3 class="font-display text-xl font-semibold mb-1">{{ $chef->name }}</h3>
                <p class="text-gold-400 text-sm font-medium mb-2">{{ $chef->title }}</p>
                @if($chef->specialty)
                <p class="text-charcoal-400 text-sm">Specialty: {{ $chef->specialty }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════════════════════════
    TESTIMONIALS
══════════════════════════════════════════════ --}}
@if($testimonials->count())
<section class="py-24 bg-cream-50 dark:bg-charcoal-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase mb-4 block">Reviews</span>
            <h2 class="font-display text-5xl font-bold text-charcoal-900 dark:text-white">What Our Guests Say</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" x-data="{ swiper: null }">
            @foreach($testimonials as $testimonial)
            <div class="bg-white dark:bg-charcoal-800 rounded-2xl p-8 shadow-sm hover:shadow-lg transition-shadow duration-300 border border-charcoal-50 dark:border-charcoal-700 flex flex-col">
                {{-- Stars --}}
                <div class="flex gap-1 mb-5">
                    @for($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 {{ $i <= $testimonial->rating ? 'text-gold-400' : 'text-charcoal-200 dark:text-charcoal-600' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                {{-- Quote --}}
                <svg class="w-8 h-8 text-gold-200 dark:text-gold-900 mb-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                <p class="text-charcoal-600 dark:text-charcoal-300 leading-relaxed flex-1 italic">{{ $testimonial->content }}</p>
                {{-- Author --}}
                <div class="flex items-center gap-3 mt-6 pt-6 border-t border-charcoal-100 dark:border-charcoal-700">
                    @if($testimonial->customer_avatar)
                    <img src="{{ $testimonial->customer_avatar }}" alt="{{ $testimonial->customer_name }}" class="w-12 h-12 rounded-full object-cover">
                    @else
                    <div class="w-12 h-12 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center font-display text-gold-600 font-bold text-lg">
                        {{ substr($testimonial->customer_name, 0, 1) }}
                    </div>
                    @endif
                    <div>
                        <p class="font-semibold text-charcoal-900 dark:text-white text-sm">{{ $testimonial->customer_name }}</p>
                        @if($testimonial->customer_title)
                        <p class="text-charcoal-400 text-xs">{{ $testimonial->customer_title }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════════════════════════
    GALLERY PREVIEW
══════════════════════════════════════════════ --}}
@if($gallery->count())
<section class="py-24 bg-white dark:bg-charcoal-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-14">
            <div>
                <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase mb-3 block">Visual Journey</span>
                <h2 class="font-display text-5xl font-bold text-charcoal-900 dark:text-white">Our Gallery</h2>
            </div>
            <a href="{{ route('gallery.index') }}" class="group mt-6 md:mt-0 inline-flex items-center gap-2 text-gold-600 dark:text-gold-400 font-semibold hover:gap-4 transition-all duration-300">
                View All Photos
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($gallery->take(9) as $index => $item)
            <div class="{{ $index === 0 ? 'col-span-2 md:col-span-1 md:row-span-2' : '' }} group relative overflow-hidden rounded-xl {{ $index === 0 ? 'aspect-[1/1.2]' : 'aspect-square' }} cursor-pointer"
                 onclick="openLightbox('{{ $item->image_url }}', '{{ $item->title }}')">
                <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-colors duration-300 flex items-center justify-center">
                    <svg class="w-10 h-10 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════════════════════════
    EVENTS SECTION
══════════════════════════════════════════════ --}}
@if($events->count())
<section class="py-24 bg-charcoal-950 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-gold-400 text-sm font-medium tracking-[0.3em] uppercase mb-4 block">Calendar</span>
            <h2 class="font-display text-5xl font-bold">Upcoming Events</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($events as $event)
            <a href="{{ route('events.show', $event->slug) }}" class="group block bg-charcoal-900 hover:bg-charcoal-800 rounded-2xl overflow-hidden transition-all duration-300 hover:shadow-xl transform hover:-translate-y-1">
                <div class="relative aspect-video overflow-hidden">
                    <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute top-4 left-4 bg-gold-500 text-white rounded-xl px-3 py-2 text-center">
                        <div class="font-display text-2xl font-bold leading-none">{{ $event->start_date->format('d') }}</div>
                        <div class="text-xs font-medium tracking-wider mt-0.5">{{ $event->start_date->format('M') }}</div>
                    </div>
                    @if($event->price > 0)
                    <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-sm text-white rounded-full px-3 py-1 text-sm font-semibold">
                        ${{ number_format($event->price, 0) }}
                    </div>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="font-display text-xl font-semibold mb-2 group-hover:text-gold-400 transition-colors">{{ $event->title }}</h3>
                    <p class="text-charcoal-400 text-sm leading-relaxed line-clamp-2 mb-4">{{ $event->short_description }}</p>
                    <div class="flex items-center gap-2 text-charcoal-500 text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $event->start_date->format('g:i A') }}
                        @if($event->location)
                        <span>·</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        {{ $event->location }}
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        <div class="text-center mt-12">
            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 border border-gold-500 text-gold-400 hover:bg-gold-500 hover:text-white px-8 py-3 rounded-full font-semibold transition-all duration-300">
                View All Events
            </a>
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════════════════════════
    BLOG SECTION
══════════════════════════════════════════════ --}}
@if($latestPosts->count())
<section class="py-24 bg-cream-50 dark:bg-charcoal-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-14">
            <div>
                <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase mb-3 block">Blog</span>
                <h2 class="font-display text-5xl font-bold text-charcoal-900 dark:text-white">Latest Stories</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="group mt-6 md:mt-0 inline-flex items-center gap-2 text-gold-600 dark:text-gold-400 font-semibold hover:gap-4 transition-all duration-300">
                Read All Stories
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($latestPosts as $post)
            <a href="{{ route('blog.show', $post->slug) }}" class="group block bg-white dark:bg-charcoal-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="relative aspect-video overflow-hidden">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    @if($post->category)
                    <div class="absolute top-4 left-4 bg-gold-500 text-white text-xs font-semibold px-3 py-1.5 rounded-full">{{ $post->category->name }}</div>
                    @endif
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-charcoal-400 text-xs mb-3">
                        <span>{{ $post->published_at->format('M d, Y') }}</span>
                        <span>·</span>
                        <span>{{ $post->reading_time }} min read</span>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-charcoal-900 dark:text-white mb-3 group-hover:text-gold-600 dark:group-hover:text-gold-400 transition-colors leading-tight">{{ $post->title }}</h3>
                    <p class="text-charcoal-500 dark:text-charcoal-400 text-sm leading-relaxed line-clamp-3">{{ $post->excerpt }}</p>
                    <div class="flex items-center gap-2 mt-5 pt-5 border-t border-charcoal-100 dark:border-charcoal-700">
                        <img src="{{ $post->author->avatar_url }}" alt="{{ $post->author->name }}" class="w-7 h-7 rounded-full object-cover">
                        <span class="text-charcoal-600 dark:text-charcoal-300 text-sm font-medium">{{ $post->author->name }}</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════════════════════════
    NEWSLETTER CTA
══════════════════════════════════════════════ --}}
<section class="py-20 bg-gold-600 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-64 h-64 border border-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 border border-white rounded-full translate-x-1/3 translate-y-1/3"></div>
    </div>
    <div class="relative max-w-2xl mx-auto px-4 text-center">
        <h2 class="font-display text-4xl font-bold text-white mb-3">Stay in the Loop</h2>
        <p class="text-white/80 mb-8">Subscribe to our newsletter for exclusive offers, new menu items, and special events.</p>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
            @csrf
            <input type="email" name="email" required placeholder="Your email address"
                   class="flex-1 px-5 py-3.5 rounded-full bg-white/20 backdrop-blur-sm text-white placeholder-white/60 border border-white/30 focus:outline-none focus:ring-2 focus:ring-white/50 focus:bg-white/30">
            <button type="submit" class="px-8 py-3.5 bg-charcoal-900 hover:bg-charcoal-800 text-white rounded-full font-semibold transition-colors duration-300 whitespace-nowrap">
                Subscribe Now
            </button>
        </form>
        @if(session('newsletter_success'))
        <p class="text-white mt-4 font-medium">✓ {{ session('newsletter_success') }}</p>
        @endif
    </div>
</section>

@endsection

@push('scripts')
<script>
function addToCart(itemId) {
    fetch('/cart/add', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
        body: JSON.stringify({menu_item_id: itemId, quantity: 1})
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.dispatchEvent(new CustomEvent('cart-updated'));
            window.dispatchEvent(new CustomEvent('open-cart'));
        }
    });
}

function openLightbox(src, title) {
    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 bg-black/90 z-50 flex items-center justify-center p-4 cursor-pointer';
    overlay.innerHTML = `<img src="${src}" alt="${title}" class="max-w-full max-h-full rounded-lg shadow-2xl object-contain">`;
    overlay.addEventListener('click', () => overlay.remove());
    document.body.appendChild(overlay);
}

function animateOnScroll() {
    return {
        animate() {
            this.$el.classList.add('animate-fade-up');
        }
    };
}

// Parallax on hero bg
const heroBg = document.getElementById('hero-bg');
if (heroBg) {
    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;
        heroBg.style.transform = `scale(1.1) translateY(${scrollY * 0.3}px)`;
    });
}
</script>
@endpush
