{{-- resources/views/public/reservation/confirmation.blade.php --}}
@extends('layouts.public')

@section('content')
<div class="min-h-screen pt-32 pb-20 bg-cream-50 dark:bg-charcoal-900 flex items-center">
    <div class="max-w-2xl mx-auto px-4 w-full">
        <div class="bg-white dark:bg-charcoal-800 rounded-3xl shadow-xl p-10 text-center">
            {{-- Success Icon --}}
            <div class="w-20 h-20 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h1 class="font-display text-4xl font-bold text-charcoal-900 dark:text-white mb-3">Reservation {{ ucfirst($reservation->status) }}!</h1>
            <p class="text-charcoal-500 dark:text-charcoal-400 mb-8">A confirmation has been sent to <strong>{{ $reservation->guest_email }}</strong></p>

            {{-- Details Card --}}
            <div class="bg-charcoal-950 text-white rounded-2xl p-6 mb-8 text-left space-y-3">
                <div class="flex justify-between">
                    <span class="text-charcoal-400 text-sm">Reference</span>
                    <span class="font-mono font-semibold text-gold-400">{{ $reservation->reservation_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-charcoal-400 text-sm">Guest</span>
                    <span class="font-medium">{{ $reservation->guest_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-charcoal-400 text-sm">Date</span>
                    <span class="font-medium">{{ $reservation->reservation_date->format('l, F j, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-charcoal-400 text-sm">Time</span>
                    <span class="font-medium">{{ date('g:i A', strtotime($reservation->reservation_time)) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-charcoal-400 text-sm">Party Size</span>
                    <span class="font-medium">{{ $reservation->party_size }} guests</span>
                </div>
                @if($reservation->occasion)
                <div class="flex justify-between">
                    <span class="text-charcoal-400 text-sm">Occasion</span>
                    <span class="font-medium">{{ $reservation->occasion }}</span>
                </div>
                @endif
            </div>

            @if($reservation->special_requests)
            <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-xl p-4 mb-8 text-left">
                <p class="text-amber-800 dark:text-amber-200 text-sm font-medium mb-1">Special Requests Noted:</p>
                <p class="text-amber-700 dark:text-amber-300 text-sm">{{ $reservation->special_requests }}</p>
            </div>
            @endif

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('home') }}" class="btn-gold">Return to Home</a>
                <a href="{{ route('menu.index') }}" class="btn-outline">Browse Our Menu</a>
            </div>

            <p class="text-charcoal-400 text-sm mt-8">
                Questions? Call us at <a href="tel:{{ \App\Models\Setting::get('restaurant_phone') }}" class="text-gold-600 font-medium">{{ \App\Models\Setting::get('restaurant_phone') }}</a>
            </p>
        </div>
    </div>
</div>
@endsection
