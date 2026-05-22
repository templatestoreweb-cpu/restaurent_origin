@extends('layouts.admin')
@section('title', 'Reservation #' . $reservation->reservation_number)

@section('content')
<div class="max-w-3xl space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.reservations.index') }}" class="text-slate-500 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">{{ $reservation->reservation_number }}</h1>
                <p class="text-slate-500 text-sm">{{ $reservation->created_at->format('M j, Y g:i A') }}</p>
            </div>
        </div>
        @php
        $statusColors = ['pending'=>'yellow','confirmed'=>'green','seated'=>'blue','completed'=>'gray','cancelled'=>'red','no_show'=>'orange'];
        $color = $statusColors[$reservation->status] ?? 'gray';
        @endphp
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
            {{ match($color) { 'green'=>'bg-green-100 text-green-700','yellow'=>'bg-yellow-100 text-yellow-700','blue'=>'bg-blue-100 text-blue-700','red'=>'bg-red-100 text-red-600','orange'=>'bg-orange-100 text-orange-700',default=>'bg-slate-100 text-slate-600' } }}">
            {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
        </span>
    </div>

    {{-- Guest Info --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-6">
        <h2 class="font-semibold text-slate-700 mb-4">Guest Details</h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-slate-400">Name:</span> <span class="font-medium text-slate-800">{{ $reservation->guest_name }}</span></div>
            <div><span class="text-slate-400">Email:</span> <span class="font-medium text-slate-800">{{ $reservation->guest_email }}</span></div>
            <div><span class="text-slate-400">Phone:</span> <span class="font-medium text-slate-800">{{ $reservation->guest_phone ?? '—' }}</span></div>
            <div><span class="text-slate-400">Party Size:</span> <span class="font-medium text-slate-800">{{ $reservation->party_size }} guests</span></div>
            <div><span class="text-slate-400">Date:</span> <span class="font-medium text-slate-800">{{ $reservation->reservation_date->format('l, M j, Y') }}</span></div>
            <div><span class="text-slate-400">Time:</span> <span class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('g:i A') }}</span></div>
            @if($reservation->occasion)
            <div><span class="text-slate-400">Occasion:</span> <span class="font-medium text-slate-800 capitalize">{{ $reservation->occasion }}</span></div>
            @endif
            @if($reservation->seating_preference)
            <div><span class="text-slate-400">Seating:</span> <span class="font-medium text-slate-800 capitalize">{{ str_replace('_', ' ', $reservation->seating_preference) }}</span></div>
            @endif
            @if($reservation->table_number)
            <div><span class="text-slate-400">Table #:</span> <span class="font-medium text-slate-800">{{ $reservation->table_number }}</span></div>
            @endif
            @if($reservation->branch)
            <div><span class="text-slate-400">Branch:</span> <span class="font-medium text-slate-800">{{ $reservation->branch->name }}</span></div>
            @endif
        </div>

        @if($reservation->high_chair_needed || $reservation->wheelchair_accessible)
        <div class="flex gap-2 mt-4">
            @if($reservation->high_chair_needed)
            <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full">🪑 High chair needed</span>
            @endif
            @if($reservation->wheelchair_accessible)
            <span class="inline-flex items-center gap-1 bg-purple-50 text-purple-700 text-xs font-medium px-2.5 py-1 rounded-full">♿ Wheelchair access</span>
            @endif
        </div>
        @endif

        @if($reservation->special_requests)
        <div class="mt-4 p-3 bg-amber-50 rounded-xl border border-amber-100">
            <p class="text-xs font-semibold text-amber-700 mb-1">Special Requests</p>
            <p class="text-sm text-amber-800">{{ $reservation->special_requests }}</p>
        </div>
        @endif
    </div>

    {{-- Update Status --}}
    @if(!in_array($reservation->status, ['completed', 'cancelled']))
    <div class="bg-white rounded-2xl border border-slate-100 p-6">
        <h2 class="font-semibold text-slate-700 mb-4">Update Status</h2>
        <form action="{{ route('admin.reservations.status', $reservation) }}" method="POST" class="flex items-center gap-3">
            @csrf @method('PATCH')
            <select name="status" class="form-input-admin flex-1">
                @foreach(['confirmed','seated','completed','cancelled','no_show'] as $s)
                <option value="{{ $s }}" {{ $reservation->status === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary whitespace-nowrap">Update Status</button>
        </form>
    </div>
    @endif

    {{-- Admin Notes --}}
    @if($reservation->admin_notes)
    <div class="bg-white rounded-2xl border border-slate-100 p-6">
        <h2 class="font-semibold text-slate-700 mb-3">Admin Notes</h2>
        <p class="text-sm text-slate-600">{{ $reservation->admin_notes }}</p>
    </div>
    @endif

</div>
@endsection
