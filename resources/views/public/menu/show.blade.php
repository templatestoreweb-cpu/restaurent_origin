@extends('layouts.public')

@section('content')
<div class="pt-24 pb-16 bg-white dark:bg-charcoal-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-charcoal-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-gold-600 transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('menu.index') }}" class="hover:text-gold-600 transition-colors">Menu</a>
            <span>/</span>
            <a href="{{ route('menu.index', ['category' => $item->category->slug]) }}" class="hover:text-gold-600 transition-colors">{{ $item->category->name }}</a>
            <span>/</span>
            <span class="text-charcoal-800 dark:text-white">{{ $item->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12" x-data="menuItemPage()">

            {{-- Image Gallery --}}
            <div>
                <div class="aspect-[4/3] rounded-3xl overflow-hidden shadow-xl mb-4">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}"
                         class="w-full h-full object-cover" id="main-image">
                </div>
                @if($item->gallery_images)
                <div class="grid grid-cols-4 gap-2">
                    @foreach(array_merge([$item->image_url], $item->gallery_images) as $img)
                    <button onclick="document.getElementById('main-image').src='{{ $img }}'"
                            class="aspect-square rounded-xl overflow-hidden border-2 border-transparent hover:border-gold-400 transition-colors">
                        <img src="{{ $img }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Product Info --}}
            <div>
                {{-- Category + Badges --}}
                <div class="flex items-center gap-2 mb-3 flex-wrap">
                    <a href="{{ route('menu.index', ['category'=>$item->category->slug]) }}"
                       class="text-gold-500 text-sm font-semibold hover:text-gold-600 transition-colors">{{ $item->category->name }}</a>
                    @if($item->is_new)     <span class="badge-blue">New</span> @endif
                    @if($item->is_popular) <span class="badge px-2 py-0.5 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold">🔥 Popular</span> @endif
                    @if($item->is_featured)<span class="badge-gold">Featured</span> @endif
                </div>

                <h1 class="font-display text-4xl md:text-5xl font-bold text-charcoal-900 dark:text-white mb-4">{{ $item->name }}</h1>

                {{-- Rating --}}
                @if($item->reviews_count > 0)
                <div class="flex items-center gap-3 mb-5">
                    <div class="flex gap-0.5">
                        @foreach($item->star_rating as $star)
                        <svg class="w-5 h-5 {{ $star==='full'?'text-gold-400':($star==='half'?'text-gold-300':'text-charcoal-200 dark:text-charcoal-600') }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endforeach
                    </div>
                    <span class="text-charcoal-700 dark:text-charcoal-200 font-semibold">{{ number_format($item->average_rating,1) }}</span>
                    <a href="#reviews" class="text-charcoal-400 text-sm hover:text-gold-600 transition-colors">{{ $item->reviews_count }} reviews</a>
                </div>
                @endif

                {{-- Price --}}
                <div class="flex items-baseline gap-3 mb-6">
                    <span class="font-display text-4xl font-bold text-gold-600">${{ number_format($item->effective_price, 2) }}</span>
                    @if($item->is_on_sale)
                    <span class="text-charcoal-400 text-xl line-through">${{ number_format($item->price, 2) }}</span>
                    <span class="bg-red-100 text-red-700 text-sm font-bold px-3 py-1 rounded-full">Save {{ $item->discount_percentage }}%</span>
                    @endif
                </div>

                {{-- Description --}}
                @if($item->short_description)
                <p class="text-charcoal-600 dark:text-charcoal-300 text-lg leading-relaxed mb-4">{{ $item->short_description }}</p>
                @endif

                {{-- Dietary Info --}}
                <div class="flex flex-wrap gap-2 mb-6">
                    @if($item->is_vegetarian) <span class="flex items-center gap-1.5 bg-green-50 text-green-700 px-3 py-1.5 rounded-full text-sm font-medium">🥗 Vegetarian</span> @endif
                    @if($item->is_vegan)      <span class="flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-full text-sm font-medium">🌱 Vegan</span> @endif
                    @if($item->is_gluten_free)<span class="flex items-center gap-1.5 bg-yellow-50 text-yellow-700 px-3 py-1.5 rounded-full text-sm font-medium">🌾 Gluten-Free</span> @endif
                    @if($item->is_spicy)      <span class="flex items-center gap-1.5 bg-red-50 text-red-700 px-3 py-1.5 rounded-full text-sm font-medium">🌶️ Spicy</span> @endif
                    @if($item->preparation_time)<span class="flex items-center gap-1.5 bg-charcoal-50 dark:bg-charcoal-800 text-charcoal-600 dark:text-charcoal-300 px-3 py-1.5 rounded-full text-sm">⏱ {{ $item->preparation_time }}</span>@endif
                </div>

                {{-- Variants --}}
                @if($item->variants->count())
                <div class="mb-5">
                    <h3 class="font-semibold text-charcoal-900 dark:text-white mb-3">Size / Option</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($item->variants as $variant)
                        <label class="cursor-pointer">
                            <input type="radio" name="variant" value="{{ $variant->id }}" x-model="selectedVariant"
                                   class="sr-only" {{ $variant->is_default ? 'checked' : '' }}>
                            <div :class="selectedVariant == '{{ $variant->id }}' ? 'border-gold-500 bg-gold-50 text-gold-700' : 'border-charcoal-200 dark:border-charcoal-600 text-charcoal-700 dark:text-charcoal-200'"
                                 class="border-2 rounded-xl px-4 py-2.5 text-sm font-medium transition-all duration-200">
                                {{ $variant->name }} — <span class="font-bold">${{ number_format($variant->price, 2) }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Add-ons --}}
                @if($item->addons->count())
                <div class="mb-6">
                    <h3 class="font-semibold text-charcoal-900 dark:text-white mb-3">Add-ons</h3>
                    <div class="space-y-2">
                        @foreach($item->addons as $addon)
                        <label class="flex items-center justify-between p-3 border border-charcoal-200 dark:border-charcoal-700 rounded-xl cursor-pointer hover:border-gold-400 transition-colors group">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" :value="'{{ $addon->id }}'" x-model="selectedAddons"
                                       class="rounded text-gold-500 focus:ring-gold-400">
                                <span class="text-sm text-charcoal-700 dark:text-charcoal-200 group-hover:text-gold-600 transition-colors">{{ $addon->name }}</span>
                            </div>
                            <span class="text-sm font-semibold text-gold-600">+${{ number_format($addon->price, 2) }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Quantity + Add to Cart --}}
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 bg-charcoal-100 dark:bg-charcoal-800 rounded-full px-2 py-1">
                        <button @click="qty > 1 && qty--" class="w-9 h-9 rounded-full hover:bg-white dark:hover:bg-charcoal-700 flex items-center justify-center text-xl font-bold text-charcoal-700 dark:text-white transition-colors">−</button>
                        <span class="w-8 text-center font-semibold text-charcoal-900 dark:text-white" x-text="qty"></span>
                        <button @click="qty++" class="w-9 h-9 rounded-full hover:bg-white dark:hover:bg-charcoal-700 flex items-center justify-center text-xl font-bold text-charcoal-700 dark:text-white transition-colors">+</button>
                    </div>
                    <button @click="addToCart()" :disabled="adding"
                            class="flex-1 bg-gold-500 hover:bg-gold-600 disabled:opacity-70 text-white py-4 rounded-full font-semibold text-base shadow-gold hover:shadow-gold-lg transition-all duration-300 transform hover:-translate-y-0.5">
                        <span x-show="!adding">Add to Cart · <span x-text="'$'+totalPrice.toFixed(2)"></span></span>
                        <span x-show="adding" class="flex items-center justify-center gap-2">
                            <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            Adding…
                        </span>
                    </button>
                </div>

                {{-- Notes --}}
                <div class="mt-4">
                    <textarea x-model="notes" rows="2" placeholder="Special instructions or allergies? (optional)"
                              class="w-full border border-charcoal-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-800 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors resize-none placeholder-charcoal-400"></textarea>
                </div>
            </div>
        </div>

        {{-- Long Description --}}
        @if($item->description)
        <div class="mt-16 max-w-3xl">
            <h2 class="font-display text-3xl font-bold text-charcoal-900 dark:text-white mb-5">About This Dish</h2>
            <div class="prose prose-lg dark:prose-invert max-w-none text-charcoal-600 dark:text-charcoal-300">
                {!! $item->description !!}
            </div>
        </div>
        @endif

        {{-- Reviews --}}
        <div id="reviews" class="mt-16" x-data="reviewSystem()">

            {{-- Section Header --}}
            <div class="flex items-end justify-between mb-8">
                <h2 class="font-display text-3xl font-bold text-charcoal-900 dark:text-white">
                    Reviews <span class="text-charcoal-400 text-2xl">({{ $item->reviews_count }})</span>
                </h2>
                @auth
                    <button @click="openModal()" class="btn-gold text-sm">Write a Review</button>
                @else
                    <a href="{{ route('login') }}" class="btn-gold text-sm">Sign in to Review</a>
                @endauth
            </div>

            {{-- Flash messages --}}
            @if(session('review_success'))
            <div class="flex items-center gap-3 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-300 rounded-2xl px-5 py-4 mb-8">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <p class="text-sm font-medium">{{ session('review_success') }}</p>
            </div>
            @endif
            @if(session('review_error'))
            <div class="flex items-center gap-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-300 rounded-2xl px-5 py-4 mb-8">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-9v4a1 1 0 102 0V9a1 1 0 10-2 0zm0-4a1 1 0 112 0 1 1 0 01-2 0z" clip-rule="evenodd"/></svg>
                <p class="text-sm font-medium">{{ session('review_error') }}</p>
            </div>
            @endif

            {{-- Reviews Grid (A-Z by reviewer name) --}}
            @if($item->reviews->count())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                @foreach($item->reviews as $review)
                <div class="bg-cream-50 dark:bg-charcoal-800 rounded-2xl p-6">
                    <div class="flex items-start gap-3 mb-4">
                        <img src="{{ $review->user->avatar_url }}" class="w-10 h-10 rounded-full object-cover" alt="{{ $review->user->name }}">
                        <div>
                            <p class="font-semibold text-charcoal-900 dark:text-white text-sm">{{ $review->user->name }}</p>
                            <p class="text-charcoal-400 text-xs">{{ $review->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="ml-auto flex gap-0.5">
                            @for($i=1;$i<=5;$i++)
                            <svg class="w-4 h-4 {{ $i<=$review->rating?'text-gold-400':'text-charcoal-200 dark:text-charcoal-600' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                    </div>
                    @if($review->title)<p class="font-semibold text-charcoal-800 dark:text-white mb-2">{{ $review->title }}</p>@endif
                    <p class="text-charcoal-600 dark:text-charcoal-300 text-sm leading-relaxed">{{ $review->content }}</p>
                    @if($review->admin_reply)
                    <div class="mt-4 pt-4 border-t border-charcoal-200 dark:border-charcoal-700">
                        <p class="text-xs font-semibold text-gold-600 mb-1">Response from Restaurant:</p>
                        <p class="text-sm text-charcoal-600 dark:text-charcoal-300">{{ $review->admin_reply }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <p class="text-charcoal-500 mb-8">No reviews yet. Be the first!</p>
            @endif

            {{-- Write a Review Modal --}}
            @auth
            <div x-show="showModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">

                {{-- Backdrop --}}
                <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeModal()"></div>

                {{-- Modal Panel --}}
                <div class="relative bg-white dark:bg-charcoal-900 rounded-3xl shadow-2xl w-full max-w-lg mx-auto overflow-hidden"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95">

                    {{-- Modal Header --}}
                    <div class="flex items-center justify-between px-7 py-5 border-b border-charcoal-100 dark:border-charcoal-800">
                        <h3 class="font-display text-xl font-bold text-charcoal-900 dark:text-white">Write a Review</h3>
                        <button @click="closeModal()" class="w-8 h-8 rounded-full flex items-center justify-center text-charcoal-400 hover:text-charcoal-700 dark:hover:text-white hover:bg-charcoal-100 dark:hover:bg-charcoal-800 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Review Form --}}
                    <form method="POST" action="{{ route('menu.reviews.store', $item->slug) }}" class="px-7 py-6 space-y-6">
                        @csrf

                        {{-- Dish name reminder --}}
                        <p class="text-sm text-charcoal-500 dark:text-charcoal-400">Reviewing: <span class="font-semibold text-charcoal-800 dark:text-white">{{ $item->name }}</span></p>

                        {{-- Star Rating --}}
                        <div>
                            <label class="block text-sm font-semibold text-charcoal-700 dark:text-charcoal-200 mb-3">Your Rating <span class="text-red-500">*</span></label>
                            <div class="flex gap-1" x-data="starPicker()">
                                <input type="hidden" name="rating" :value="selected" x-ref="ratingInput">
                                @for($i = 1; $i <= 5; $i++)
                                <button type="button"
                                        @click="select({{ $i }})"
                                        @mouseenter="hover = {{ $i }}"
                                        @mouseleave="hover = 0"
                                        class="text-3xl transition-transform hover:scale-110 focus:outline-none"
                                        :class="(hover || selected) >= {{ $i }} ? 'text-gold-400' : 'text-charcoal-200 dark:text-charcoal-600'"
                                        aria-label="{{ $i }} star{{ $i > 1 ? 's' : '' }}">★</button>
                                @endfor
                                <span class="ml-2 text-sm text-charcoal-400 self-center" x-text="labels[hover || selected] || 'Select rating'"></span>
                            </div>
                            @error('rating')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Review Title --}}
                        <div>
                            <label for="review-title" class="block text-sm font-semibold text-charcoal-700 dark:text-charcoal-200 mb-2">Review Title <span class="text-charcoal-400 font-normal">(optional)</span></label>
                            <input type="text" id="review-title" name="title" maxlength="150"
                                   value="{{ old('title') }}"
                                   placeholder="Sum up your experience in a few words"
                                   class="w-full border border-charcoal-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-800 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors placeholder-charcoal-400">
                            @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Review Content --}}
                        <div>
                            <label for="review-content" class="block text-sm font-semibold text-charcoal-700 dark:text-charcoal-200 mb-2">Your Review <span class="text-red-500">*</span></label>
                            <textarea id="review-content" name="content" rows="4" minlength="10" maxlength="2000" required
                                      placeholder="Tell others about the taste, presentation, portion size, and overall experience…"
                                      class="w-full border border-charcoal-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-800 text-charcoal-900 dark:text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors resize-none placeholder-charcoal-400">{{ old('content') }}</textarea>
                            @error('content')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Submit --}}
                        <div class="flex gap-3 pt-1">
                            <button type="button" @click="closeModal()"
                                    class="flex-1 py-3 rounded-full border border-charcoal-200 dark:border-charcoal-700 text-charcoal-700 dark:text-charcoal-200 text-sm font-semibold hover:bg-charcoal-50 dark:hover:bg-charcoal-800 transition-colors">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="flex-1 py-3 rounded-full bg-gold-500 hover:bg-gold-600 text-white text-sm font-semibold shadow-gold hover:shadow-gold-lg transition-all duration-200 transform hover:-translate-y-0.5">
                                Submit Review
                            </button>
                        </div>

                        <p class="text-xs text-charcoal-400 text-center">Reviews are moderated and typically appear within 24 hours.</p>
                    </form>
                </div>
            </div>
            @endauth
        </div>

        {{-- Related Dishes --}}
        @if($related->count())
        <div class="mt-16">
            <h2 class="font-display text-3xl font-bold text-charcoal-900 dark:text-white mb-8">You May Also Like</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach($related as $dish)
                <a href="{{ route('menu.show', $dish->slug) }}" class="group block bg-white dark:bg-charcoal-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="aspect-[4/3] overflow-hidden">
                        <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy">
                    </div>
                    <div class="p-4">
                        <h4 class="font-semibold text-charcoal-900 dark:text-white text-sm group-hover:text-gold-600 transition-colors">{{ $dish->name }}</h4>
                        <p class="text-gold-600 font-bold mt-1">${{ number_format($dish->effective_price,2) }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function menuItemPage() {
    return {
        qty: 1,
        selectedVariant: '{{ $item->variants->where("is_default",true)->first()?->id ?? ($item->variants->first()?->id ?? '') }}',
        selectedAddons: [],
        notes: '',
        adding: false,
        basePrice: {{ $item->effective_price }},
        variantPrices: {
            @foreach($item->variants as $v)
            '{{ $v->id }}': {{ $v->price }},
            @endforeach
        },
        addonPrices: {
            @foreach($item->addons as $a)
            '{{ $a->id }}': {{ $a->price }},
            @endforeach
        },
        get totalPrice() {
            let price = this.selectedVariant && this.variantPrices[this.selectedVariant]
                ? this.variantPrices[this.selectedVariant]
                : this.basePrice;
            this.selectedAddons.forEach(id => { price += this.addonPrices[id] || 0; });
            return price * this.qty;
        },
        async addToCart() {
            this.adding = true;
            try {
                const r = await csrfFetch('/cart/add', {
                    method: 'POST',
                    body: JSON.stringify({
                        menu_item_id: {{ $item->id }},
                        quantity: this.qty,
                        variant_id: this.selectedVariant || null,
                        addons: this.selectedAddons,
                        notes: this.notes,
                    })
                });
                const d = await r.json();
                if (d.success) {
                    window.dispatchEvent(new CustomEvent('cart-updated'));
                    setTimeout(() => window.dispatchEvent(new CustomEvent('open-cart')), 300);
                }
            } finally { this.adding = false; }
        }
    };
}

function reviewSystem() {
    return {
        showModal: {{ $errors->has('rating') || $errors->has('content') || $errors->has('title') ? 'true' : 'false' }},
        openModal() {
            this.showModal = true;
            document.body.style.overflow = 'hidden';
        },
        closeModal() {
            this.showModal = false;
            document.body.style.overflow = '';
        }
    };
}

function starPicker() {
    return {
        selected: 0,
        hover: 0,
        labels: { 1: 'Poor', 2: 'Fair', 3: 'Good', 4: 'Very Good', 5: 'Excellent' },
        select(n) { this.selected = n; }
    };
}
</script>
@endpush
