@extends('layouts.admin')
@section('title', $customer->name)

@section('content')
<div class="max-w-4xl space-y-5">

    {{-- Flash --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
        {{ session('success') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.customers.index') }}" class="text-slate-500 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div class="flex items-center gap-3">
                <img src="{{ $customer->avatar_url }}" alt="{{ $customer->name }}" class="w-14 h-14 rounded-full object-cover">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">{{ $customer->name }}</h1>
                    <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                        {{-- Role badge --}}
                        @php $role = $customer->getRoleNames()->first() ?? 'customer'; @endphp
                        @php $roleColors = ['super-admin'=>'purple','admin'=>'blue','manager'=>'indigo','staff'=>'cyan','customer'=>'slate']; $rc = $roleColors[$role] ?? 'slate'; @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $rc }}-100 text-{{ $rc }}-700 capitalize">
                            {{ str_replace('-',' ', $role) }}
                        </span>
                        {{-- Status badge --}}
                        @php $sc=['active'=>'green','inactive'=>'gray','banned'=>'red']; @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $sc[$customer->status]??'gray' }}-100 text-{{ $sc[$customer->status]??'gray' }}-700 capitalize">
                            {{ $customer->status }}
                        </span>
                        <span class="text-slate-400 text-xs">Member since {{ $customer->created_at->format('M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        @if($customer->id !== auth()->id())
        <div class="flex flex-wrap gap-2">

            {{-- Status actions --}}
            @if($customer->status === 'active')
                <form method="POST" action="{{ route('admin.customers.deactivate', $customer) }}">
                    @csrf @method('PATCH')
                    <button class="py-1.5 px-4 text-sm rounded-xl border border-amber-300 text-amber-700 hover:bg-amber-50 font-medium transition-colors">
                        Deactivate
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.customers.ban', $customer) }}">
                    @csrf @method('PATCH')
                    <button onclick="return confirm('Are you sure you want to ban {{ addslashes($customer->name) }}?')"
                            class="py-1.5 px-4 text-sm rounded-xl border border-red-300 text-red-600 hover:bg-red-50 font-medium transition-colors">
                        Ban User
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.customers.unban', $customer) }}">
                    @csrf @method('PATCH')
                    <button class="py-1.5 px-4 text-sm rounded-xl border border-green-300 text-green-700 hover:bg-green-50 font-medium transition-colors">
                        Reactivate
                    </button>
                </form>
            @endif

            {{-- Role actions --}}
            @if(!$customer->hasRole(['admin','super-admin']))
                @if(!$customer->hasRole('manager'))
                <form method="POST" action="{{ route('admin.customers.make-manager', $customer) }}">
                    @csrf @method('PATCH')
                    <button onclick="return confirm('Promote {{ addslashes($customer->name) }} to Manager?')"
                            class="py-1.5 px-4 text-sm rounded-xl border border-indigo-300 text-indigo-700 hover:bg-indigo-50 font-medium transition-colors">
                        Make Manager
                    </button>
                </form>
                @endif
                <form method="POST" action="{{ route('admin.customers.make-admin', $customer) }}">
                    @csrf @method('PATCH')
                    <button onclick="return confirm('Promote {{ addslashes($customer->name) }} to Admin? They will have access to the admin panel.')"
                            class="py-1.5 px-4 text-sm rounded-xl border border-blue-300 text-blue-700 hover:bg-blue-50 font-medium transition-colors">
                        Make Admin
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.customers.make-customer', $customer) }}">
                    @csrf @method('PATCH')
                    <button onclick="return confirm('Demote {{ addslashes($customer->name) }} back to Customer?')"
                            class="py-1.5 px-4 text-sm rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium transition-colors">
                        Demote to Customer
                    </button>
                </form>
            @endif

            {{-- Delete --}}
            <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}">
                @csrf @method('DELETE')
                <button onclick="return confirm('Permanently delete {{ addslashes($customer->name) }}? This cannot be undone.')"
                        class="py-1.5 px-4 text-sm rounded-xl bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 font-medium transition-colors">
                    Delete
                </button>
            </form>
        </div>
        @endif
    </div>

    {{-- Contact Info --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-6">
        <h2 class="font-semibold text-slate-700 mb-4">Contact Information</h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-slate-400">Email:</span> <span class="font-medium text-slate-800">{{ $customer->email }}</span></div>
            <div><span class="text-slate-400">Phone:</span> <span class="font-medium text-slate-800">{{ $customer->phone ?? '—' }}</span></div>
            <div>
                <span class="text-slate-400">Email Verified:</span>
                <span class="font-medium {{ $customer->email_verified_at ? 'text-green-600' : 'text-yellow-600' }}">
                    {{ $customer->email_verified_at ? $customer->email_verified_at->format('M j, Y') : 'Not verified' }}
                </span>
            </div>
            <div><span class="text-slate-400">Marketing Emails:</span> <span class="font-medium text-slate-800">{{ $customer->marketing_emails ? 'Yes' : 'No' }}</span></div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 p-5 text-center">
            <p class="text-3xl font-bold text-slate-800">{{ $customer->orders->count() }}</p>
            <p class="text-slate-500 text-sm mt-1">Total Orders</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5 text-center">
            <p class="text-3xl font-bold text-slate-800">${{ number_format($customer->orders->sum('total'), 2) }}</p>
            <p class="text-slate-500 text-sm mt-1">Total Spent</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5 text-center">
            <p class="text-3xl font-bold text-slate-800">{{ $customer->reservations->count() }}</p>
            <p class="text-slate-500 text-sm mt-1">Reservations</p>
        </div>
    </div>

    {{-- Admin Notes --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-6">
        <h2 class="font-semibold text-slate-700 mb-3">Admin Notes</h2>
        <form method="POST" action="{{ route('admin.customers.notes', $customer) }}">
            @csrf @method('PATCH')
            <textarea name="notes" rows="3"
                      class="form-input-admin w-full text-sm"
                      placeholder="Internal notes about this customer (not visible to the customer)…">{{ old('notes', $customer->notes) }}</textarea>
            <div class="mt-3">
                <button type="submit" class="btn-primary text-sm">Save Notes</button>
            </div>
        </form>
    </div>

    {{-- Recent Orders --}}
    @if($customer->orders->count())
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-slate-700">Recent Orders</h2>
        </div>
        <table class="w-full text-sm admin-table">
            <thead><tr><th>Order #</th><th>Date</th><th>Type</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($customer->orders->take(10) as $order)
                <tr>
                    <td class="font-mono text-xs text-slate-600">{{ $order->order_number }}</td>
                    <td class="text-slate-500 text-xs">{{ $order->created_at->format('M j, Y') }}</td>
                    <td class="capitalize text-slate-600 text-xs">{{ str_replace('_',' ',$order->type) }}</td>
                    <td class="font-semibold text-slate-800">${{ number_format($order->total, 2) }}</td>
                    <td>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 capitalize">
                            {{ $order->status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- Recent Reservations --}}
    @if($customer->reservations->count())
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-slate-700">Recent Reservations</h2>
        </div>
        <table class="w-full text-sm admin-table">
            <thead><tr><th>Ref #</th><th>Date</th><th>Party Size</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($customer->reservations->take(10) as $res)
                <tr>
                    <td class="font-mono text-xs text-slate-600">{{ $res->reservation_number }}</td>
                    <td class="text-slate-500 text-xs">{{ $res->reservation_date->format('M j, Y') }}</td>
                    <td class="text-slate-600">{{ $res->party_size }}</td>
                    <td>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 capitalize">
                            {{ $res->status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

</div>
@endsection
