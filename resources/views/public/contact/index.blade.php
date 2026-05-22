{{-- resources/views/public/contact/index.blade.php --}}
@extends('layouts.public')

@section('content')
<div class="pt-32 pb-20 bg-white dark:bg-charcoal-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16">
            <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase mb-3 block">Get In Touch</span>
            <h1 class="font-display text-5xl font-bold text-charcoal-900 dark:text-white">Contact Us</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">

            {{-- Contact Form --}}
            <div class="bg-cream-50 dark:bg-charcoal-800 rounded-3xl p-8">
                <h2 class="font-display text-2xl font-semibold text-charcoal-900 dark:text-white mb-6">Send a Message</h2>

                @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 flex items-center gap-2 mb-6 text-sm">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" required value="{{ old('name') }}" class="form-input">
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" class="form-input">
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" required value="{{ old('email') }}" class="form-input">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Subject</label>
                        <select name="subject" class="form-input">
                            <option value="">Select a topic</option>
                            @foreach(['General Inquiry','Reservation','Private Dining','Events & Catering','Feedback','Other'] as $s)
                            <option value="{{ $s }}" {{ old('subject')===$s?'selected':'' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Message *</label>
                        <textarea name="message" required rows="5" class="form-input resize-none" placeholder="How can we help you?">{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="w-full btn-gold justify-center py-4">Send Message →</button>
                </form>
            </div>

            {{-- Contact Info + Map --}}
            <div class="space-y-8">
                <div>
                    <h2 class="font-display text-2xl font-semibold text-charcoal-900 dark:text-white mb-6">Visit Us</h2>
                    <div class="space-y-5">
                        @foreach([
                            ['icon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'label'=>'Address', 'value'=> \App\Models\Setting::get('restaurant_address','123 Fifth Avenue, New York, NY 10001')],
                            ['icon'=>'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'label'=>'Phone', 'value'=> \App\Models\Setting::get('restaurant_phone','+1 (212) 555-0198'), 'href'=>'tel:'.preg_replace('/\s+/','',' \App\Models\Setting::get("restaurant_phone","") ')],
                            ['icon'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'label'=>'Email', 'value'=> \App\Models\Setting::get('restaurant_email','hello@legourmet.com'), 'href'=>'mailto:'.\App\Models\Setting::get('restaurant_email','')],
                        ] as $info)
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-gold-100 dark:bg-gold-900/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $info['icon'] }}"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-charcoal-400 dark:text-charcoal-500 text-xs uppercase tracking-wider mb-1">{{ $info['label'] }}</p>
                                @if(isset($info['href']))
                                <a href="{{ $info['href'] }}" class="text-charcoal-800 dark:text-white font-medium hover:text-gold-600 transition-colors">{{ $info['value'] }}</a>
                                @else
                                <p class="text-charcoal-800 dark:text-white font-medium">{{ $info['value'] }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Opening Hours --}}
                @php $branch = \App\Models\Branch::where('is_main',true)->with('openingHours')->first(); @endphp
                @if($branch)
                <div class="bg-charcoal-950 text-white rounded-2xl p-6">
                    <h3 class="font-display text-lg font-semibold mb-4">Opening Hours</h3>
                    <div class="space-y-2">
                        @foreach($branch->openingHours as $hours)
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal-300 capitalize">{{ $hours->day }}</span>
                            <span class="{{ $hours->is_closed ? 'text-red-400' : 'text-gold-400' }} font-medium">
                                {{ $hours->formatted_hours }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Map Placeholder --}}
                <div class="aspect-video bg-charcoal-100 dark:bg-charcoal-800 rounded-2xl overflow-hidden">
                    @if(\App\Models\Setting::get('google_maps_api_key'))
                    <iframe
                        src="https://www.google.com/maps/embed/v1/place?key={{ \App\Models\Setting::get('google_maps_api_key') }}&q={{ urlencode(\App\Models\Setting::get('restaurant_address','')) }}"
                        width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>
                    @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-charcoal-400 gap-3">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <p class="text-sm">Add Google Maps API key in Settings</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
