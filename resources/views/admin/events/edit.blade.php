@extends('layouts.admin')
@section('title', 'Edit Event')

@section('content')
<div class="max-w-3xl space-y-5">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.events.index') }}" class="text-slate-500 hover:text-slate-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Edit: {{ $event->title }}</h1>
    </div>

    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')

        <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required class="form-input-admin w-full">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Short Description</label>
                <textarea name="short_description" rows="2" class="form-input-admin w-full">{{ old('short_description', $event->short_description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Full Description</label>
                <textarea name="description" rows="6" class="form-input-admin w-full">{{ old('description', $event->description) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Start Date <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="start_date" value="{{ old('start_date', $event->start_date->format('Y-m-d\TH:i')) }}" required class="form-input-admin w-full">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">End Date</label>
                    <input type="datetime-local" name="end_date" value="{{ old('end_date', $event->end_date?->format('Y-m-d\TH:i')) }}" class="form-input-admin w-full">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Location</label>
                    <input type="text" name="location" value="{{ old('location', $event->location) }}" class="form-input-admin w-full">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status</label>
                    <select name="status" required class="form-input-admin w-full">
                        @foreach(['upcoming','ongoing','past','cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status', $event->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Price ($)</label>
                    <input type="number" name="price" value="{{ old('price', $event->price) }}" min="0" step="0.01" class="form-input-admin w-full">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Capacity</label>
                    <input type="number" name="capacity" value="{{ old('capacity', $event->capacity) }}" min="1" class="form-input-admin w-full">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Event Image</label>
                @if($event->image)
                <div class="mb-3">
                    <img src="{{ $event->image_url }}" class="h-32 rounded-lg object-cover" alt="">
                    <p class="text-xs text-slate-400 mt-1">Upload to replace</p>
                </div>
                @endif
                <input type="file" name="image" accept="image/*" class="form-input-admin w-full">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $event->is_featured) ? 'checked' : '' }} class="rounded">
                <label for="is_featured" class="text-sm font-medium text-slate-700">Feature this event on the homepage</label>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Update Event</button>
            <a href="{{ route('admin.events.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
