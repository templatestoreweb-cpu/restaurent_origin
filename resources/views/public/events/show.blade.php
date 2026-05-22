@extends('layouts.public')

@section('content')

{{-- Hero / Image --}}
<section class="relative pt-24 bg-charcoal-950">
    <div class="relative h-[50vh] min-h-[400px] overflow-hidden">
        <img src="{{ $event->image_url }}"
             alt="{{ $event->title }}"
             class="w-full h-full object-cover"
             onerror="this.src='{{ asset('images/placeholder-dish.jpg') }}'">
        <div class="absolute inset-0 bg-gradient-to-t from-charcoal-950 via-charcoal-950/60 to-transparent"></div>

        {{-- Overlaid title --}}
        <div class="absolute bottom-0 left-0 right-0 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            <div class="flex items-center gap-2 mb-4">
                <span class="inline-flex items-center gap-1.5 bg-gold-500 text-charcoal-950 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $event->start_date->format('F j, Y') }}
                </span>
            </div>
            <h1 class="font-display text-4xl md:text-6xl font-bold text-white">{{ $event->title }}</h1>
        </div>
    </div>
</section>

{{-- Content --}}
<section class="py-16 bg-white dark:bg-charcoal-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">

            {{-- Main Content --}}
            <div class="lg:col-span-2">
                @if($event->short_description)
                <p class="text-xl text-charcoal-600 dark:text-charcoal-300 leading-relaxed mb-8 font-medium">
                    {{ $event->short_description }}
                </p>
                @endif

                @if($event->description)
                <div class="prose prose-lg dark:prose-invert max-w-none text-charcoal-700 dark:text-charcoal-300">
                    {!! nl2br(e($event->description)) !!}
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-6">
                {{-- Event Details Card --}}
                <div class="bg-charcoal-50 dark:bg-charcoal-800 rounded-2xl p-6 space-y-4">
                    <h3 class="font-display text-lg font-bold text-charcoal-900 dark:text-white mb-4">Event Details</h3>

                    {{-- Date --}}
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-gold-100 dark:bg-gold-900/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-charcoal-500 dark:text-charcoal-400 uppercase tracking-wide mb-0.5">Date & Time</div>
                            <div class="text-charcoal-900 dark:text-white font-medium">{{ $event->start_date->format('l, F j, Y') }}</div>
                            <div class="text-charcoal-600 dark:text-charcoal-400 text-sm">{{ $event->start_date->format('g:i A') }}
                                @if($event->end_date) — {{ $event->end_date->format('g:i A') }} @endif
                            </div>
                        </div>
                    </div>

                    @if($event->location)
                    {{-- Location --}}
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-gold-100 dark:bg-gold-900/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-charcoal-500 dark:text-charcoal-400 uppercase tracking-wide mb-0.5">Location</div>
                            <div class="text-charcoal-900 dark:text-white font-medium">{{ $event->location }}</div>
                        </div>
                    </div>
                    @endif

                    {{-- Price --}}
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-gold-100 dark:bg-gold-900/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-charcoal-500 dark:text-charcoal-400 uppercase tracking-wide mb-0.5">Admission</div>
                            <div class="text-charcoal-900 dark:text-white font-medium text-lg">
                                @if($event->price > 0) ${{ number_format($event->price, 2) }} per person
                                @else Free Entry @endif
                            </div>
                        </div>
                    </div>

                    @if($event->capacity && $event->available_seats !== null)
                    {{-- Availability --}}
                    <div class="pt-2 border-t border-charcoal-200 dark:border-charcoal-700">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-charcoal-600 dark:text-charcoal-400">Seats available</span>
                            <span class="font-semibold {{ $event->available_seats < 10 ? 'text-red-500' : 'text-green-600' }}">
                                {{ $event->available_seats }} / {{ $event->capacity }}
                            </span>
                        </div>
                        <div class="w-full bg-charcoal-200 dark:bg-charcoal-700 rounded-full h-2">
                            <div class="bg-gold-500 rounded-full h-2 transition-all"
                                 style="width: {{ $event->capacity > 0 ? min(100, (($event->capacity - $event->available_seats) / $event->capacity) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Reservation CTA --}}
                <a href="{{ route('reservation.index') }}"
                   class="w-full flex items-center justify-center gap-2 bg-gold-500 hover:bg-gold-600 text-charcoal-950 font-bold px-6 py-4 rounded-xl transition-colors text-center">
                    Reserve a Table
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>

                <a href="{{ route('events.index') }}"
                   class="w-full flex items-center justify-center gap-2 border border-charcoal-200 dark:border-charcoal-700 hover:bg-charcoal-50 dark:hover:bg-charcoal-800 text-charcoal-700 dark:text-charcoal-300 font-semibold px-6 py-3 rounded-xl transition-colors">
                    ← All Events
                </a>
            </aside>
        </div>
    </div>
</section>

@endsection
