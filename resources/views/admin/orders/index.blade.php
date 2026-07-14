@extends('layouts.admin')

@section('title', 'Manage Orders')
@section('header_title', 'Order Management')

@section('content')
<!-- Filter Status Tabs -->
<div class="mb-8 border-b border-gray-200 overflow-x-auto whitespace-nowrap scrollbar-none py-1">
    <div class="flex space-x-6 text-sm">
        <a href="{{ route('admin.orders.index') }}" 
            class="pb-3 border-b-2 font-semibold transition {{ !request('status') || request('status') === 'all' ? 'border-[#1B1B18] text-[#1B1B18]' : 'border-transparent text-gray-400 hover:text-[#1B1B18]' }}">
            All Orders
        </a>
        @foreach($statuses as $slug => $label)
            <a href="{{ route('admin.orders.index') }}?status={{ $slug }}" 
                class="pb-3 border-b-2 font-semibold transition {{ request('status') === $slug ? 'border-[#1B1B18] text-[#1B1B18]' : 'border-transparent text-gray-400 hover:text-[#1B1B18]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

<!-- Orders Table Card -->
<div class="bg-white border border-gray-150 rounded-lg shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h2 class="text-lg font-normal text-[#1B1B18]">Order Logs</h2>
    </div>

    @if($orders->isEmpty())
        <div class="text-center py-20 text-gray-400">
            <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
            </svg>
            <p class="text-sm">No orders found matching the filter.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-widest text-[10px] font-bold">
                    <tr>
                        <th class="py-4 px-6">Order Ref</th>
                        <th class="py-4 px-6">Customer</th>
                        <th class="py-4 px-6">Date</th>
                        <th class="py-4 px-6">Subtotal</th>
                        <th class="py-4 px-6">Total (incl. Delivery)</th>
                        <th class="py-4 px-6">WhatsApp Redirect</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[#1B1B18]">
                    @foreach($orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4 px-6 font-semibold">#{{ $order->order_number }}</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-[#1B1B18]">{{ $order->customer_name }}</div>
                                <div class="text-xs text-gray-400">{{ $order->customer_phone }}</div>
                            </td>
                            <td class="py-4 px-6 text-gray-500">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                            <td class="py-4 px-6">₦{{ number_format($order->subtotal, 2) }}</td>
                            <td class="py-4 px-6 font-bold">₦{{ number_format($order->total, 2) }}</td>
                            <td class="py-4 px-6">
                                @if($order->whatsapp_sent)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-800 border border-green-200">
                                        Yes
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-50 text-gray-500 border border-gray-200">
                                        No
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-800 border border-amber-200',
                                        'processing' => 'bg-blue-100 text-blue-800 border border-blue-200',
                                        'shipped' => 'bg-indigo-100 text-indigo-800 border border-indigo-200',
                                        'completed' => 'bg-green-100 text-green-800 border border-green-200',
                                        'cancelled' => 'bg-red-100 text-red-800 border border-red-200'
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800 border' }}">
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

        <!-- Pagination -->
        <div class="p-6 border-t border-gray-100">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
