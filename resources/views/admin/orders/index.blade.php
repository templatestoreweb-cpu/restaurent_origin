@extends('layouts.admin')
@section('title', 'Orders')

@section('content')
<div class="space-y-5">

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['label'=>"Today's Orders",   'value'=>$stats['total_orders'],  'color'=>'blue'],
            ['label'=>"Today's Revenue",  'value'=>'$'.number_format($stats['total_revenue'],2), 'color'=>'gold'],
            ['label'=>'Pending',          'value'=>$stats['pending_orders'], 'color'=>'yellow'],
            ['label'=>'Avg Order Value',  'value'=>'$'.number_format($stats['avg_order_value']??0,2), 'color'=>'green'],
        ] as $s)
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-2xl font-bold text-slate-800">{{ $s['value'] }}</p>
            <p class="text-slate-500 text-sm mt-1">{{ $s['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Order #, name or email…"
                   class="flex-1 min-w-48 form-input-admin">
            <select name="status" class="form-input-admin w-auto">
                <option value="">All Statuses</option>
                @foreach(['pending','confirmed','preparing','ready','out_for_delivery','delivered','cancelled','refunded'] as $s)
                <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
            <select name="type" class="form-input-admin w-auto">
                <option value="">All Types</option>
                @foreach(['delivery','pickup','dine_in'] as $t)
                <option value="{{ $t }}" {{ request('type')===$t?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$t)) }}</option>
                @endforeach
            </select>
            <select name="payment" class="form-input-admin w-auto">
                <option value="">All Payments</option>
                @foreach(['pending','paid','failed','refunded'] as $p)
                <option value="{{ $p }}" {{ request('payment')===$p?'selected':'' }}>{{ ucfirst($p) }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}" class="form-input-admin w-auto">
            <button type="submit" class="btn-primary">Filter</button>
            @if(request()->hasAny(['search','status','type','payment','date']))
            <a href="{{ route('admin.orders.index') }}" class="text-slate-500 hover:text-slate-700 text-sm font-medium">Clear</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th class="hidden md:table-cell">Type</th>
                        <th class="hidden lg:table-cell">Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th class="hidden md:table-cell">Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    @php
                        $sc=['pending'=>'yellow','confirmed'=>'blue','preparing'=>'orange','ready'=>'purple','out_for_delivery'=>'indigo','delivered'=>'green','cancelled'=>'red','refunded'=>'gray'];
                        $pc=['pending'=>'yellow','paid'=>'green','failed'=>'red','refunded'=>'gray'];
                    @endphp
                    <tr class="group hover:bg-slate-50/50 transition-colors">
                        <td class="font-mono font-medium text-slate-700">{{ $order->order_number }}</td>
                        <td>
                            <div>
                                <p class="font-medium text-slate-800">{{ $order->customer_name }}</p>
                                <p class="text-slate-400 text-xs">{{ $order->customer_email }}</p>
                            </div>
                        </td>
                        <td class="hidden md:table-cell capitalize">{{ str_replace('_',' ',$order->type) }}</td>
                        <td class="hidden lg:table-cell text-slate-500">{{ $order->items->count() }} items</td>
                        <td class="font-semibold text-slate-800">${{ number_format($order->total,2) }}</td>
                        <td>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $pc[$order->payment_status]??'gray' }}-100 text-{{ $pc[$order->payment_status]??'gray' }}-700 capitalize">
                                {{ $order->payment_status }}
                            </span>
                        </td>
                        <td>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $sc[$order->status]??'gray' }}-100 text-{{ $sc[$order->status]??'gray' }}-700 capitalize">
                                {{ str_replace('_',' ',$order->status) }}
                            </span>
                        </td>
                        <td class="hidden md:table-cell text-slate-500">{{ $order->created_at->format('M d, g:i A') }}</td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.orders.show',$order) }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-700 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.orders.destroy',$order) }}" onsubmit="return confirm('Delete this order?')">
                                    @csrf @method('DELETE')
                                    <button class="p-1.5 rounded-lg hover:bg-red-50 text-slate-400 hover:text-red-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-12 text-slate-400">No orders found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $orders->links() }}</div>
        @endif
    </div>
</div>
@endsection
