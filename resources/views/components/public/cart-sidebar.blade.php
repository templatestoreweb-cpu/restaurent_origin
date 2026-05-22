<div x-data="cartSidebar()"
     x-on:open-cart.window="open = true"
     class="relative z-50">

    {{-- Backdrop --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-end="opacity-0"
         @click="open = false"
         class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>

    {{-- Sidebar Panel --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-x-full"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-x-0"
         x-transition:leave-end="opacity-0 translate-x-full"
         class="fixed top-0 right-0 h-full w-full max-w-md bg-white dark:bg-charcoal-900 shadow-2xl flex flex-col">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-5 border-b border-charcoal-100 dark:border-charcoal-800">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <h2 class="font-display text-xl font-semibold text-charcoal-900 dark:text-white">Your Cart</h2>
                <span class="bg-gold-100 dark:bg-gold-900/30 text-gold-700 dark:text-gold-300 text-xs font-bold px-2 py-0.5 rounded-full" x-text="itemCount"></span>
            </div>
            <button @click="open = false" class="p-2 rounded-xl hover:bg-charcoal-100 dark:hover:bg-charcoal-800 text-charcoal-500 dark:text-charcoal-400 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Cart Items --}}
        <div class="flex-1 overflow-y-auto px-6 py-4" x-show="items.length > 0">
            <template x-for="item in items" :key="item.cart_key">
                <div class="flex gap-4 py-4 border-b border-charcoal-100 dark:border-charcoal-800 last:border-0">
                    <img :src="item.image" :alt="item.name" class="w-16 h-16 rounded-xl object-cover flex-shrink-0 bg-charcoal-100">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-charcoal-900 dark:text-white truncate" x-text="item.name"></h4>
                        <p x-show="item.variant_name" class="text-xs text-charcoal-400 mt-0.5" x-text="item.variant_name"></p>
                        <p x-show="item.addons && item.addons.length" class="text-xs text-charcoal-400 mt-0.5">
                            + <span x-text="item.addons.map(a => a.name).join(', ')"></span>
                        </p>
                        <div class="flex items-center justify-between mt-2">
                            <div class="flex items-center gap-2 bg-charcoal-50 dark:bg-charcoal-800 rounded-lg">
                                <button @click="updateQty(item.cart_key, item.quantity - 1)"
                                        class="w-7 h-7 flex items-center justify-center text-charcoal-500 hover:text-gold-600 transition-colors font-bold">−</button>
                                <span class="text-sm font-semibold text-charcoal-900 dark:text-white w-5 text-center" x-text="item.quantity"></span>
                                <button @click="updateQty(item.cart_key, item.quantity + 1)"
                                        class="w-7 h-7 flex items-center justify-center text-charcoal-500 hover:text-gold-600 transition-colors font-bold">+</button>
                            </div>
                            <span class="text-sm font-bold text-gold-600" x-text="'$' + (item.price * item.quantity).toFixed(2)"></span>
                        </div>
                    </div>
                    <button @click="removeItem(item.cart_key)" class="p-1 text-charcoal-300 hover:text-red-500 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </template>
        </div>

        {{-- Empty State --}}
        <div x-show="items.length === 0" class="flex-1 flex flex-col items-center justify-center px-6 text-center">
            <div class="w-20 h-20 bg-charcoal-100 dark:bg-charcoal-800 rounded-full flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-charcoal-300 dark:text-charcoal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <h3 class="font-display text-lg font-semibold text-charcoal-900 dark:text-white mb-2">Your cart is empty</h3>
            <p class="text-charcoal-400 text-sm mb-6">Add some delicious dishes to get started</p>
            <button @click="open = false; window.location.href='/menu'"
                    class="bg-gold-500 hover:bg-gold-600 text-white px-6 py-2.5 rounded-full text-sm font-semibold transition-colors">
                Browse Menu
            </button>
        </div>

        {{-- Coupon + Totals + Checkout --}}
        <div x-show="items.length > 0" class="border-t border-charcoal-100 dark:border-charcoal-800 px-6 py-5 space-y-4">
            {{-- Coupon --}}
            <div x-data="{ couponInput: '', couponMsg: '', couponSuccess: false }" class="flex gap-2">
                <input x-model="couponInput" type="text" placeholder="Promo code"
                       class="flex-1 text-sm border border-charcoal-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-800 text-charcoal-900 dark:text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gold-400 transition-colors">
                <button @click="applyCoupon(couponInput, (msg, ok) => { couponMsg = msg; couponSuccess = ok; })"
                        class="bg-charcoal-900 dark:bg-gold-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gold-500 dark:hover:bg-gold-600 transition-colors">Apply</button>
            </div>
            <p x-show="couponMsg" :class="couponSuccess ? 'text-green-600' : 'text-red-500'" class="text-xs" x-text="couponMsg"></p>

            {{-- Totals --}}
            <div class="space-y-2 text-sm">
                <div class="flex justify-between text-charcoal-600 dark:text-charcoal-400">
                    <span>Subtotal</span>
                    <span x-text="'$' + subtotal.toFixed(2)"></span>
                </div>
                <div class="flex justify-between text-charcoal-600 dark:text-charcoal-400">
                    <span>Tax</span>
                    <span x-text="'$' + tax.toFixed(2)"></span>
                </div>
                <div class="flex justify-between text-charcoal-600 dark:text-charcoal-400">
                    <span>Delivery</span>
                    <span x-text="deliveryFee > 0 ? '$' + deliveryFee.toFixed(2) : 'Free'"></span>
                </div>
                <div x-show="discount > 0" class="flex justify-between text-green-600">
                    <span>Discount</span>
                    <span x-text="'-$' + discount.toFixed(2)"></span>
                </div>
                <div class="flex justify-between font-bold text-base text-charcoal-900 dark:text-white pt-2 border-t border-charcoal-100 dark:border-charcoal-800">
                    <span>Total</span>
                    <span class="text-gold-600" x-text="'$' + total.toFixed(2)"></span>
                </div>
            </div>

            {{-- Checkout --}}
            <a href="/cart" class="block w-full bg-gold-500 hover:bg-gold-600 text-white text-center py-3.5 rounded-xl font-semibold transition-all duration-300 shadow-gold hover:shadow-gold-lg transform hover:-translate-y-0.5">
                Proceed to Checkout →
            </a>
            <button @click="open = false" class="block w-full text-center text-sm text-charcoal-500 hover:text-gold-600 transition-colors py-1">
                Continue Shopping
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function cartSidebar() {
    return {
        open: false,
        items: [],
        subtotal: 0, tax: 0, deliveryFee: 0, discount: 0, total: 0,
        itemCount: 0,
        init() {
            this.loadCart();
            window.addEventListener('cart-updated', () => this.loadCart());
        },
        async loadCart() {
            try {
                const r = await fetch('/cart/data');
                const d = await r.json();
                this.itemCount = d.item_count;
                this.items = d.cart || [];
                this.subtotal    = d.subtotal    || 0;
                this.tax         = d.tax         || 0;
                this.deliveryFee = d.delivery_fee || 0;
                this.discount    = d.discount    || 0;
                this.total       = d.total       || 0;
            } catch(e) {}
        },
        async refreshTotals() {
            await this.loadCart();
        },
        async updateQty(cartKey, qty) {
            const r = await fetch('/cart/update', {
                method: 'PATCH',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: JSON.stringify({cart_key: cartKey, quantity: qty})
            });
            const d = await r.json();
            if (d.success) {
                this.itemCount = d.cart_count;
                const item = this.items.find(i => i.cart_key === cartKey);
                if (item) {
                    if (qty <= 0) this.items = this.items.filter(i => i.cart_key !== cartKey);
                    else item.quantity = qty;
                }
                this.recalc(d.totals);
                window.dispatchEvent(new CustomEvent('cart-updated'));
            }
        },
        async removeItem(cartKey) {
            const r = await fetch('/cart/remove', {
                method: 'DELETE',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: JSON.stringify({cart_key: cartKey})
            });
            const d = await r.json();
            if (d.success) {
                this.items = this.items.filter(i => i.cart_key !== cartKey);
                this.itemCount = d.cart_count;
                this.recalc(d.totals);
                window.dispatchEvent(new CustomEvent('cart-updated'));
            }
        },
        async applyCoupon(code, cb) {
            const r = await fetch('/cart/coupon', {
                method: 'POST',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: JSON.stringify({code})
            });
            const d = await r.json();
            if (d.success) { this.recalc(d.totals); cb(d.message, true); }
            else cb(d.message, false);
        },
        recalc(totals) {
            if (!totals) return;
            this.subtotal = totals.subtotal || 0;
            this.tax = totals.tax || 0;
            this.deliveryFee = totals.delivery_fee || 0;
            this.discount = totals.discount || 0;
            this.total = totals.total || 0;
            if (totals.cart) this.items = Object.values(totals.cart);
        }
    };
}
</script>
@endpush
