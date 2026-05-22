@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $statCards = [
            ['label' => "Today's Revenue",    'value' => '$'.number_format($stats['today_revenue'],2),  'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'gold',  'bg' => 'bg-gold-50',   'text' => 'text-gold-700',   'icon_bg' => 'bg-gold-100',  'icon_text' => 'text-gold-600'],
            ['label' => "Today's Orders",     'value' => $stats['today_orders'],                        'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'blue',   'bg' => 'bg-blue-50',   'text' => 'text-blue-700',   'icon_bg' => 'bg-blue-100',  'icon_text' => 'text-blue-600'],
            ['label' => 'Pending Orders',     'value' => $stats['pending_orders'],                      'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',                                                                                                                                                                                  'color' => 'yellow', 'bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'icon_bg' => 'bg-yellow-100','icon_text' => 'text-yellow-600'],
            ['label' => "Today's Reservations",'value' => $stats['today_reservations'],                 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',                                                                                                                                    'color' => 'purple', 'bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'icon_bg' => 'bg-purple-100','icon_text' => 'text-purple-600'],
        ];
        @endphp
        @foreach($statCards as $card)
        <div class="bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="{{ $card['icon_bg'] }} p-2.5 rounded-xl">
                    <svg class="w-5 h-5 {{ $card['icon_text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $card['value'] }}</p>
            <p class="text-slate-500 text-sm mt-1">{{ $card['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Revenue Chart + Top Dishes --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Revenue Chart --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">Revenue Overview</h2>
                    <p class="text-slate-500 text-sm">Last 30 days</p>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-slate-800">${{ number_format($stats['month_revenue'], 2) }}</p>
                    <p class="text-slate-500 text-sm">This month</p>
                </div>
            </div>
            <canvas id="revenueChart" height="200"></canvas>
        </div>

        {{-- Top Dishes --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h2 class="text-lg font-semibold text-slate-800 mb-6">Top Dishes</h2>
            <div class="space-y-4">
                @foreach($topDishes as $i => $dish)
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-gold-100 text-gold-700 text-xs font-bold flex items-center justify-center flex-shrink-0">{{ $i+1 }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-800 truncate">{{ $dish->name }}</p>
                        <div class="w-full bg-slate-100 rounded-full h-1.5 mt-1">
                            <div class="bg-gold-400 h-1.5 rounded-full" style="width: {{ $topDishes->max('total_orders') > 0 ? ($dish->total_orders / $topDishes->max('total_orders') * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    <span class="text-sm font-semibold text-slate-600 flex-shrink-0">{{ $dish->total_orders }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent Orders + Upcoming Reservations --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Orders --}}
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="font-semibold text-slate-800">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-gold-600 hover:text-gold-700 font-medium">View all →</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($recentOrders as $order)
                <div class="flex items-center gap-3 px-6 py-3.5 hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-800">{{ $order->order_number }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $order->customer_name }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm font-semibold text-slate-800">${{ number_format($order->total, 2) }}</p>
                        @php
                        $colors = ['pending'=>'yellow','confirmed'=>'blue','preparing'=>'orange','ready'=>'purple','out_for_delivery'=>'indigo','delivered'=>'green','cancelled'=>'red'];
                        $color = $colors[$order->status] ?? 'gray';
                        @endphp
                        <span class="inline-block mt-0.5 text-xs font-medium px-2 py-0.5 rounded-full bg-{{ $color }}-100 text-{{ $color }}-700 capitalize">{{ str_replace('_', ' ', $order->status) }}</span>
                    </div>
                </div>
                @empty
                <p class="text-slate-400 text-sm text-center py-8">No orders yet</p>
                @endforelse
            </div>
        </div>

        {{-- Upcoming Reservations --}}
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="font-semibold text-slate-800">Upcoming Reservations</h2>
                <a href="{{ route('admin.reservations.index') }}" class="text-sm text-gold-600 hover:text-gold-700 font-medium">View all →</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($upcomingReservations as $res)
                <div class="flex items-center gap-3 px-6 py-3.5 hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 rounded-xl bg-gold-100 flex flex-col items-center justify-center flex-shrink-0 text-gold-700">
                        <span class="text-xs font-bold leading-none">{{ $res->reservation_date->format('d') }}</span>
                        <span class="text-[10px] leading-none">{{ $res->reservation_date->format('M') }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-800">{{ $res->guest_name }}</p>
                        <p class="text-xs text-slate-500">{{ date('g:i A', strtotime($res->reservation_time)) }} · {{ $res->party_size }} guests</p>
                    </div>
                    @php $scolor = ['pending'=>'yellow','confirmed'=>'green','seated'=>'blue','completed'=>'gray','cancelled'=>'red','no_show'=>'orange'][$res->status] ?? 'gray'; @endphp
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-{{ $scolor }}-100 text-{{ $scolor }}-700 capitalize flex-shrink-0">{{ $res->status }}</span>
                </div>
                @empty
                <p class="text-slate-400 text-sm text-center py-8">No upcoming reservations</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Pending Reviews + Unread Messages --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Pending Reviews --}}
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="font-semibold text-slate-800">Pending Reviews <span class="ml-2 bg-red-100 text-red-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $stats['pending_reviews'] }}</span></h2>
                <a href="{{ route('admin.reviews.index') }}" class="text-sm text-gold-600 hover:text-gold-700 font-medium">View all →</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($pendingReviews as $review)
                <div class="px-6 py-3.5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-800">{{ $review->user->name }}</p>
                            <p class="text-xs text-slate-500 truncate mt-0.5">{{ $review->menuItem->name ?? 'General' }}</p>
                            <div class="flex gap-0.5 mt-1">
                                @for($i=1;$i<=5;$i++)
                                <svg class="w-3 h-3 {{ $i<=$review->rating ? 'text-gold-400':'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                        </div>
                        <div class="flex gap-1.5 flex-shrink-0">
                            <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">@csrf @method('PATCH')
                                <button class="text-xs bg-green-50 text-green-700 hover:bg-green-100 px-2.5 py-1 rounded-lg font-medium transition-colors">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.reviews.reject', $review) }}">@csrf @method('PATCH')
                                <button class="text-xs bg-red-50 text-red-700 hover:bg-red-100 px-2.5 py-1 rounded-lg font-medium transition-colors">Reject</button>
                            </form>
                        </div>
                    </div>
                    @if($review->content)
                    <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $review->content }}</p>
                    @endif
                </div>
                @empty
                <p class="text-slate-400 text-sm text-center py-8">No pending reviews</p>
                @endforelse
            </div>
        </div>

        {{-- Unread Messages --}}
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="font-semibold text-slate-800">Unread Messages</h2>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($unreadMessages as $msg)
                <div class="px-6 py-3.5">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-sm flex-shrink-0">
                            {{ strtoupper(substr($msg->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-slate-800">{{ $msg->name }}</p>
                                <span class="text-xs text-slate-400">{{ $msg->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $msg->subject ?? 'No subject' }}</p>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">{{ $msg->message }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-slate-400 text-sm text-center py-8">No unread messages</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('revenueChart');
if (ctx) {
    const chartData = @json($revenueChart);
    const labels = chartData.map(d => {
        const date = new Date(d.date);
        return date.toLocaleDateString('en', {month:'short', day:'numeric'});
    });
    const revenue = chartData.map(d => parseFloat(d.revenue) || 0);
    const orders  = chartData.map(d => parseInt(d.orders) || 0);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Revenue ($)',
                    data: revenue,
                    borderColor: '#d4a017',
                    backgroundColor: 'rgba(212,160,23,0.08)',
                    borderWidth: 2.5,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#d4a017',
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    yAxisID: 'y',
                },
                {
                    label: 'Orders',
                    data: orders,
                    borderColor: '#3b82f6',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0.4,
                    borderDash: [4, 4],
                    pointBackgroundColor: '#3b82f6',
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.dataset.label === 'Revenue ($)'
                            ? ' $' + ctx.parsed.y.toFixed(2)
                            : ' ' + ctx.parsed.y + ' orders'
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { maxTicksLimit: 8, color: '#94a3b8', font: { size: 11 } } },
                y: {
                    position: 'left',
                    grid: { color: '#f1f5f9' },
                    ticks: { color: '#94a3b8', font: { size: 11 }, callback: v => '$' + v.toLocaleString() }
                },
                y1: {
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: { color: '#94a3b8', font: { size: 11 } }
                }
            }
        }
    });
}
</script>
@endpush
