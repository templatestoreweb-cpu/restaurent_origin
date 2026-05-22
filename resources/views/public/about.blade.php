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
            <span class="text-gold-400 text-sm font-medium tracking-[0.3em] uppercase">Our Story</span>
            <div class="h-px w-12 bg-gold-400"></div>
        </div>
        <h1 class="font-display text-5xl md:text-7xl font-bold text-white mb-6">About Us</h1>
        <p class="text-charcoal-300 text-xl max-w-2xl mx-auto">
            {{ \App\Models\Setting::get('about_subtitle', 'Crafting memorable dining experiences since ' . \App\Models\Setting::get('about_founded_year', '2009')) }}
        </p>
    </div>
</section>

{{-- Stats --}}
<section class="py-16 bg-gold-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-charcoal-950 font-display">{{ $stats['years'] }}+</div>
                <div class="text-charcoal-800 font-medium mt-1">Years of Excellence</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-charcoal-950 font-display">{{ $stats['dishes'] }}+</div>
                <div class="text-charcoal-800 font-medium mt-1">Signature Dishes</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-charcoal-950 font-display">{{ $stats['customers'] }}</div>
                <div class="text-charcoal-800 font-medium mt-1">Happy Customers</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-charcoal-950 font-display">{{ $stats['awards'] }}</div>
                <div class="text-charcoal-800 font-medium mt-1">Awards Won</div>
            </div>
        </div>
    </div>
</section>

{{-- Story --}}
<section class="py-24 bg-white dark:bg-charcoal-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-px w-12 bg-gold-400"></div>
                    <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase">Our Journey</span>
                </div>
                <h2 class="font-display text-4xl md:text-5xl font-bold text-charcoal-900 dark:text-white mb-6">
                    {{ \App\Models\Setting::get('about_heading', 'A Passion for Culinary Excellence') }}
                </h2>
                <div class="prose prose-lg dark:prose-invert text-charcoal-600 dark:text-charcoal-300 space-y-4">
                    <p>{{ \App\Models\Setting::get('about_story_paragraph_1', 'Our restaurant was born from a deep love of food, family, and community. Since opening our doors, we have been committed to delivering an exceptional dining experience that goes beyond just the food on your plate.') }}</p>
                    <p>{{ \App\Models\Setting::get('about_story_paragraph_2', 'Every dish we create is crafted with the finest locally sourced ingredients, prepared by our passionate team of chefs who bring creativity and skill to every plate. We believe that great food is best enjoyed in great company.') }}</p>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-square rounded-2xl overflow-hidden bg-charcoal-100 dark:bg-charcoal-800">
                    <img src="{{ \App\Models\Setting::get('about_image', asset('images/hero-bg.jpg')) }}"
                         alt="Our restaurant"
                         class="w-full h-full object-cover"
                         onerror="this.src='{{ asset('images/placeholder-dish.jpg') }}'">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-gold-500 rounded-2xl p-6 shadow-xl">
                    <div class="text-3xl font-bold text-charcoal-950 font-display">{{ \App\Models\Setting::get('about_years_experience', 15) }}+</div>
                    <div class="text-charcoal-800 text-sm font-medium">Years of Passion</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Team / Chefs --}}
@if($chefs->count())
<section class="py-24 bg-charcoal-50 dark:bg-charcoal-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="flex items-center justify-center gap-3 mb-4">
                <div class="h-px w-12 bg-gold-400"></div>
                <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase">The Team</span>
                <div class="h-px w-12 bg-gold-400"></div>
            </div>
            <h2 class="font-display text-4xl md:text-5xl font-bold text-charcoal-900 dark:text-white mb-4">Meet Our Chefs</h2>
            <p class="text-charcoal-600 dark:text-charcoal-300 text-xl max-w-2xl mx-auto">
                The talented culinary artists behind every extraordinary dish.
            </p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($chefs as $chef)
            <div class="group text-center">
                <div class="relative mb-6 mx-auto w-48 h-48 rounded-full overflow-hidden ring-4 ring-transparent group-hover:ring-gold-400 transition-all duration-300">
                    @if($chef->image)
                        <img src="{{ str_starts_with($chef->image, 'http') ? $chef->image : asset('storage/' . $chef->image) }}"
                             alt="{{ $chef->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-charcoal-200 dark:bg-charcoal-700 flex items-center justify-center">
                            <svg class="w-20 h-20 text-charcoal-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                        </div>
                    @endif
                </div>
                <h3 class="font-display text-xl font-bold text-charcoal-900 dark:text-white">{{ $chef->name }}</h3>
                <p class="text-gold-500 text-sm font-medium mt-1">{{ $chef->role }}</p>
                @if($chef->bio)
                <p class="text-charcoal-600 dark:text-charcoal-400 text-sm mt-3 leading-relaxed line-clamp-3">{{ $chef->bio }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Testimonials --}}
@if($testimonials->count())
<section class="py-24 bg-white dark:bg-charcoal-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="flex items-center justify-center gap-3 mb-4">
                <div class="h-px w-12 bg-gold-400"></div>
                <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase">Testimonials</span>
                <div class="h-px w-12 bg-gold-400"></div>
            </div>
            <h2 class="font-display text-4xl md:text-5xl font-bold text-charcoal-900 dark:text-white mb-4">What Our Guests Say</h2>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($testimonials as $testimonial)
            <div class="bg-charcoal-50 dark:bg-charcoal-800 rounded-2xl p-8">
                <div class="flex gap-1 mb-4">
                    @for($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 {{ $i <= ($testimonial->rating ?? 5) ? 'text-gold-400' : 'text-charcoal-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-charcoal-700 dark:text-charcoal-300 italic mb-6">"{{ $testimonial->content }}"</p>
                <div class="font-semibold text-charcoal-900 dark:text-white">{{ $testimonial->name }}</div>
                @if($testimonial->location)
                <div class="text-charcoal-500 text-sm">{{ $testimonial->location }}</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
