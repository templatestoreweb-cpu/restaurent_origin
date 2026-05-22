@extends('layouts.admin')
@section('title', 'Customers')

@section('content')
<div class="space-y-5">

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-2xl font-bold text-slate-800">{{ $totalCustomers }}</p>
            <p class="text-slate-500 text-sm mt-1">Total Customers</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-2xl font-bold text-slate-800">{{ $newThisMonth }}</p>
            <p class="text-slate-500 text-sm mt-1">New This Month</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-2xl font-bold text-slate-800">{{ $activeCustomers }}</p>
            <p class="text-slate-500 text-sm mt-1">Active</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-2xl font-bold text-slate-800">{{ $totalCustomers - $activeCustomers }}</p>
            <p class="text-slate-500 text-sm mt-1">Inactive / Banned</p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <input type="search" name="search" value="{{ request('search') }}"
                   placeholder="Name or email…" class="flex-1 min-w-48 form-input-admin">
            <select name="status" class="form-input-admin w-auto">
                <option value="">All Statuses</option>
                <option value="active"   {{ request('status')==='active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status')==='inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="banned"   {{ request('status')==='banned'   ? 'selected' : '' }}>Banned</option>
            </select>
            <button type="submit" class="btn-primary">Filter</button>
            @if(request()->hasAny(['search','status']))
                <a href="{{ route('admin.customers.index') }}" class="btn-secondary text-sm">Clear</a>
            @endif
        </form>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
        {{ session('success') }}
    </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm admin-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th class="hidden md:table-cell">Phone</th>
                        <th class="hidden lg:table-cell">Role</th>
                        <th class="hidden lg:table-cell">Orders</th>
                        <th class="hidden lg:table-cell">Total Spent</th>
                        <th>Status</th>
                        <th class="hidden md:table-cell">Joined</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr class="group hover:bg-slate-50/50 transition-colors">
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="{{ $customer->avatar_url }}" class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                                <div>
                                    <p class="font-medium text-slate-800">{{ $customer->name }}</p>
                                    <p class="text-slate-400 text-xs">{{ $customer->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="hidden md:table-cell text-slate-600">{{ $customer->phone ?? '—' }}</td>
                        <td class="hidden lg:table-cell">
                            @php $role = $customer->getRoleNames()->first() ?? 'customer'; @endphp
                            @php $roleColors = ['super-admin'=>'purple','admin'=>'blue','manager'=>'indigo','staff'=>'cyan','customer'=>'slate']; $rc = $roleColors[$role] ?? 'slate'; @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $rc }}-100 text-{{ $rc }}-700 capitalize">
                                {{ str_replace('-',' ', $role) }}
                            </span>
                        </td>
                        <td class="hidden lg:table-cell text-slate-700 font-medium">{{ $customer->orders->count() }}</td>
                        <td class="hidden lg:table-cell text-slate-700 font-semibold">${{ number_format($customer->orders->where('payment_status','paid')->sum('total'), 2) }}</td>
                        <td>
                            @php $sc=['active'=>'green','inactive'=>'gray','banned'=>'red']; @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $sc[$customer->status]??'gray' }}-100 text-{{ $sc[$customer->status]??'gray' }}-700 capitalize">
                                {{ $customer->status }}
                            </span>
                        </td>
                        <td class="hidden md:table-cell text-slate-500">{{ $customer->created_at->format('M d, Y') }}</td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                {{-- View --}}
                                <a href="{{ route('admin.customers.show', $customer) }}"
                                   class="py-1 px-2.5 text-xs rounded-lg border border-slate-200 text-slate-600 hover:border-gold-400 hover:text-gold-600 transition-colors">
                                    View
                                </a>

                                {{-- Status Actions --}}
                                @if($customer->status === 'active')
                                    <form method="POST" action="{{ route('admin.customers.ban', $customer) }}">
                                        @csrf @method('PATCH')
                                        <button class="py-1 px-2.5 text-xs rounded-lg border border-red-200 text-red-600 hover:bg-red-50 transition-colors"
                                                onclick="return confirm('Ban {{ addslashes($customer->name) }}?')">
                                            Ban
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.customers.deactivate', $customer) }}">
                                        @csrf @method('PATCH')
                                        <button class="py-1 px-2.5 text-xs rounded-lg border border-amber-200 text-amber-600 hover:bg-amber-50 transition-colors">
                                            Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.customers.unban', $customer) }}">
                                        @csrf @method('PATCH')
                                        <button class="py-1 px-2.5 text-xs rounded-lg border border-green-200 text-green-600 hover:bg-green-50 transition-colors">
                                            Activate
                                        </button>
                                    </form>
                                @endif

                                {{-- Role Actions --}}
                                @if(!$customer->hasRole(['admin','super-admin']))
                                    <form method="POST" action="{{ route('admin.customers.make-admin', $customer) }}">
                                        @csrf @method('PATCH')
                                        <button class="py-1 px-2.5 text-xs rounded-lg border border-blue-200 text-blue-600 hover:bg-blue-50 transition-colors"
                                                onclick="return confirm('Promote {{ addslashes($customer->name) }} to Admin?')">
                                            Make Admin
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.customers.make-customer', $customer) }}">
                                        @csrf @method('PATCH')
                                        <button class="py-1 px-2.5 text-xs rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition-colors"
                                                onclick="return confirm('Demote {{ addslashes($customer->name) }} to Customer?')">
                                            Demote
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-12 text-slate-400">No customers found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $customers->links() }}</div>
        @endif
    </div>
</div>
@endsection
