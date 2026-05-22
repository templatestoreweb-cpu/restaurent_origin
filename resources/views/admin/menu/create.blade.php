@extends('layouts.admin')
@section('title', isset($menuItem) ? 'Edit: '.$menuItem->name : 'Add Menu Item')

@section('content')
<div class="max-w-4xl">
    <div class="mb-5">
        <a href="{{ route('admin.menu.index') }}" class="text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Menu
        </a>
    </div>

    <form method="POST"
          action="{{ isset($menuItem) ? route('admin.menu.update', $menuItem) : route('admin.menu.store') }}"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @if(isset($menuItem)) @method('PUT') @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Main Fields --}}
            <div class="lg:col-span-2 space-y-5">
                <div class="admin-card p-6 space-y-5">
                    <h2 class="font-semibold text-slate-800">Basic Information</h2>

                    <div>
                        <label class="form-label-admin">Name *</label>
                        <input type="text" name="name" required value="{{ old('name', $menuItem->name ?? '') }}"
                               class="form-input-admin" placeholder="e.g. Seared Scallops">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label-admin">Category *</label>
                        <select name="category_id" required class="form-input-admin">
                            <option value="">Select category</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $menuItem->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label-admin">Short Description</label>
                        <input type="text" name="short_description" maxlength="300"
                               value="{{ old('short_description', $menuItem->short_description ?? '') }}"
                               class="form-input-admin" placeholder="One-line description for menu cards">
                    </div>

                    <div>
                        <label class="form-label-admin">Full Description</label>
                        <textarea name="description" rows="5" class="form-input-admin resize-none"
                                  placeholder="Detailed description including ingredients and preparation method...">{{ old('description', $menuItem->description ?? '') }}</textarea>
                    </div>
                </div>

                {{-- Pricing --}}
                <div class="admin-card p-6 space-y-5">
                    <h2 class="font-semibold text-slate-800">Pricing</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label-admin">Regular Price *</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-medium">$</span>
                                <input type="number" name="price" step="0.01" min="0" required
                                       value="{{ old('price', $menuItem->price ?? '') }}"
                                       class="form-input-admin pl-7" placeholder="0.00">
                            </div>
                            @error('price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label-admin">Sale Price <span class="text-slate-400">(optional)</span></label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-medium">$</span>
                                <input type="number" name="sale_price" step="0.01" min="0"
                                       value="{{ old('sale_price', $menuItem->sale_price ?? '') }}"
                                       class="form-input-admin pl-7" placeholder="0.00">
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label-admin">Preparation Time</label>
                            <input type="text" name="preparation_time"
                                   value="{{ old('preparation_time', $menuItem->preparation_time ?? '') }}"
                                   class="form-input-admin" placeholder="e.g. 20-25 min">
                        </div>
                        <div>
                            <label class="form-label-admin">Serving Size</label>
                            <input type="text" name="serving_size"
                                   value="{{ old('serving_size', $menuItem->serving_size ?? '') }}"
                                   class="form-input-admin" placeholder="e.g. Serves 1-2">
                        </div>
                    </div>
                    <div>
                        <label class="form-label-admin">Availability</label>
                        <select name="availability" class="form-input-admin">
                            @foreach(['all_day'=>'All Day','breakfast'=>'Breakfast Only','lunch'=>'Lunch Only','dinner'=>'Dinner Only','brunch'=>'Brunch Only'] as $val=>$label)
                            <option value="{{ $val }}" {{ old('availability', $menuItem->availability ?? 'all_day') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Dietary Flags --}}
                <div class="admin-card p-6">
                    <h2 class="font-semibold text-slate-800 mb-4">Dietary & Labels</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach([
                            ['name'=>'is_featured',   'label'=>'Featured',    'icon'=>'⭐'],
                            ['name'=>'is_available',  'label'=>'Available',   'icon'=>'✅'],
                            ['name'=>'is_vegetarian', 'label'=>'Vegetarian',  'icon'=>'🥗'],
                            ['name'=>'is_vegan',      'label'=>'Vegan',       'icon'=>'🌱'],
                            ['name'=>'is_gluten_free','label'=>'Gluten Free', 'icon'=>'🌾'],
                            ['name'=>'is_spicy',      'label'=>'Spicy',       'icon'=>'🌶️'],
                            ['name'=>'is_new',        'label'=>'New Item',    'icon'=>'🆕'],
                            ['name'=>'is_popular',    'label'=>'Popular',     'icon'=>'🔥'],
                        ] as $flag)
                        <label class="flex items-center gap-2 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors">
                            <input type="checkbox" name="{{ $flag['name'] }}" value="1"
                                   class="rounded text-gold-500 focus:ring-gold-400"
                                   {{ old($flag['name'], $menuItem->{$flag['name']} ?? false) ? 'checked' : '' }}>
                            <span class="text-sm font-medium text-slate-700">{{ $flag['icon'] }} {{ $flag['label'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- SEO --}}
                <div class="admin-card p-6 space-y-4">
                    <h2 class="font-semibold text-slate-800">SEO Meta <span class="text-slate-400 font-normal text-sm">(optional)</span></h2>
                    <div>
                        <label class="form-label-admin">Meta Title</label>
                        <input type="text" name="seo_meta[title]"
                               value="{{ old('seo_meta.title', ($menuItem->seo_meta['title'] ?? '')) }}"
                               class="form-input-admin" placeholder="Leave blank to use item name">
                    </div>
                    <div>
                        <label class="form-label-admin">Meta Description</label>
                        <textarea name="seo_meta[description]" rows="2" class="form-input-admin resize-none"
                                  placeholder="Leave blank to use short description">{{ old('seo_meta.description', ($menuItem->seo_meta['description'] ?? '')) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-5">
                {{-- Image Upload --}}
                <div class="admin-card p-6">
                    <h2 class="font-semibold text-slate-800 mb-4">Featured Image</h2>
                    <div class="space-y-3">
                        @if(isset($menuItem) && $menuItem->image)
                        <div class="relative">
                            <img id="image-preview" src="{{ $menuItem->image_url }}" alt="{{ $menuItem->name }}"
                                 class="w-full aspect-video object-cover rounded-xl">
                        </div>
                        @else
                        <img id="image-preview" src="" alt="" class="w-full aspect-video object-cover rounded-xl hidden">
                        @endif
                        <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-slate-200 hover:border-gold-400 rounded-xl cursor-pointer bg-slate-50 hover:bg-gold-50 transition-colors">
                            <svg class="w-6 h-6 text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-xs text-slate-500">Click to upload image</span>
                            <input type="file" name="image" accept="image/*" class="hidden"
                                   onchange="previewImage(this, 'image-preview')">
                        </label>
                        <p class="text-xs text-slate-400">Max 5MB · JPG, PNG, WebP</p>
                    </div>
                </div>

                {{-- Publish --}}
                <div class="admin-card p-6">
                    <h2 class="font-semibold text-slate-800 mb-4">Publish</h2>
                    <div class="space-y-3">
                        <div>
                            <label class="form-label-admin">Sort Order</label>
                            <input type="number" name="sort_order" min="0"
                                   value="{{ old('sort_order', $menuItem->sort_order ?? 0) }}"
                                   class="form-input-admin">
                        </div>
                        <button type="submit" class="w-full btn-primary justify-center py-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ isset($menuItem) ? 'Update Item' : 'Create Item' }}
                        </button>
                        @if(isset($menuItem))
                        <a href="{{ route('menu.show', $menuItem->slug) }}" target="_blank"
                           class="w-full btn-secondary justify-center py-2.5 block text-center">
                            View on Website ↗
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
