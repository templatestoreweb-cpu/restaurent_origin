@extends('layouts.public')

@section('content')
<div class="pt-32 pb-20 bg-white dark:bg-charcoal-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-14">
            <span class="text-gold-500 text-sm font-medium tracking-[0.3em] uppercase mb-3 block">Visual Journey</span>
            <h1 class="font-display text-5xl font-bold text-charcoal-900 dark:text-white">Our Gallery</h1>
        </div>

        {{-- Category Filter --}}
        <div class="flex flex-wrap gap-2 justify-center mb-10" x-data="{ active: 'all' }">
            @foreach(['all'=>'All','food'=>'🍽️ Food','ambiance'=>'✨ Ambiance','events'=>'🎉 Events','team'=>'👨‍🍳 Team'] as $key => $label)
            <button @click="active = '{{ $key }}'; filterGallery('{{ $key }}')"
                    :class="active === '{{ $key }}' ? 'bg-gold-500 text-white shadow-gold' : 'bg-charcoal-100 dark:bg-charcoal-800 text-charcoal-600 dark:text-charcoal-300 hover:bg-gold-100 hover:text-gold-700'"
                    class="px-5 py-2 rounded-full text-sm font-semibold transition-all duration-200">
                {{ $label }}
            </button>
            @endforeach
        </div>

        {{-- Masonry Grid --}}
        <div class="columns-1 sm:columns-2 lg:columns-3 gap-4 space-y-4" id="gallery-grid">
            @foreach($items->flatten() as $item)
            <div class="gallery-item break-inside-avoid group relative overflow-hidden rounded-2xl cursor-pointer" data-category="{{ $item->category }}"
                 onclick="openGalleryLightbox('{{ $item->image_url }}', '{{ addslashes($item->title ?? '') }}')">
                <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                     class="w-full object-cover transition-transform duration-700 group-hover:scale-110"
                     loading="lazy">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition-colors duration-300 flex items-end p-5">
                    <div class="translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                        @if($item->title)<p class="text-white font-semibold">{{ $item->title }}</p>@endif
                        @if($item->description)<p class="text-white/70 text-sm mt-1">{{ $item->description }}</p>@endif
                    </div>
                </div>
                {{-- Zoom icon --}}
                <div class="absolute top-4 right-4 w-9 h-9 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Lightbox --}}
        <div id="lightbox" class="fixed inset-0 bg-black/95 z-50 hidden items-center justify-center p-4" onclick="closeLightbox()">
            <button class="absolute top-4 right-4 text-white/70 hover:text-white p-2">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <img id="lightbox-img" src="" alt="" class="max-w-full max-h-[90vh] object-contain rounded-xl shadow-2xl" onclick="event.stopPropagation()">
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 text-center">
                <p id="lightbox-title" class="text-white font-semibold"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function filterGallery(category) {
    const items = document.querySelectorAll('.gallery-item');
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function openGalleryLightbox(src, title) {
    const lb = document.getElementById('lightbox');
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-title').textContent = title;
    lb.classList.remove('hidden');
    lb.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lb = document.getElementById('lightbox');
    lb.classList.add('hidden');
    lb.classList.remove('flex');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>
@endpush
