@extends('layouts.public')

@section('content')

{{-- Hero --}}
<section class="relative py-32 bg-charcoal-950 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <img src="{{ asset('images/hero-bg.jpg') }}" alt="" class="w-full h-full object-cover" onerror="this.style.display='none'">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-charcoal-950/80 to-charcoal-950"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="flex items-center justify-center gap-3 mb-4">
            <div class="h-px w-12 bg-gold-400"></div>
            <span class="text-gold-400 text-sm font-medium tracking-[0.3em] uppercase">What's On</span>
            <div class="h-px w-12 bg-gold-400"></div>
        </div>
        <h1 class="font-display text-5xl md:text-7xl font-bold text-white mb-6">Upcoming Events</h1>
        <p class="text-charcoal-300 text-xl max-w-2xl mx-auto">
            Special dinners, live music, and exclusive experiences — don't miss a thing.
        </p>
    </div>
</section>

{{-- Events Grid --}}
<section class="py-24 bg-white dark:bg-charcoal-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($events->isEmpty())
            <div class="text-center py-20">
                <svg class="w-16 h-16 mx-auto mb-4 text-charcoal-300 dark:text-charcoal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <h2 class="font-display text-2xl font-bold text-charcoal-900 dark:text-white mb-2">No upcoming events</h2>
                <p class="text-charcoal-500 dark:text-charcoal-400">Check back soon — we're always planning something special.</p>
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($events as $event)
                <article class="group bg-white dark:bg-charcoal-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-charcoal-100 dark:border-charcoal-700">
                    {{-- Image --}}
                    <a href="{{ route('events.show', $event->slug) }}" class="block aspect-[16/9] overflow-hidden bg-charcoal-100 dark:bg-charcoal-700">
                        <img src="{{ $event->image_url }}"
                             alt="{{ $event->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             onerror="this.src='{{ asset('images/placeholder-dish.jpg') }}'">
                    </a>

                    {{-- Content --}}
                    <div class="p-6">
                        {{-- Date Badge --}}
                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 bg-gold-50 dark:bg-gold-900/20 text-gold-700 dark:text-gold-400 text-xs font-semibold px-3 py-1 rounded-full">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $event->start_date->format('M j, Y') }}
                            </span>
                            @if($event->price > 0)
                            <span class="inline-flex items-center bg-charcoal-100 dark:bg-charcoal-700 text-charcoal-600 dark:text-charcoal-300 text-xs font-semibold px-3 py-1 rounded-full">
                                ${{ number_format($event->price, 2) }}
                            </span>
                            @else
                            <span class="inline-flex items-center bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 text-xs font-semibold px-3 py-1 rounded-full">
                                Free Entry
                            </span>
                            @endif
                        </div>

                        <h2 class="font-display text-xl font-bold text-charcoal-900 dark:text-white mb-2 group-hover:text-gold-600 transition-colors">
                            <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
                        </h2>

                        @if($event->short_description)
                        <p class="text-charcoal-600 dark:text-charcoal-400 text-sm leading-relaxed line-clamp-2 mb-4">
                            {{ $event->short_description }}
                        </p>
                        @endif

                        <div class="flex items-center justify-between">
                            @if($event->location)
                            <span class="flex items-center gap-1 text-charcoal-500 dark:text-charcoal-400 text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $event->location }}
                            </span>
                            @else
                            <span></span>
                            @endif
                            <a href="{{ route('events.show', $event->slug) }}"
                               class="text-gold-600 hover:text-gold-700 font-semibold text-sm flex items-center gap-1">
                                Learn More
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($events->hasPages())
            <div class="mt-12">
                {{ $events->links() }}
            </div>
            @endif
        @endif
    </div>
</section>

@endsection
