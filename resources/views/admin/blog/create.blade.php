@extends('layouts.admin')
@section('title', 'New Blog Post')

@section('content')
<div class="max-w-4xl space-y-5">

    <div class="flex items-center gap-4">
        <a href="{{ route('admin.blog.index') }}" class="text-slate-500 hover:text-slate-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-slate-800">New Blog Post</h1>
    </div>

    <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required class="form-input-admin w-full" placeholder="Post title">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Category</label>
                    <select name="blog_category_id" class="form-input-admin w-full">
                        <option value="">No Category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('blog_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="form-input-admin w-full">
                        <option value="draft" {{ old('status','draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Excerpt</label>
                <textarea name="excerpt" rows="2" class="form-input-admin w-full" placeholder="Short summary…">{{ old('excerpt') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Content <span class="text-red-500">*</span></label>
                <textarea name="content" rows="12" required class="form-input-admin w-full font-mono text-sm" placeholder="Write your post here…">{{ old('content') }}</textarea>
                @error('content')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Featured Image</label>
                <input type="file" name="featured_image" accept="image/*" class="form-input-admin w-full">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Publish Date</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="form-input-admin w-full">
                <p class="text-xs text-slate-400 mt-1">Leave blank to publish immediately when status is set to Published.</p>
            </div>

            {{-- Options row --}}
            <div class="flex items-center gap-6 pt-1">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1"
                           {{ old('is_featured') ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                    <span class="text-sm font-medium text-slate-700">Feature this post</span>
                    <span class="text-xs text-slate-400">(shows in homepage highlights)</span>
                </label>

                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="hidden" name="allow_comments" value="0">
                    <input type="checkbox" name="allow_comments" value="1"
                           {{ old('allow_comments', true) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                    <span class="text-sm font-medium text-slate-700">Allow comments</span>
                </label>
            </div>
        </div>

        {{-- SEO --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
            <h3 class="font-semibold text-slate-700">SEO (Optional)</h3>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1.5">Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title') }}" class="form-input-admin w-full">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1.5">Meta Description</label>
                <textarea name="meta_description" rows="2" class="form-input-admin w-full">{{ old('meta_description') }}</textarea>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Create Post</button>
            <a href="{{ route('admin.blog.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
