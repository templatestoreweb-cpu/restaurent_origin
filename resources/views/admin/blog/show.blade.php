@extends('layouts.admin')
@section('title', $blog->title)

@section('content')
<div class="max-w-4xl space-y-5">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.blog.index') }}" class="text-slate-500 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-slate-800">{{ $blog->title }}</h1>
        </div>
        <a href="{{ route('admin.blog.edit', $blog) }}" class="btn-primary">Edit Post</a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
        @if($blog->featured_image)
        <img src="{{ asset('storage/' . $blog->featured_image) }}" class="w-full max-h-64 object-cover rounded-xl" alt="">
        @endif
        <div class="flex gap-3">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $blog->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst($blog->status) }}</span>
            @if($blog->category)<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">{{ $blog->category->name }}</span>@endif
        </div>
        @if($blog->excerpt)<p class="text-slate-500 italic">{{ $blog->excerpt }}</p>@endif
        <div class="prose max-w-none text-slate-700">{!! nl2br(e($blog->content)) !!}</div>
        <div class="text-xs text-slate-400 pt-4 border-t border-slate-100">
            Published: {{ $blog->published_at?->format('M j, Y g:i A') ?? 'Not published' }}
            &bull; Created: {{ $blog->created_at->format('M j, Y') }}
        </div>
    </div>
</div>
@endsection
