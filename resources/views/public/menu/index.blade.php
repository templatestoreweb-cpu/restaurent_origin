@extends('layouts.public')

@section('content')
{{-- Page Hero --}}
<div class="relative pt-32 pb-20 bg-charcoal-950 text-white">
    <div class="absolute inset-0 opacity-15">
        <img src="{{ asset('images/menu-bg.jpg') }}" class="w-full h-full object-cover">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-charcoal-950/80 to-charcoal-950"></div>
    <div class="relative max-w-7xl mx-auto px-4 text-center">
        <span class="text-gold-400 text-sm font-medium tracking-[0.3em] uppercase mb-4 block">Explore</span>
        <h1 class="font-display text-6xl font-bold">Our Menu</h1>
        <p class="text-charcoal-300 mt-4 text-lg max-w-xl mx-auto">Seasonal ingredients, artful preparation, extraordinary flavors.</p>
    </div>
</div>

<section class="py-16 bg-white dark:bg-charcoal-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Category Pills --}}
        <div class="flex flex-wrap gap-2 justify-center mb-10">
            <a href="{{ route('menu.index') }}"
               class="px-5 py-2 rounded-full text-sm font-semibold transition-all duration-200
                      {{ !request('category') ? 'bg-gold-500 text-white shadow-gold' : 'bg-charcoal-100 dark:bg-charcoal-800 text-charcoal-600 dark:text-charcoal-300 hover:bg-gold-100 hover:text-gold-700' }}">
                All
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('menu.index', ['category' => $cat->slug] + request()->except('category','page')) }}"
               class="px-5 py-2 rounded-full text-sm font-semibold transition-all duration-200
                      {{ request('category') === $cat->slug ? 'bg-gold-500 text-white shadow-gold' : 'bg-charcoal-100 dark:bg-charcoal-800 text-charcoal-600 dark:text-charcoal-300 hover:bg-gold-100 hover:text-gold-700' }}">
                {{ $cat->name }}
                <span class="ml-1 opacity-60 text-xs">({{ $cat->menu_items_count }})</span>
            </a>
            @endforeach
        </div>

        {{-- Search + Filters --}}
        <form method="GET" class="flex flex-wrap gap-3 mb-10">
            @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
            <div class="relative flex-1 min-w-60">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-charcoal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search dishes…"
                       class="w-full pl-10 pr-4 py-3 border border-charcoal-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-800 text-charcoal-900 dark:text-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
            </div>
            <select name="filter" class="border border-charcoal-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-800 text-charcoal-700 dark:text-charcoal-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                <option value="">All Diets</option>
                <option value="vegetarian" {{ request('filter')==='vegetarian'?'selected':'' }}>Vegetarian 🥗</option>
                <option value="vegan"      {{ request('filter')==='vegan'?'selected':'' }}>Vegan 🌱</option>
                <option value="gluten_free"{{ request('filter')==='gluten_free'?'selected':'' }}>Gluten-Free 🌾</option>
                <option value="featured"   {{ request('filter')==='featured'?'selected':'' }}>Featured ⭐</option>
            </select>
            <select name="sort" class="border border-charcoal-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-800 text-charcoal-700 dark:text-charcoal-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                <option value="">Default Order</option>
                <option value="price_asc"  {{ request('sort')==='price_asc'?'selected':'' }}>Price: Low → High</option>
                <option value="price_desc" {{ request('sort')==='price_desc'?'selected':'' }}>Price: High → Low</option>
                <option value="popular"    {{ request('sort')==='popular'?'selected':'' }}>Most Popular</option>
                <option value="rating"     {{ request('sort')==='rating'?'selected':'' }}>Top Rated</option>
            </select>
            <button type="submit" class="bg-charcoal-900 dark:bg-gold-500 hover:bg-gold-600 text-white px-6 py-3 rounded-xl text-sm font-semibold transition-colors">Apply</button>
        </form>

        {{-- Results count --}}
        <div class="mb-6 flex items-center justify-between">
            <p class="text-charcoal-500 text-sm">{{ $items->total() }} dishes found</p>
            @if(request()->hasAny(['search','filter','sort','category']))
            <a href="{{ route('menu.index') }}" class="text-gold-600 text-sm font-medium hover:underline">Clear filters</a>
            @endif
        </div>

        {{-- Grid --}}
        @if($items->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($items as $dish)
            <div class="group bg-white dark:bg-charcoal-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 border border-charcoal-50 dark:border-charcoal-700">
                {{-- Image --}}
                <div class="relative aspect-[4/3] overflow-hidden">
                    <a href="{{ route('menu.show', $dish->slug) }}">
                        <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             loading="lazy">
                    </a>
                    {{-- Badges --}}
                    <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                        @if($dish->is_on_sale) <span class="bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">-{{ $dish->discount_percentage }}%</span> @endif
                        @if($dish->is_new)     <span class="bg-blue-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">New</span> @endif
                        @if($dish->is_popular) <span class="bg-orange-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">🔥 Popular</span> @endif
                    </div>
                    {{-- Dietary --}}
                    <div class="absolute top-3 right-3 flex gap-1">
                        @if($dish->is_vegetarian) <span class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-white text-[10px] font-bold" title="Vegetarian">V</span> @endif
                        @if($dish->is_vegan)      <span class="w-6 h-6 bg-emerald-600 rounded-full flex items-center justify-center text-white text-[10px] font-bold" title="Vegan">VG</span> @endif
                        @if($dish->is_gluten_free)<span class="w-6 h-6 bg-yellow-500 rounded-full flex items-center justify-center text-white text-[10px] font-bold" title="Gluten Free">GF</span> @endif
                    </div>
                    {{-- Quick Add --}}
                    <div class="absolute inset-x-0 bottom-0 p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex justify-center">
                        <button onclick="addToCartQuick({{ $dish->id }}, this)"
                                class="bg-gold-500 hover:bg-gold-600 text-white px-5 py-2.5 rounded-full font-semibold text-sm shadow-gold transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                            + Add to Cart
                        </button>
                    </div>
                </div>
                {{-- Content --}}
                <div class="p-5">
                    <p class="text-xs text-gold-500 font-medium mb-1">{{ $dish->category->name }}</p>
                    <h3 class="font-display text-lg font-semibold text-charcoal-900 dark:text-white mb-2 leading-snug">
                        <a href="{{ route('menu.show', $dish->slug) }}" class="hover:text-gold-600 transition-colors">{{ $dish->name }}</a>
                    </h3>
                    @if($dish->short_description)
                    <p class="text-charcoal-500 dark:text-charcoal-400 text-sm leading-relaxed mb-3 line-clamp-2">{{ $dish->short_description }}</p>
                    @endif
                    <div class="flex items-center justify-between">
                        <div>
                            @if($dish->is_on_sale)<span class="text-charcoal-400 text-xs line-through">${{ number_format($dish->price, 2) }}</span>@endif
                            <span class="font-display text-xl font-bold text-gold-600">${{ number_format($dish->effective_price, 2) }}</span>
                        </div>
                        @if($dish->reviews_count > 0)
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span class="text-sm font-semibold text-charcoal-700 dark:text-charcoal-300">{{ number_format($dish->average_rating, 1) }}</span>
                            <span class="text-charcoal-400 text-xs">({{ $dish->reviews_count }})</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-12">{{ $items->links() }}</div>
        @else
        <div class="text-center py-24">
            <p class="text-6xl mb-4">🍽️</p>
            <h3 class="font-display text-2xl font-semibold text-charcoal-900 dark:text-white mb-2">No dishes found</h3>
            <p class="text-charcoal-500 mb-6">Try adjusting your filters or search term.</p>
            <a href="{{ route('menu.index') }}" class="btn-gold">View All Dishes</a>
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
async function addToCartQuick(id, btn) {
    btn.textContent = 'Adding…';
    btn.disabled = true;
    try {
        const r = await csrfFetch('/cart/add', { method:'POST', body: JSON.stringify({menu_item_id:id, quantity:1}) });
        const d = await r.json();
        if (d.success) {
            btn.textContent = '✓ Added!';
            window.dispatchEvent(new CustomEvent('cart-updated'));
            setTimeout(() => { window.dispatchEvent(new CustomEvent('open-cart')); }, 300);
            setTimeout(() => { btn.textContent = '+ Add to Cart'; btn.disabled = false; }, 2000);
        }
    } catch(e) { btn.textContent = '+ Add to Cart'; btn.disabled = false; }
}
</script>
@endpush
