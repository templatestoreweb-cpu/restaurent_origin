@extends('layouts.public')

@section('content')

{{-- Hero --}}
<section class="relative py-32 bg-charcoal-950 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-charcoal-950/80 to-charcoal-950"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="flex items-center justify-center gap-3 mb-4">
            <div class="h-px w-12 bg-gold-400"></div>
            <span class="text-gold-400 text-sm font-medium tracking-[0.3em] uppercase">Help Center</span>
            <div class="h-px w-12 bg-gold-400"></div>
        </div>
        <h1 class="font-display text-5xl md:text-7xl font-bold text-white mb-6">FAQ</h1>
        <p class="text-charcoal-300 text-xl max-w-2xl mx-auto">
            Answers to the questions we hear most often.
        </p>
    </div>
</section>

{{-- FAQ Content --}}
<section class="py-24 bg-white dark:bg-charcoal-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($faqs->isEmpty())
            <div class="text-center py-16 text-charcoal-500 dark:text-charcoal-400">
                <svg class="w-16 h-16 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-xl font-medium">No FAQs available yet.</p>
            </div>
        @else
            @foreach($faqs as $category => $items)
                @if($category)
                <h2 class="font-display text-2xl font-bold text-charcoal-900 dark:text-white mt-12 mb-6 pb-3 border-b border-charcoal-100 dark:border-charcoal-800 capitalize">
                    {{ $category }}
                </h2>
                @endif
                <div class="space-y-4" x-data="{}">
                    @foreach($items as $faq)
                    <div x-data="{ open: false }"
                         class="border border-charcoal-100 dark:border-charcoal-800 rounded-xl overflow-hidden">
                        <button @click="open = !open"
                                class="w-full flex items-center justify-between px-6 py-5 text-left bg-charcoal-50 dark:bg-charcoal-800 hover:bg-charcoal-100 dark:hover:bg-charcoal-700 transition-colors">
                            <span class="font-semibold text-charcoal-900 dark:text-white pr-4">{{ $faq->question }}</span>
                            <svg class="w-5 h-5 text-gold-500 flex-shrink-0 transition-transform duration-200"
                                 :class="open ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="px-6 py-5 bg-white dark:bg-charcoal-900 text-charcoal-600 dark:text-charcoal-300 leading-relaxed">
                            {!! nl2br(e($faq->answer)) !!}
                        </div>
                    </div>
                    @endforeach
                </div>
            @endforeach
        @endif

        {{-- Contact CTA --}}
        <div class="mt-16 text-center bg-charcoal-50 dark:bg-charcoal-800 rounded-2xl p-10">
            <h3 class="font-display text-2xl font-bold text-charcoal-900 dark:text-white mb-3">Still have questions?</h3>
            <p class="text-charcoal-600 dark:text-charcoal-400 mb-6">Our team is happy to help with anything not covered above.</p>
            <a href="{{ route('contact.index') }}"
               class="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-charcoal-950 font-semibold px-8 py-3 rounded-xl transition-colors">
                Contact Us
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
