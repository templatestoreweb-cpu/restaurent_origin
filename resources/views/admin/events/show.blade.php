@extends('layouts.admin')
@section('title', $event->title)
@section('content')
<div class="max-w-3xl space-y-5">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.events.index') }}" class="text-slate-500 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-slate-800">{{ $event->title }}</h1>
        </div>
        <a href="{{ route('admin.events.edit', $event) }}" class="btn-primary">Edit</a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
        @if($event->image)<img src="{{ $event->image_url }}" class="w-full max-h-64 object-cover rounded-xl" alt="">@endif
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-slate-400">Date:</span> <span class="font-medium text-slate-700">{{ $event->start_date->format('M j, Y g:i A') }}</span></div>
            <div><span class="text-slate-400">Status:</span> <span class="font-medium text-slate-700 capitalize">{{ $event->status }}</span></div>
            <div><span class="text-slate-400">Location:</span> <span class="font-medium text-slate-700">{{ $event->location ?? '—' }}</span></div>
            <div><span class="text-slate-400">Price:</span> <span class="font-medium text-slate-700">{{ $event->price > 0 ? '$'.number_format($event->price,2) : 'Free' }}</span></div>
            <div><span class="text-slate-400">Capacity:</span> <span class="font-medium text-slate-700">{{ $event->capacity ?? 'Unlimited' }}</span></div>
        </div>
        @if($event->description)<div class="pt-4 border-t border-slate-100 text-slate-600 text-sm leading-relaxed">{!! nl2br(e($event->description)) !!}</div>@endif
    </div>
</div>
@endsection
