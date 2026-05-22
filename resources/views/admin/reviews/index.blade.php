@extends('layouts.admin')
@section('title', 'Reviews')

@section('content')
<div class="space-y-5">

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <select name="status" class="form-input-admin w-auto">
                <option value="">All Statuses</option>
                @foreach(['pending','approved','rejected'] as $s)
                <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Customer or item name…" class="flex-1 min-w-48 form-input-admin">
            <button type="submit" class="btn-primary">Filter</button>
            @if(request()->hasAny(['status','search']))
            <a href="{{ route('admin.reviews.index') }}" class="text-slate-500 text-sm font-medium">Clear</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm admin-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Item</th>
                        <th>Rating</th>
                        <th class="hidden md:table-cell">Review</th>
                        <th>Status</th>
                        <th class="hidden lg:table-cell">Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                    <tr class="group hover:bg-slate-50/50 transition-colors">
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ $review->user->avatar_url }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                                <div>
                                    <p class="font-medium text-slate-800 text-sm">{{ $review->user->name }}</p>
                                    @if($review->is_verified_purchase)
                                    <span class="text-[10px] text-green-600 font-medium">✓ Verified</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-slate-600">{{ $review->menuItem?->name ?? '—' }}</td>
                        <td>
                            <div class="flex gap-0.5">
                                @for($i=1;$i<=5;$i++)
                                <svg class="w-3.5 h-3.5 {{ $i<=$review->rating?'text-gold-400':'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                        </td>
                        <td class="hidden md:table-cell max-w-xs">
                            @if($review->title)<p class="font-medium text-slate-700 text-xs mb-0.5">{{ $review->title }}</p>@endif
                            <p class="text-slate-500 text-xs line-clamp-2">{{ $review->content }}</p>
                        </td>
                        <td>
                            @php $sc=['pending'=>'yellow','approved'=>'green','rejected'=>'red']; @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $sc[$review->status]??'gray' }}-100 text-{{ $sc[$review->status]??'gray' }}-700 capitalize">
                                {{ $review->status }}
                            </span>
                        </td>
                        <td class="hidden lg:table-cell text-slate-500 text-xs">{{ $review->created_at->format('M d, Y') }}</td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                @if($review->status !== 'approved')
                                <form method="POST" action="{{ route('admin.reviews.approve',$review) }}">
                                    @csrf @method('PATCH')
                                    <button class="py-1 px-2.5 text-xs rounded-lg bg-green-50 text-green-700 hover:bg-green-100 font-medium transition-colors">Approve</button>
                                </form>
                                @endif
                                @if($review->status !== 'rejected')
                                <form method="POST" action="{{ route('admin.reviews.reject',$review) }}">
                                    @csrf @method('PATCH')
                                    <button class="py-1 px-2.5 text-xs rounded-lg bg-yellow-50 text-yellow-700 hover:bg-yellow-100 font-medium transition-colors">Reject</button>
                                </form>
                                @endif
                                <form method="POST" action="{{ route('admin.reviews.destroy',$review) }}" onsubmit="return confirm('Delete this review?')">
                                    @csrf @method('DELETE')
                                    <button class="p-1.5 rounded-lg hover:bg-red-50 text-slate-400 hover:text-red-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-12 text-slate-400">No reviews found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reviews->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $reviews->links() }}</div>
        @endif
    </div>
</div>
@endsection
