@extends('layouts.admin')
@section('title', 'Gallery Item')
@section('content')
<div class="max-w-2xl space-y-5">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.gallery.index') }}" class="text-slate-500 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-slate-800">{{ $gallery->title ?? 'Gallery Item' }}</h1>
        </div>
        <a href="{{ route('admin.gallery.edit', $gallery) }}" class="btn-primary">Edit</a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
        <img src="{{ $gallery->image_url }}" class="w-full max-h-96 object-cover rounded-xl" alt="">
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div><span class="text-slate-400">Category:</span> <span class="font-medium text-slate-700">{{ $gallery->category ?? '—' }}</span></div>
            <div><span class="text-slate-400">Featured:</span> <span class="font-medium text-slate-700">{{ $gallery->is_featured ? 'Yes' : 'No' }}</span></div>
        </div>
        @if($gallery->description)<p class="text-slate-600 text-sm">{{ $gallery->description }}</p>@endif
    </div>
</div>
@endsection
