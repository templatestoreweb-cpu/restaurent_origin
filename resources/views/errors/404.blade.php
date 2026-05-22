@extends('layouts.public')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-white dark:bg-charcoal-950 pt-16">
    <div class="text-center px-4">
        <div class="font-display text-[10rem] font-bold text-charcoal-100 dark:text-charcoal-800 leading-none select-none">404</div>
        <h1 class="font-display text-4xl font-bold text-charcoal-900 dark:text-white -mt-8 mb-4">Page Not Found</h1>
        <p class="text-charcoal-500 dark:text-charcoal-400 text-lg mb-8 max-w-md mx-auto">
            The page you're looking for doesn't exist or has been moved.
        </p>
        <div class="flex flex-wrap gap-3 justify-center">
            <a href="{{ route('home') }}" class="btn-gold">Go to Homepage</a>
            <a href="{{ route('menu.index') }}" class="btn-outline">View Menu</a>
        </div>
    </div>
</div>
@endsection
