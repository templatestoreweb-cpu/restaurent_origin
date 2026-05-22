@extends('layouts.public')

@section('content')
<section class="min-h-screen bg-charcoal-50 dark:bg-charcoal-900 py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-8">
            <h1 class="font-display text-3xl font-bold text-charcoal-900 dark:text-white">Your Order</h1>
        </div>

        <div id="cart-app" x-data="cartApp()" x-init="init()">

            {{-- Loading --}}
            <div x-show="loading" class="text-center py-16">
                <svg class="w-8 h-8 mx-auto animate-spin text-gold-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            </div>

            {{-- Empty Cart --}}
            <div x-show="!loading && items.length === 0" class="text-center py-20">
                <svg class="w-16 h-16 mx-auto mb-4 text-charcoal-300 dark:text-charcoal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <h2 class="font-display text-2xl font-bold text-charcoal-900 dark:text-white mb-3">Your cart is empty</h2>
                <p class="text-charcoal-500 dark:text-charcoal-400 mb-6">Add some delicious items from our menu.</p>
                <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-charcoal-950 font-semibold px-6 py-3 rounded-xl transition-colors">
                    Browse Menu
                </a>
            </div>

            {{-- Cart with items --}}
            <div x-show="!loading && items.length > 0" class="grid lg:grid-cols-3 gap-8">

                {{-- Items list --}}
                <div class="lg:col-span-2 space-y-4">
                    <template x-for="item in items" :key="item.cart_key">
                        <div class="bg-white dark:bg-charcoal-800 rounded-2xl border border-charcoal-100 dark:border-charcoal-700 p-5 flex gap-4">
                            <img :src="item.image" :alt="item.name" class="w-20 h-20 rounded-xl object-cover flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <h3 class="font-semibold text-charcoal-900 dark:text-white" x-text="item.name"></h3>
                                        <p class="text-charcoal-500 dark:text-charcoal-400 text-sm mt-0.5" x-show="item.variant_name" x-text="item.variant_name"></p>
                                    </div>
                                    <p class="font-bold text-charcoal-900 dark:text-white text-lg" x-text="'$' + (item.price * item.quantity).toFixed(2)"></p>
                                </div>
                                <div class="flex items-center justify-between mt-3">
                                    <div class="flex items-center gap-2">
                                        <button @click="updateQuantity(item.cart_key, item.quantity - 1)"
                                                class="w-8 h-8 rounded-lg bg-charcoal-100 dark:bg-charcoal-700 hover:bg-charcoal-200 dark:hover:bg-charcoal-600 flex items-center justify-center font-bold text-charcoal-600 dark:text-charcoal-300 transition-colors">−</button>
                                        <span class="w-8 text-center font-semibold text-charcoal-900 dark:text-white" x-text="item.quantity"></span>
                                        <button @click="updateQuantity(item.cart_key, item.quantity + 1)"
                                                class="w-8 h-8 rounded-lg bg-charcoal-100 dark:bg-charcoal-700 hover:bg-charcoal-200 dark:hover:bg-charcoal-600 flex items-center justify-center font-bold text-charcoal-600 dark:text-charcoal-300 transition-colors">+</button>
                                    </div>
                                    <button @click="removeItem(item.cart_key)" class="text-charcoal-400 hover:text-red-500 transition-colors text-sm">Remove</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Summary --}}
                <div class="space-y-4">
                    <div class="bg-white dark:bg-charcoal-800 rounded-2xl border border-charcoal-100 dark:border-charcoal-700 p-6 space-y-4">
                        <h2 class="font-display text-lg font-bold text-charcoal-900 dark:text-white">Order Summary</h2>

                        {{-- Coupon --}}
                        <div x-show="!totals.coupon_code">
                            <form @submit.prevent="applyCoupon()" class="flex gap-2">
                                <input type="text" x-model="couponCode" placeholder="Coupon code"
                                       class="flex-1 border border-charcoal-200 dark:border-charcoal-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-charcoal-700 text-charcoal-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-gold-400">
                                <button type="submit" class="bg-charcoal-900 dark:bg-charcoal-100 text-white dark:text-charcoal-900 font-semibold px-3 py-2 rounded-lg text-sm hover:opacity-80 transition-opacity">Apply</button>
                            </form>
                            <p x-show="couponError" x-text="couponError" class="text-red-500 text-xs mt-1"></p>
                        </div>
                        <div x-show="totals.coupon_code" class="flex items-center justify-between bg-green-50 dark:bg-green-900/20 rounded-lg px-3 py-2">
                            <span class="text-green-700 dark:text-green-400 text-sm font-medium" x-text="'Code: ' + totals.coupon_code"></span>
                            <button @click="removeCoupon()" class="text-green-600 hover:text-red-500 text-xs">Remove</button>
                        </div>

                        {{-- Totals --}}
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between text-charcoal-600 dark:text-charcoal-300">
                                <span>Subtotal</span>
                                <span x-text="'$' + (totals.subtotal ?? 0).toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between text-charcoal-600 dark:text-charcoal-300" x-show="totals.discount > 0">
                                <span>Discount</span>
                                <span class="text-green-600" x-text="'−$' + (totals.discount ?? 0).toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between text-charcoal-600 dark:text-charcoal-300">
                                <span>Tax</span>
                                <span x-text="'$' + (totals.tax ?? 0).toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between font-bold text-charcoal-900 dark:text-white text-lg pt-2 border-t border-charcoal-100 dark:border-charcoal-700">
                                <span>Total</span>
                                <span x-text="'$' + (totals.total ?? 0).toFixed(2)"></span>
                            </div>
                        </div>

                        <a href="{{ route('menu.index') }}"
                           class="w-full flex items-center justify-center gap-2 bg-gold-500 hover:bg-gold-600 text-charcoal-950 font-bold px-6 py-3.5 rounded-xl transition-colors">
                            Proceed to Checkout
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="{{ route('menu.index') }}" class="block text-center text-charcoal-500 hover:text-charcoal-700 text-sm transition-colors">
                            ← Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function cartApp() {
    return {
        loading: true,
        items: [],
        totals: {},
        couponCode: '',
        couponError: '',

        async init() {
            await this.fetchCart();
            this.loading = false;
        },

        async fetchCart() {
            try {
                const res = await fetch('/cart/data');
                const data = await res.json();
                this.items = data.cart ?? [];
                this.totals = {
                    subtotal:    data.subtotal,
                    tax:         data.tax,
                    delivery_fee: data.delivery_fee,
                    discount:    data.discount,
                    total:       data.total,
                };
            } catch(e) {
                console.error(e);
            }
            this.loading = false;
        },

        async updateQuantity(cartKey, qty) {
            if (qty < 1) { return this.removeItem(cartKey); }
            const res = await fetch('/cart/update', {
                method: 'PATCH',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
                body: JSON.stringify({cart_key: cartKey, quantity: qty})
            });
            const data = await res.json();
            if (data.success) {
                this.totals = data.totals;
                this.items = Object.values(data.totals.cart ?? {});
                window.dispatchEvent(new CustomEvent('cart-updated'));
            }
        },

        async removeItem(cartKey) {
            const res = await fetch('/cart/remove', {
                method: 'DELETE',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
                body: JSON.stringify({cart_key: cartKey})
            });
            const data = await res.json();
            if (data.success) {
                this.totals = data.totals;
                this.items = Object.values(data.totals.cart ?? {});
                window.dispatchEvent(new CustomEvent('cart-updated'));
            }
        },

        async applyCoupon() {
            this.couponError = '';
            const res = await fetch('/cart/coupon', {
                method: 'POST',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
                body: JSON.stringify({code: this.couponCode})
            });
            const data = await res.json();
            if (data.success) { this.totals = data.totals; this.couponCode = ''; }
            else { this.couponError = data.message ?? 'Invalid coupon code.'; }
        },

        async removeCoupon() {
            await this.applyCoupon();
        }
    }
}
</script>
@endpush
@endsection
