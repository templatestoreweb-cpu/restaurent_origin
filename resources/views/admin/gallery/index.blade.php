@extends('layouts.admin')
@section('title', 'Gallery')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Gallery</h1>
            <p class="text-slate-500 text-sm mt-0.5">{{ $items->total() }} items</p>
        </div>
        <a href="{{ route('admin.gallery.create') }}" class="btn-primary flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Upload Image
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
        @forelse($items as $item)
        <div class="group relative bg-white rounded-xl border border-slate-100 overflow-hidden">
            <div class="aspect-square bg-slate-100">
                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
            </div>
            <div class="p-3">
                <p class="text-sm font-medium text-slate-700 truncate">{{ $item->title ?? 'Untitled' }}</p>
                @if($item->category)<p class="text-xs text-slate-400 mt-0.5">{{ $item->category }}</p>@endif
            </div>
            <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="{{ route('admin.gallery.edit', $item) }}"
                   class="w-7 h-7 bg-white rounded-lg shadow flex items-center justify-center text-slate-600 hover:text-blue-600">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </a>
                <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this image?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-7 h-7 bg-white rounded-lg shadow flex items-center justify-center text-slate-400 hover:text-red-500">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </form>
            </div>
            @if($item->is_featured)
            <div class="absolute top-2 left-2">
                <span class="bg-gold-500 text-charcoal-950 text-xs font-bold px-1.5 py-0.5 rounded">★</span>
            </div>
            @endif
        </div>
        @empty
        <div class="col-span-full text-center py-16 text-slate-400">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p>No gallery items yet.</p>
        </div>
        @endforelse
    </div>
    @if($items->hasPages())
    <div>{{ $items->links() }}</div>
    @endif
</div>
@endsection
