@extends('layouts.public')

@section('content')
{{-- Hero --}}
<div class="relative pt-32 pb-20 bg-charcoal-950 text-white">
    <div class="absolute inset-0 opacity-15"><img src="{{ asset('images/blog-bg.jpg') }}" class="w-full h-full object-cover"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-charcoal-950/80 to-charcoal-950"></div>
    <div class="relative max-w-7xl mx-auto px-4 text-center">
        <span class="text-gold-400 text-sm font-medium tracking-[0.3em] uppercase mb-4 block">Stories</span>
        <h1 class="font-display text-6xl font-bold">Our Blog</h1>
        <p class="text-charcoal-300 mt-4 text-lg max-w-xl mx-auto">Culinary stories, recipes, wine notes and inspiration from our kitchen.</p>
    </div>
</div>

<section class="py-20 bg-white dark:bg-charcoal-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Category Filter --}}
        <div class="flex flex-wrap gap-2 justify-center mb-12">
            <a href="{{ route('blog.index') }}"
               class="px-5 py-2 rounded-full text-sm font-semibold transition-all {{ !request('category') ? 'bg-gold-500 text-white' : 'bg-charcoal-100 dark:bg-charcoal-800 text-charcoal-600 dark:text-charcoal-300 hover:bg-gold-100 hover:text-gold-700' }}">
                All Posts
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('blog.index', ['category' => $cat->slug]) }}"
               class="px-5 py-2 rounded-full text-sm font-semibold transition-all {{ request('category')===$cat->slug ? 'bg-gold-500 text-white' : 'bg-charcoal-100 dark:bg-charcoal-800 text-charcoal-600 dark:text-charcoal-300 hover:bg-gold-100 hover:text-gold-700' }}">
                {{ $cat->name }} ({{ $cat->posts_count }})
            </a>
            @endforeach
        </div>

        {{-- Featured Posts --}}
        @if($featuredPosts->count() && !request()->hasAny(['category','search','tag']))
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-16">
            @foreach($featuredPosts as $i => $post)
            <a href="{{ route('blog.show',$post->slug) }}"
               class="{{ $i===0 ? 'lg:col-span-2 lg:row-span-1' : '' }} group block bg-white dark:bg-charcoal-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-charcoal-50 dark:border-charcoal-700">
                <div class="{{ $i===0 ? 'aspect-video' : 'aspect-[16/10]' }} overflow-hidden">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <div class="p-6">
                    @if($post->category)<span class="text-xs font-semibold text-gold-500 uppercase tracking-wider">{{ $post->category->name }}</span>@endif
                    <h2 class="{{ $i===0 ? 'text-2xl' : 'text-lg' }} font-display font-bold text-charcoal-900 dark:text-white mt-2 mb-2 group-hover:text-gold-600 transition-colors leading-tight">{{ $post->title }}</h2>
                    <p class="text-charcoal-500 dark:text-charcoal-400 text-sm line-clamp-2 leading-relaxed">{{ $post->excerpt }}</p>
                    <div class="flex items-center gap-3 mt-4 text-xs text-charcoal-400">
                        <img src="{{ $post->author->avatar_url }}" class="w-6 h-6 rounded-full">
                        <span>{{ $post->author->name }}</span>
                        <span>·</span>
                        <span>{{ $post->published_at->format('M d, Y') }}</span>
                        <span>·</span>
                        <span>{{ $post->reading_time }} min read</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @endif

        {{-- All Posts Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($posts as $post)
            <a href="{{ route('blog.show',$post->slug) }}" class="group block bg-white dark:bg-charcoal-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-charcoal-50 dark:border-charcoal-700">
                <div class="aspect-video overflow-hidden">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy">
                </div>
                <div class="p-6">
                    @if($post->category)<span class="text-xs font-semibold text-gold-500 uppercase tracking-wider">{{ $post->category->name }}</span>@endif
                    <h3 class="font-display text-xl font-bold text-charcoal-900 dark:text-white mt-2 mb-2 group-hover:text-gold-600 transition-colors leading-tight line-clamp-2">{{ $post->title }}</h3>
                    <p class="text-charcoal-500 dark:text-charcoal-400 text-sm line-clamp-3 leading-relaxed mb-4">{{ $post->excerpt }}</p>
                    <div class="flex items-center justify-between pt-4 border-t border-charcoal-100 dark:border-charcoal-700">
                        <div class="flex items-center gap-2">
                            <img src="{{ $post->author->avatar_url }}" class="w-7 h-7 rounded-full">
                            <span class="text-charcoal-600 dark:text-charcoal-300 text-xs font-medium">{{ $post->author->name }}</span>
                        </div>
                        <span class="text-charcoal-400 text-xs">{{ $post->published_at->format('M d') }} · {{ $post->reading_time }}min</span>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-3 text-center py-16 text-charcoal-400">
                <p class="text-5xl mb-4">📰</p>
                <p class="text-lg font-medium">No posts found</p>
            </div>
            @endforelse
        </div>

        @if($posts->hasPages())
        <div class="mt-12">{{ $posts->links() }}</div>
        @endif
    </div>
</section>
@endsection
