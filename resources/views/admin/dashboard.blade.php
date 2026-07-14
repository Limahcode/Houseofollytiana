@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('header_title', 'Dashboard Overview')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Stat 1: Total Revenue -->
    <div class="bg-white p-6 border border-gray-150 rounded-lg shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Total Revenue</p>
            <h3 class="text-2xl font-bold text-[#1B1B18]">₦{{ number_format($totalRevenue, 2) }}</h3>
        </div>
        <div class="h-12 w-12 bg-green-50 rounded-full flex items-center justify-center text-green-500">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>

    <!-- Stat 2: Total Orders -->
    <div class="bg-white p-6 border border-gray-150 rounded-lg shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Total Orders</p>
            <h3 class="text-2xl font-bold text-[#1B1B18]">{{ $totalOrders }}</h3>
        </div>
        <div class="h-12 w-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-500">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
        </div>
    </div>

    <!-- Stat 3: Pending Orders -->
    <div class="bg-white p-6 border border-gray-150 rounded-lg shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Pending WhatsApp Confirm</p>
            <h3 class="text-2xl font-bold text-[#EF4444]">{{ $pendingOrders }}</h3>
        </div>
        <div class="h-12 w-12 bg-red-50 rounded-full flex items-center justify-center text-[#EF4444]">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
    </div>

    <!-- Stat 4: Catalog Size -->
    <div class="bg-white p-6 border border-gray-150 rounded-lg shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Catalog Dresses</p>
            <h3 class="text-2xl font-bold text-[#1B1B18]">{{ $totalProducts }}</h3>
        </div>
        <div class="h-12 w-12 bg-amber-50 rounded-full flex items-center justify-center text-amber-500">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
        </div>
    </div>
</div>

<!-- Recent Orders Section -->
<div class="bg-white border border-gray-150 rounded-lg shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <h2 class="text-lg font-normal text-[#1B1B18]">Recent Orders</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold uppercase tracking-wider text-[#C5A880] hover:underline">
            View All Orders &rarr;
        </a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="text-center py-12 text-gray-400">
            <p class="text-sm">No orders recorded in database yet.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-widest text-[10px] font-bold">
                    <tr>
                        <th class="py-4 px-6">Order Ref</th>
                        <th class="py-4 px-6">Customer</th>
                        <th class="py-4 px-6">Date</th>
                        <th class="py-4 px-6">Total Amount</th>
                        <th class="py-4 px-6">WhatsApped</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[#1B1B18]">
                    @foreach($recentOrders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4 px-6 font-semibold">#{{ $order->order_number }}</td>
                            <td class="py-4 px-6">
                                <div class="font-medium">{{ $order->customer_name }}</div>
                                <div class="text-xs text-gray-400">{{ $order->customer_phone }}</div>
                            </td>
                            <td class="py-4 px-6 text-gray-500">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                            <td class="py-4 px-6 font-semibold">₦{{ number_format($order->total, 2) }}</td>
                            <td class="py-4 px-6">
                                @if($order->whatsapp_sent)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Yes
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                        No
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-800',
                                        'processing' => 'bg-blue-100 text-blue-800',
                                        'shipped' => 'bg-indigo-100 text-indigo-800',
                                        'completed' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800'
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-block px-3 py-1.5 bg-[#1B1B18] text-white hover:bg-[#1B1B18]/90 text-xs font-medium rounded transition">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
