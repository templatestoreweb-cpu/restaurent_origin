@extends('layouts.admin')
@section('title', 'Coupon Details')
@section('content')
<div class="max-w-2xl space-y-5">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.coupons.index') }}" class="text-slate-500 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-slate-800">Coupon: <span class="font-mono text-gold-600">{{ $coupon->code }}</span></h1>
        </div>
        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn-primary">Edit</a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-slate-400">Type:</span> <span class="font-medium text-slate-700 capitalize">{{ $coupon->type }}</span></div>
            <div><span class="text-slate-400">Value:</span> <span class="font-medium text-slate-700">{{ $coupon->type === 'percentage' ? $coupon->value.'%' : '$'.number_format($coupon->value,2) }}</span></div>
            <div><span class="text-slate-400">Min Order:</span> <span class="font-medium text-slate-700">{{ $coupon->minimum_order ? '$'.number_format($coupon->minimum_order,2) : 'None' }}</span></div>
            <div><span class="text-slate-400">Max Discount:</span> <span class="font-medium text-slate-700">{{ $coupon->maximum_discount ? '$'.number_format($coupon->maximum_discount,2) : 'None' }}</span></div>
            <div><span class="text-slate-400">Usage:</span> <span class="font-medium text-slate-700">{{ $coupon->usage_count }}{{ $coupon->usage_limit ? ' / '.$coupon->usage_limit : ' (unlimited)' }}</span></div>
            <div><span class="text-slate-400">Status:</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $coupon->is_valid ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                    {{ $coupon->is_valid ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <div><span class="text-slate-400">Starts:</span> <span class="font-medium text-slate-700">{{ $coupon->starts_at?->format('M j, Y') ?? '—' }}</span></div>
            <div><span class="text-slate-400">Expires:</span> <span class="font-medium text-slate-700">{{ $coupon->expires_at?->format('M j, Y') ?? 'Never' }}</span></div>
        </div>
        @if($coupon->description)
        <div class="pt-4 border-t border-slate-100">
            <p class="text-slate-600 text-sm">{{ $coupon->description }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
