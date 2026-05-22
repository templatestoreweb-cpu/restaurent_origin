@extends('layouts.admin')
@section('title', 'Reservations')

@section('content')
<div class="space-y-5">

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Name, email or reference…" class="flex-1 min-w-48 form-input-admin">
            <select name="status" class="form-input-admin w-auto">
                <option value="">All Statuses</option>
                @foreach(['pending','confirmed','seated','completed','cancelled','no_show'] as $s)
                <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}" class="form-input-admin w-auto">
            <button type="submit" class="btn-primary">Filter</button>
            @if(request()->hasAny(['search','status','date']))
            <a href="{{ route('admin.reservations.index') }}" class="text-slate-500 text-sm font-medium">Clear</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm admin-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Guest</th>
                        <th>Date & Time</th>
                        <th>Party</th>
                        <th class="hidden lg:table-cell">Occasion</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $res)
                    @php $sc=['pending'=>'yellow','confirmed'=>'green','seated'=>'blue','completed'=>'gray','cancelled'=>'red','no_show'=>'orange']; @endphp
                    <tr class="group hover:bg-slate-50/50 transition-colors">
                        <td class="font-mono text-slate-600 font-medium">{{ $res->reservation_number }}</td>
                        <td>
                            <p class="font-medium text-slate-800">{{ $res->guest_name }}</p>
                            <p class="text-slate-400 text-xs">{{ $res->guest_email }}</p>
                        </td>
                        <td>
                            <p class="text-slate-800">{{ $res->reservation_date->format('M d, Y') }}</p>
                            <p class="text-slate-500 text-xs">{{ date('g:i A', strtotime($res->reservation_time)) }}</p>
                        </td>
                        <td class="text-slate-700">{{ $res->party_size }} guests</td>
                        <td class="hidden lg:table-cell text-slate-500">{{ $res->occasion ?? '—' }}</td>
                        <td>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $sc[$res->status]??'gray' }}-100 text-{{ $sc[$res->status]??'gray' }}-700 capitalize">
                                {{ str_replace('_',' ',$res->status) }}
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.reservations.show',$res) }}" class="btn-secondary py-1 px-3 text-xs">View</a>
                                <form method="POST" action="{{ route('admin.reservations.status',$res) }}" class="flex gap-1">
                                    @csrf @method('PATCH')
                                    @if($res->status === 'pending')
                                    <button name="status" value="confirmed" class="py-1 px-3 text-xs rounded-lg bg-green-50 text-green-700 hover:bg-green-100 transition-colors font-medium">Confirm</button>
                                    @endif
                                    @if(in_array($res->status,['confirmed','pending']))
                                    <button name="status" value="cancelled" onclick="return confirm('Cancel this reservation?')" class="py-1 px-3 text-xs rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition-colors font-medium">Cancel</button>
                                    @endif
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-12 text-slate-400">No reservations found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reservations->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $reservations->links() }}</div>
        @endif
    </div>
</div>
@endsection
