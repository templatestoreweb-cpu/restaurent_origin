@extends('layouts.admin')
@section('title', 'Edit Blog Post')

@section('content')
<div class="max-w-4xl space-y-5">

    <div class="flex items-center gap-4">
        <a href="{{ route('admin.blog.index') }}" class="text-slate-500 hover:text-slate-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Edit: {{ $blog->title }}</h1>
    </div>

    <form action="{{ route('admin.blog.update', $blog) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')

        <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $blog->title) }}" required class="form-input-admin w-full">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Category</label>
                    <select name="blog_category_id" class="form-input-admin w-full">
                        <option value="">No Category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('blog_category_id', $blog->blog_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status</label>
                    <select name="status" class="form-input-admin w-full">
                        <option value="draft" {{ old('status', $blog->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Excerpt</label>
                <textarea name="excerpt" rows="2" class="form-input-admin w-full">{{ old('excerpt', $blog->excerpt) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Content <span class="text-red-500">*</span></label>
                <textarea name="content" rows="12" required class="form-input-admin w-full font-mono text-sm">{{ old('content', $blog->content) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Featured Image</label>
                @if($blog->featured_image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $blog->featured_image) }}" class="h-32 rounded-lg object-cover" alt="">
                    <p class="text-xs text-slate-400 mt-1">Upload a new image to replace</p>
                </div>
                @endif
                <input type="file" name="featured_image" accept="image/*" class="form-input-admin w-full">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Publish Date</label>
                {{--
                    Display the stored UTC time converted to the app's local timezone so the
                    datetime-local input shows the correct local time to the admin.
                    The controller converts it back to UTC on save.
                --}}
                <input type="datetime-local" name="published_at"
                       value="{{ old('published_at', $blog->published_at?->timezone(config('app.timezone'))->format('Y-m-d\TH:i')) }}"
                       class="form-input-admin w-full">
                <p class="text-xs text-slate-400 mt-1">Leave blank to keep the existing publish date.</p>
            </div>

            {{-- Options row --}}
            <div class="flex items-center gap-6 pt-1">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1"
                           {{ old('is_featured', $blog->is_featured) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                    <span class="text-sm font-medium text-slate-700">Feature this post</span>
                    <span class="text-xs text-slate-400">(shows in homepage highlights)</span>
                </label>

                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="hidden" name="allow_comments" value="0">
                    <input type="checkbox" name="allow_comments" value="1"
                           {{ old('allow_comments', $blog->allow_comments) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                    <span class="text-sm font-medium text-slate-700">Allow comments</span>
                </label>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
            <h3 class="font-semibold text-slate-700">SEO</h3>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1.5">Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $blog->seo_meta['title'] ?? '') }}" class="form-input-admin w-full">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1.5">Meta Description</label>
                <textarea name="meta_description" rows="2" class="form-input-admin w-full">{{ old('meta_description', $blog->seo_meta['description'] ?? '') }}</textarea>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Update Post</button>
            <a href="{{ route('admin.blog.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
