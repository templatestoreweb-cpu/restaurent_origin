@extends('layouts.admin')
@section('title', 'Edit Coupon')
@section('content')
<div class="max-w-2xl space-y-5">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.coupons.index') }}" class="text-slate-500 hover:text-slate-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Edit: <span class="font-mono">{{ $coupon->code }}</span></h1>
    </div>

    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" class="space-y-5">
        @csrf @method('PUT')
        <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-5">

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $coupon->code) }}" required
                           class="form-input-admin w-full font-mono uppercase">
                    @error('code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $coupon->name) }}" required
                           class="form-input-admin w-full">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Type <span class="text-red-500">*</span></label>
                    <select name="type" required class="form-input-admin w-full">
                        <option value="percentage"    {{ old('type', $coupon->type) === 'percentage'    ? 'selected' : '' }}>Percentage (%)</option>
                        <option value="fixed"         {{ old('type', $coupon->type) === 'fixed'         ? 'selected' : '' }}>Fixed Amount ($)</option>
                        <option value="free_delivery" {{ old('type', $coupon->type) === 'free_delivery' ? 'selected' : '' }}>Free Delivery</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Value <span class="text-red-500">*</span></label>
                    <input type="number" name="value" value="{{ old('value', $coupon->value) }}" required
                           min="0" step="0.01" class="form-input-admin w-full">
                    @error('value')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Minimum Order ($)</label>
                    <input type="number" name="minimum_order" value="{{ old('minimum_order', $coupon->minimum_order) }}"
                           min="0" step="0.01" class="form-input-admin w-full">
                    <p class="text-xs text-slate-400 mt-1">Set to 0 for no minimum.</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Max Discount ($)</label>
                    <input type="number" name="maximum_discount" value="{{ old('maximum_discount', $coupon->maximum_discount) }}"
                           min="0" step="0.01" class="form-input-admin w-full">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Usage Limit</label>
                <input type="number" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}"
                       min="1" class="form-input-admin w-full">
                <p class="text-xs text-slate-400 mt-1">Used {{ $coupon->usage_count }} time(s) so far.</p>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Starts At</label>
                    <input type="date" name="starts_at" value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d')) }}"
                           class="form-input-admin w-full">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Expires At</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}"
                           class="form-input-admin w-full">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Description</label>
                <textarea name="description" rows="2" class="form-input-admin w-full">{{ old('description', $coupon->description) }}</textarea>
            </div>

            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                <span class="text-sm font-medium text-slate-700">Active</span>
            </label>

        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Save Changes</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
