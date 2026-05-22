@extends('layouts.admin')
@section('title', 'Upload Image')
@section('content')
<div class="max-w-2xl space-y-5">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.gallery.index') }}" class="text-slate-500 hover:text-slate-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Upload Image</h1>
    </div>
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-5">

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Image <span class="text-red-500">*</span></label>
                <input type="file" name="image" accept="image/*" required class="form-input-admin w-full">
                @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-input-admin w-full" placeholder="Optional title">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Category <span class="text-red-500">*</span></label>
                <select name="category" required class="form-input-admin w-full">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', 'food') === $cat ? 'selected' : '' }}>
                            {{ ucfirst($cat) }}
                        </option>
                    @endforeach
                </select>
                @error('category')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Description</label>
                <textarea name="description" rows="3" class="form-input-admin w-full" placeholder="Optional description">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="form-input-admin w-full">
            </div>

            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" id="is_featured" value="1"
                       {{ old('is_featured') ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                <span class="text-sm font-medium text-slate-700">Feature this image</span>
            </label>

        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Upload</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
