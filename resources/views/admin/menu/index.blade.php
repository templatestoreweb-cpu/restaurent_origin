@extends('layouts.admin')
@section('title', 'Menu Items')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-slate-500 text-sm">{{ $items->total() }} items total</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.menu.categories') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 text-slate-600 bg-white hover:bg-slate-50 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Categories
            </a>
            <a href="{{ route('admin.menu.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gold-500 hover:bg-gold-600 text-white rounded-xl text-sm font-medium transition-colors shadow-gold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Item
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search menu items..."
                   class="flex-1 min-w-48 border border-slate-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gold-300 focus:border-gold-400 transition-colors">
            <select name="category" class="border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gold-300 bg-white">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" class="border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gold-300 bg-white">
                <option value="">All Status</option>
                <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Available</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Unavailable</option>
            </select>
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-slate-700 transition-colors">Filter</button>
            @if(request()->hasAny(['search','category','status']))
            <a href="{{ route('admin.menu.index') }}" class="text-slate-500 hover:text-slate-700 text-sm font-medium">Clear</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Item</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden sm:table-cell">Category</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Price</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden md:table-cell">Orders</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Rating</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($items as $item)
                    <tr class="hover:bg-slate-50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}"
                                     class="w-12 h-12 rounded-xl object-cover flex-shrink-0 bg-slate-100">
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-800 truncate">{{ $item->name }}</p>
                                    <div class="flex gap-1 mt-0.5">
                                        @if($item->is_featured) <span class="text-[10px] bg-gold-100 text-gold-700 px-1.5 py-0.5 rounded font-medium">Featured</span> @endif
                                        @if($item->is_new)      <span class="text-[10px] bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded font-medium">New</span>      @endif
                                        @if($item->is_popular)  <span class="text-[10px] bg-orange-100 text-orange-700 px-1.5 py-0.5 rounded font-medium">Popular</span> @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 hidden sm:table-cell">
                            <span class="text-slate-600">{{ $item->category->name }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <div>
                                <span class="font-semibold text-slate-800">${{ number_format($item->effective_price, 2) }}</span>
                                @if($item->is_on_sale)
                                <span class="text-slate-400 line-through text-xs ml-1">${{ number_format($item->price, 2) }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4 hidden md:table-cell text-slate-600">{{ number_format($item->total_orders) }}</td>
                        <td class="px-4 py-4 hidden lg:table-cell">
                            @if($item->reviews_count > 0)
                            <div class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span class="text-slate-700 font-medium">{{ number_format($item->average_rating, 1) }}</span>
                                <span class="text-slate-400">({{ $item->reviews_count }})</span>
                            </div>
                            @else
                            <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <button
                                onclick="toggleAvailability({{ $item->id }}, this)"
                                data-available="{{ $item->is_available ? 'true' : 'false' }}"
                                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $item->is_available ? 'bg-green-500' : 'bg-slate-200' }}">
                                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm transition duration-200 ease-in-out {{ $item->is_available ? 'translate-x-5' : 'translate-x-0' }}"></span>
                            </button>
                        </td>
                        <td class="px-4 py-4 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('menu.show', $item->slug) }}" target="_blank"
                                   class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors" title="View">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('admin.menu.edit', $item) }}"
                                   class="p-1.5 rounded-lg hover:bg-blue-50 text-slate-400 hover:text-blue-600 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.menu.destroy', $item) }}" onsubmit="return confirm('Delete this menu item?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-red-50 text-slate-400 hover:text-red-600 transition-colors" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-6 py-16 text-center text-slate-400">No menu items found. <a href="{{ route('admin.menu.create') }}" class="text-gold-600 font-medium hover:underline">Add one</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $items->links() }}</div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
async function toggleAvailability(id, btn) {
    const available = btn.dataset.available === 'true';
    const r = await fetch(`/admin/menu/${id}/toggle`, {
        method: 'PATCH',
        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
    });
    const d = await r.json();
    if (d.success) {
        btn.dataset.available = d.is_available ? 'true' : 'false';
        btn.classList.toggle('bg-green-500', d.is_available);
        btn.classList.toggle('bg-slate-200', !d.is_available);
        btn.querySelector('span').classList.toggle('translate-x-5', d.is_available);
        btn.querySelector('span').classList.toggle('translate-x-0', !d.is_available);
    }
}
</script>
@endpush
