@extends('layouts.public')

@section('content')
<article class="pt-32 pb-20 bg-white dark:bg-charcoal-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-charcoal-400 mb-8">
            <a href="{{ route('home') }}" class="hover:text-gold-600 transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}" class="hover:text-gold-600 transition-colors">Blog</a>
            @if($post->category)
            <span>/</span>
            <a href="{{ route('blog.index', ['category'=>$post->category->slug]) }}" class="hover:text-gold-600 transition-colors">{{ $post->category->name }}</a>
            @endif
        </nav>

        {{-- Category --}}
        @if($post->category)
        <span class="text-xs font-semibold text-gold-500 uppercase tracking-[0.2em] mb-4 block">{{ $post->category->name }}</span>
        @endif

        {{-- Title --}}
        <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold text-charcoal-900 dark:text-white leading-tight mb-6">
            {{ $post->title }}
        </h1>

        {{-- Meta --}}
        <div class="flex flex-wrap items-center gap-4 pb-8 border-b border-charcoal-100 dark:border-charcoal-800 mb-8">
            <div class="flex items-center gap-3">
                <img src="{{ $post->author->avatar_url }}" alt="{{ $post->author->name }}" class="w-10 h-10 rounded-full object-cover">
                <div>
                    <p class="font-semibold text-charcoal-800 dark:text-white text-sm">{{ $post->author->name }}</p>
                    <p class="text-charcoal-400 text-xs">{{ $post->published_at->format('F j, Y') }}</p>
                </div>
            </div>
            <span class="text-charcoal-300 dark:text-charcoal-700">·</span>
            <span class="text-charcoal-500 text-sm">{{ $post->reading_time }} min read</span>
            <span class="text-charcoal-300 dark:text-charcoal-700">·</span>
            <span class="text-charcoal-500 text-sm">{{ number_format($post->views_count) }} views</span>

            {{-- Share buttons --}}
            <div class="ml-auto flex gap-2">
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(request()->url()) }}" target="_blank"
                   class="w-9 h-9 rounded-full bg-charcoal-100 dark:bg-charcoal-800 flex items-center justify-center text-charcoal-500 hover:bg-gold-500 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                </a>
                <button onclick="navigator.clipboard.writeText(window.location.href).then(()=>alert('Link copied!'))"
                        class="w-9 h-9 rounded-full bg-charcoal-100 dark:bg-charcoal-800 flex items-center justify-center text-charcoal-500 hover:bg-gold-500 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                </button>
            </div>
        </div>

        {{-- Featured Image --}}
        <div class="aspect-video rounded-2xl overflow-hidden mb-10 shadow-xl">
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
        </div>

        {{-- Excerpt --}}
        @if($post->excerpt)
        <p class="text-xl text-charcoal-600 dark:text-charcoal-300 leading-relaxed mb-8 font-light italic border-l-4 border-gold-400 pl-6">
            {{ $post->excerpt }}
        </p>
        @endif

        {{-- Content --}}
        <div class="prose prose-lg prose-charcoal dark:prose-invert max-w-none
                    prose-headings:font-display prose-headings:text-charcoal-900 dark:prose-headings:text-white
                    prose-a:text-gold-600 prose-a:no-underline hover:prose-a:underline
                    prose-img:rounded-2xl prose-img:shadow-lg
                    prose-blockquote:border-gold-400 prose-blockquote:text-charcoal-600">
            {!! $post->content !!}
        </div>

        {{-- Tags --}}
        @if($post->tags)
        <div class="flex flex-wrap gap-2 mt-10 pt-8 border-t border-charcoal-100 dark:border-charcoal-800">
            <span class="text-charcoal-500 text-sm font-medium mr-2">Tags:</span>
            @foreach($post->tags as $tag)
            <a href="{{ route('blog.index', ['tag' => $tag]) }}"
               class="px-3 py-1 bg-charcoal-100 dark:bg-charcoal-800 text-charcoal-600 dark:text-charcoal-300 rounded-full text-sm hover:bg-gold-100 hover:text-gold-700 transition-colors">
                #{{ $tag }}
            </a>
            @endforeach
        </div>
        @endif

        {{-- Author Bio --}}
        <div class="mt-12 p-6 bg-cream-50 dark:bg-charcoal-800 rounded-2xl flex items-start gap-5">
            <img src="{{ $post->author->avatar_url }}" class="w-16 h-16 rounded-full object-cover flex-shrink-0">
            <div>
                <p class="font-semibold text-charcoal-900 dark:text-white text-lg">{{ $post->author->name }}</p>
                <p class="text-charcoal-500 dark:text-charcoal-400 text-sm mt-1 leading-relaxed">
                    Culinary writer and food enthusiast at {{ \App\Models\Setting::get('restaurant_name') }}.
                    Passionate about sharing stories from our kitchen and the people behind every dish.
                </p>
            </div>
        </div>

        {{-- Related Posts --}}
        @if($related->count())
        <div class="mt-16">
            <h2 class="font-display text-3xl font-bold text-charcoal-900 dark:text-white mb-8">Related Articles</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($related as $rel)
                <a href="{{ route('blog.show',$rel->slug) }}" class="group block bg-white dark:bg-charcoal-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 border border-charcoal-50 dark:border-charcoal-700">
                    <div class="aspect-video overflow-hidden"><img src="{{ $rel->image_url }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy"></div>
                    <div class="p-5">
                        <h3 class="font-display text-base font-semibold text-charcoal-900 dark:text-white group-hover:text-gold-600 transition-colors line-clamp-2">{{ $rel->title }}</h3>
                        <p class="text-charcoal-400 text-xs mt-2">{{ $rel->published_at->format('M d, Y') }} · {{ $rel->reading_time }}min</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</article>
@endsection
