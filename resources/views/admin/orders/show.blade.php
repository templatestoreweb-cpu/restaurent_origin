@extends('layouts.admin')
@section('title', 'Order #'.$order->order_number)

@section('content')
<div class="max-w-5xl space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Orders
        </a>
        <div class="flex gap-2">
            @php $colors=['pending'=>'yellow','confirmed'=>'blue','preparing'=>'orange','ready'=>'purple','out_for_delivery'=>'indigo','delivered'=>'green','cancelled'=>'red','refunded'=>'gray']; $c=$colors[$order->status]??'gray'; @endphp
            <span class="px-3 py-1.5 rounded-full text-sm font-semibold bg-{{ $c }}-100 text-{{ $c }}-700 capitalize">{{ str_replace('_',' ',$order->status) }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Items + Timeline --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Order Items --}}
            <div class="admin-card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h2 class="font-semibold text-slate-800">Order Items</h2>
                </div>
                <div class="divide-y divide-slate-50">
                    @foreach($order->items as $item)
                    <div class="flex items-start gap-4 px-6 py-4">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden flex-shrink-0">
                            <img src="{{ $item->menuItem->image_url }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-slate-800">{{ $item->name }}</p>
                            @if($item->variant_name)<p class="text-xs text-slate-500 mt-0.5">Variant: {{ $item->variant_name }}</p>@endif
                            @if($item->selected_addons)
                            <p class="text-xs text-slate-500 mt-0.5">Add-ons: {{ collect($item->selected_addons)->pluck('name')->join(', ') }}</p>
                            @endif
                            @if($item->special_instructions)<p class="text-xs text-amber-600 mt-0.5">Note: {{ $item->special_instructions }}</p>@endif
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-sm text-slate-500">× {{ $item->quantity }}</p>
                            <p class="font-semibold text-slate-800">${{ number_format($item->total_price, 2) }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 space-y-2">
                    <div class="flex justify-between text-sm text-slate-600"><span>Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                    <div class="flex justify-between text-sm text-slate-600"><span>Tax</span><span>${{ number_format($order->tax_amount, 2) }}</span></div>
                    @if($order->delivery_fee > 0)<div class="flex justify-between text-sm text-slate-600"><span>Delivery Fee</span><span>${{ number_format($order->delivery_fee, 2) }}</span></div>@endif
                    @if($order->discount_amount > 0)<div class="flex justify-between text-sm text-green-600"><span>Discount</span><span>-${{ number_format($order->discount_amount, 2) }}</span></div>@endif
                    @if($order->tip_amount > 0)<div class="flex justify-between text-sm text-slate-600"><span>Tip</span><span>${{ number_format($order->tip_amount, 2) }}</span></div>@endif
                    <div class="flex justify-between font-bold text-slate-900 text-base pt-2 border-t border-slate-200"><span>Total</span><span>${{ number_format($order->total, 2) }}</span></div>
                </div>
            </div>

            {{-- Status Update --}}
            @if(!in_array($order->status, ['delivered','cancelled','refunded']))
            <div class="admin-card p-6">
                <h2 class="font-semibold text-slate-800 mb-4">Update Status</h2>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex flex-wrap gap-2">
                    @csrf @method('PATCH')
                    @php
                    $next = ['pending'=>'confirmed','confirmed'=>'preparing','preparing'=>'ready','ready'=>'out_for_delivery','out_for_delivery'=>'delivered'];
                    $statuses = ['confirmed','preparing','ready','out_for_delivery','delivered','cancelled'];
                    @endphp
                    @foreach($statuses as $status)
                    <button type="submit" name="status" value="{{ $status }}"
                            class="px-4 py-2 rounded-xl text-sm font-medium transition-colors border {{ $order->status === $status ? 'bg-gold-500 text-white border-gold-500' : 'border-slate-200 text-slate-600 hover:border-gold-400 hover:text-gold-600' }}">
                        {{ ucfirst(str_replace('_',' ',$status)) }}
                    </button>
                    @endforeach
                </form>
                @if($order->admin_notes)
                <div class="mt-4 p-3 bg-amber-50 border border-amber-100 rounded-xl text-sm text-amber-800">
                    <span class="font-semibold">Admin note:</span> {{ $order->admin_notes }}
                </div>
                @endif
            </div>
            @endif
        </div>

        {{-- Right: Customer + Payment --}}
        <div class="space-y-5">
            {{-- Customer --}}
            <div class="admin-card p-6">
                <h2 class="font-semibold text-slate-800 mb-4">Customer</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 rounded-full bg-gold-100 flex items-center justify-center text-gold-700 font-bold">{{ strtoupper(substr($order->customer_name,0,1)) }}</div>
                        <div><p class="font-medium text-slate-800">{{ $order->customer_name }}</p><p class="text-slate-500 text-xs">{{ $order->customer_email }}</p></div>
                    </div>
                    @if($order->customer_phone)<p class="text-slate-600">📞 {{ $order->customer_phone }}</p>@endif
                    @if($order->user)<a href="{{ route('admin.customers.show', $order->user) }}" class="text-gold-600 hover:underline text-xs">View customer profile →</a>@endif
                </div>
            </div>

            {{-- Order Info --}}
            <div class="admin-card p-6">
                <h2 class="font-semibold text-slate-800 mb-4">Order Details</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Order #</span><span class="font-mono text-slate-800 font-medium">{{ $order->order_number }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Type</span><span class="capitalize text-slate-700">{{ str_replace('_',' ',$order->type) }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Placed</span><span class="text-slate-700">{{ $order->created_at->format('M d, Y g:i A') }}</span></div>
                    @if($order->scheduled_for)<div class="flex justify-between"><span class="text-slate-500">Scheduled</span><span class="text-slate-700">{{ $order->scheduled_for->format('M d, g:i A') }}</span></div>@endif
                    @if($order->branch)<div class="flex justify-between"><span class="text-slate-500">Branch</span><span class="text-slate-700">{{ $order->branch->name }}</span></div>@endif
                    @if($order->type === 'delivery' && $order->delivery_address)
                    <div class="pt-2 border-t border-slate-100">
                        <p class="text-slate-500 mb-1">Delivery Address</p>
                        <p class="text-slate-700">{{ $order->delivery_address }}, {{ $order->delivery_city }}, {{ $order->delivery_state }} {{ $order->delivery_zip }}</p>
                        @if($order->delivery_instructions)<p class="text-amber-600 text-xs mt-1">Note: {{ $order->delivery_instructions }}</p>@endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- Payment --}}
            <div class="admin-card p-6">
                <h2 class="font-semibold text-slate-800 mb-4">Payment</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Method</span>
                        <span class="capitalize text-slate-700">{{ str_replace('_',' ',$order->payment_method) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Status</span>
                        @php $pc = ['pending'=>'yellow','paid'=>'green','failed'=>'red','refunded'=>'gray'][$order->payment_status]??'gray'; @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $pc }}-100 text-{{ $pc }}-700 capitalize">{{ $order->payment_status }}</span>
                    </div>
                    @if($order->stripe_payment_intent_id)
                    <div class="pt-2 border-t border-slate-100">
                        <p class="text-slate-500 mb-1 text-xs">Stripe Payment Intent</p>
                        <p class="font-mono text-xs text-slate-600 break-all">{{ $order->stripe_payment_intent_id }}</p>
                    </div>
                    @endif
                    @if($order->coupon)
                    <div class="pt-2 border-t border-slate-100 flex justify-between items-center">
                        <span class="text-slate-500">Coupon Used</span>
                        <span class="font-mono text-green-600 font-semibold">{{ $order->coupon->code }}</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Special Instructions --}}
            @if($order->special_instructions)
            <div class="admin-card p-6">
                <h2 class="font-semibold text-slate-800 mb-2">Special Instructions</h2>
                <p class="text-sm text-amber-700 bg-amber-50 rounded-xl p-3">{{ $order->special_instructions }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
