@extends('layouts.public')
@section('content')

{{-- Page Hero --}}
<div class="relative pt-32 pb-20 bg-charcoal-950 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <img src="{{ asset('images/reservation-bg.jpg') }}" class="w-full h-full object-cover">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-charcoal-950/80 to-charcoal-950"></div>
    <div class="relative max-w-4xl mx-auto px-4 text-center">
        <span class="text-gold-400 text-sm font-medium tracking-[0.3em] uppercase mb-4 block">Book a Table</span>
        <h1 class="font-display text-6xl font-bold mb-4">Reserve Your Experience</h1>
        <p class="text-charcoal-300 text-lg">We look forward to welcoming you. Please fill in the details below and we'll confirm your reservation promptly.</p>
    </div>
</div>

<section class="py-20 bg-cream-50 dark:bg-charcoal-900">
    <div class="max-w-3xl mx-auto px-4">

        <div class="bg-white dark:bg-charcoal-800 rounded-3xl shadow-xl overflow-hidden"
             x-data="reservationForm()">

            {{-- Progress Steps --}}
            <div class="bg-charcoal-950 px-8 py-6">
                <div class="flex items-center justify-between">
                    @foreach(['Details', 'Date & Time', 'Confirm'] as $i => $step)
                    <div class="flex items-center {{ $i < 2 ? 'flex-1' : '' }}">
                        <div class="flex flex-col items-center">
                            <div :class="currentStep > {{ $i }} ? 'bg-gold-500' : (currentStep === {{ $i }} ? 'bg-gold-500' : 'bg-charcoal-800 border-2 border-charcoal-700')"
                                 class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold transition-colors duration-300">
                                <template x-if="currentStep > {{ $i }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </template>
                                <template x-if="currentStep <= {{ $i }}">
                                    <span>{{ $i + 1 }}</span>
                                </template>
                            </div>
                            <span class="text-xs text-charcoal-400 mt-1.5 font-medium">{{ $step }}</span>
                        </div>
                        @if($i < 2)
                        <div :class="currentStep > {{ $i }} ? 'bg-gold-500' : 'bg-charcoal-700'" class="flex-1 h-0.5 mx-3 transition-colors duration-300"></div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            <form method="POST" action="{{ route('reservation.store') }}" class="p-8">
                @csrf

                {{-- ── Step 1: Guest Details ── --}}
                <div x-show="currentStep === 0">
                    <h2 class="font-display text-2xl font-semibold text-charcoal-900 dark:text-white mb-6">Guest Information</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-charcoal-700 dark:text-charcoal-200 mb-1.5">Full Name *</label>
                            <input type="text" name="name" x-model="form.name" required
                                   value="{{ old('name', auth()->user()?->name) }}"
                                   class="w-full border border-charcoal-200 dark:border-charcoal-600 bg-white dark:bg-charcoal-700 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-charcoal-700 dark:text-charcoal-200 mb-1.5">Phone Number *</label>
                            <input type="tel" name="phone" x-model="form.phone" required
                                   value="{{ old('phone', auth()->user()?->phone) }}"
                                   class="w-full border border-charcoal-200 dark:border-charcoal-600 bg-white dark:bg-charcoal-700 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                            @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-charcoal-700 dark:text-charcoal-200 mb-1.5">Email Address *</label>
                            <input type="email" name="email" x-model="form.email" required
                                   value="{{ old('email', auth()->user()?->email) }}"
                                   class="w-full border border-charcoal-200 dark:border-charcoal-600 bg-white dark:bg-charcoal-700 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-charcoal-700 dark:text-charcoal-200 mb-1.5">Party Size *</label>
                            <select name="party_size" x-model="form.party_size" required
                                    class="w-full border border-charcoal-200 dark:border-charcoal-600 bg-white dark:bg-charcoal-700 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                                @for($i = 1; $i <= 20; $i++)
                                <option value="{{ $i }}" {{ old('party_size', 2) == $i ? 'selected' : '' }}>
                                    {{ $i }} {{ $i === 1 ? 'Guest' : 'Guests' }}
                                </option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-charcoal-700 dark:text-charcoal-200 mb-1.5">Occasion</label>
                            <select name="occasion" class="w-full border border-charcoal-200 dark:border-charcoal-600 bg-white dark:bg-charcoal-700 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                                <option value="">Select occasion</option>
                                @foreach(['Birthday','Anniversary','Date Night','Business Dinner','Family Gathering','Graduation','Proposal','Other'] as $occasion)
                                <option value="{{ $occasion }}" {{ old('occasion') === $occasion ? 'selected' : '' }}>{{ $occasion }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($branches->count() > 1)
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-charcoal-700 dark:text-charcoal-200 mb-1.5">Branch</label>
                            <select name="branch_id" x-model="selectedBranch" class="w-full border border-charcoal-200 dark:border-charcoal-600 bg-white dark:bg-charcoal-700 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                                @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }} — {{ $branch->address }}</option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <input type="hidden" name="branch_id" value="{{ $branches->first()?->id }}">
                        @endif
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="nextStep"
                                :disabled="!form.name || !form.phone || !form.email"
                                class="bg-gold-500 hover:bg-gold-600 disabled:opacity-50 disabled:cursor-not-allowed text-white px-8 py-3 rounded-xl font-semibold transition-colors">
                            Next: Choose Time →
                        </button>
                    </div>
                </div>

                {{-- ── Step 2: Date & Time ── --}}
                <div x-show="currentStep === 1">
                    <h2 class="font-display text-2xl font-semibold text-charcoal-900 dark:text-white mb-6">Select Date & Time</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-charcoal-700 dark:text-charcoal-200 mb-1.5">Date *</label>
                            <input type="date" name="date" x-model="selectedDate" required
                                   :min="today"
                                   @change="fetchSlots"
                                   class="w-full border border-charcoal-200 dark:border-charcoal-600 bg-white dark:bg-charcoal-700 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-charcoal-700 dark:text-charcoal-200 mb-1.5">Seating Preference</label>
                            <select name="seating" class="w-full border border-charcoal-200 dark:border-charcoal-600 bg-white dark:bg-charcoal-700 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                                <option value="">No preference</option>
                                <option value="indoor">Indoor</option>
                                <option value="outdoor">Outdoor / Terrace</option>
                                <option value="bar">Bar Area</option>
                            </select>
                        </div>
                    </div>

                    {{-- Time Slots --}}
                    <div x-show="selectedDate">
                        <label class="block text-sm font-medium text-charcoal-700 dark:text-charcoal-200 mb-3">Available Times *</label>
                        <div x-show="loadingSlots" class="text-center py-8 text-charcoal-400">
                            <svg class="animate-spin w-6 h-6 mx-auto mb-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            Loading available times...
                        </div>
                        <div x-show="!loadingSlots && slots.length > 0" class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                            <template x-for="slot in slots" :key="slot.time">
                                <label class="cursor-pointer">
                                    <input type="radio" name="time" :value="slot.time" x-model="selectedTime" class="sr-only" required>
                                    <div :class="selectedTime === slot.time ? 'bg-gold-500 text-white border-gold-500' : 'bg-white dark:bg-charcoal-700 text-charcoal-700 dark:text-charcoal-200 border-charcoal-200 dark:border-charcoal-600 hover:border-gold-400'"
                                         class="border rounded-xl px-2 py-2.5 text-center text-xs font-medium transition-all duration-200">
                                        <span x-text="slot.label"></span>
                                    </div>
                                </label>
                            </template>
                        </div>
                        <p x-show="!loadingSlots && slots.length === 0 && selectedDate" class="text-charcoal-400 text-sm py-4">No available slots for this date. Please try another date.</p>
                    </div>

                    {{-- Special Requests --}}
                    <div class="mt-5">
                        <label class="block text-sm font-medium text-charcoal-700 dark:text-charcoal-200 mb-1.5">Special Requests</label>
                        <textarea name="special_requests" rows="3" placeholder="Dietary requirements, accessibility needs, celebrations..."
                                  class="w-full border border-charcoal-200 dark:border-charcoal-600 bg-white dark:bg-charcoal-700 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors resize-none">{{ old('special_requests') }}</textarea>
                    </div>

                    {{-- Extras --}}
                    <div class="mt-4 flex flex-wrap gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="high_chair" value="1" class="rounded text-gold-500 focus:ring-gold-400">
                            <span class="text-sm text-charcoal-600 dark:text-charcoal-300">High chair needed</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="wheelchair" value="1" class="rounded text-gold-500 focus:ring-gold-400">
                            <span class="text-sm text-charcoal-600 dark:text-charcoal-300">Wheelchair accessible</span>
                        </label>
                    </div>

                    <div class="mt-6 flex justify-between">
                        <button type="button" @click="currentStep = 0" class="border border-charcoal-200 dark:border-charcoal-600 text-charcoal-600 dark:text-charcoal-300 px-6 py-3 rounded-xl font-semibold hover:bg-charcoal-50 dark:hover:bg-charcoal-700 transition-colors">← Back</button>
                        <button type="button" @click="nextStep" :disabled="!selectedDate || !selectedTime"
                                class="bg-gold-500 hover:bg-gold-600 disabled:opacity-50 disabled:cursor-not-allowed text-white px-8 py-3 rounded-xl font-semibold transition-colors">
                            Review Booking →
                        </button>
                    </div>
                </div>

                {{-- ── Step 3: Confirm ── --}}
                <div x-show="currentStep === 2">
                    <h2 class="font-display text-2xl font-semibold text-charcoal-900 dark:text-white mb-6">Confirm Your Reservation</h2>

                    <div class="bg-charcoal-950 text-white rounded-2xl p-6 mb-6 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal-400">Guest</span>
                            <span class="font-medium" x-text="form.name"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal-400">Date</span>
                            <span class="font-medium" x-text="selectedDate"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal-400">Time</span>
                            <span class="font-medium" x-text="selectedTime"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal-400">Party Size</span>
                            <span class="font-medium" x-text="form.party_size + ' guests'"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal-400">Email</span>
                            <span class="font-medium" x-text="form.email"></span>
                        </div>
                    </div>

                    <p class="text-charcoal-500 dark:text-charcoal-400 text-sm mb-6">
                        By confirming, you agree to our cancellation policy. A confirmation email will be sent to your address.
                    </p>

                    <div class="flex justify-between">
                        <button type="button" @click="currentStep = 1" class="border border-charcoal-200 dark:border-charcoal-600 text-charcoal-600 dark:text-charcoal-300 px-6 py-3 rounded-xl font-semibold hover:bg-charcoal-50 dark:hover:bg-charcoal-700 transition-colors">← Back</button>
                        <button type="submit" class="bg-gold-500 hover:bg-gold-600 text-white px-10 py-3 rounded-xl font-semibold transition-colors shadow-gold">
                            Confirm Reservation ✓
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
function reservationForm() {
    return {
        currentStep: 0,
        form: { name: '{{ old('name', auth()->user()?->name) }}', email: '{{ old('email', auth()->user()?->email) }}', phone: '{{ old('phone', auth()->user()?->phone) }}', party_size: '{{ old('party_size', 2) }}' },
        selectedDate: '{{ old('date') }}',
        selectedTime: '{{ old('time') }}',
        selectedBranch: '{{ $branches->first()?->id }}',
        slots: [],
        loadingSlots: false,
        today: new Date().toISOString().split('T')[0],
        nextStep() { this.currentStep++; if (this.currentStep === 1 && this.selectedDate) this.fetchSlots(); },
        async fetchSlots() {
            if (!this.selectedDate) return;
            this.loadingSlots = true; this.slots = [];
            try {
                const r = await fetch(`/reservation/slots?date=${this.selectedDate}&branch_id=${this.selectedBranch}`);
                const d = await r.json();
                this.slots = d.slots || [];
            } catch(e) {}
            this.loadingSlots = false;
        }
    };
}
</script>
@endpush
