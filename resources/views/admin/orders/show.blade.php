@extends('layouts.admin')

@section('title', 'Manage Order #' . $order->order_number)
@section('header_title', 'Order Details')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.index') }}" class="text-xs text-gray-500 hover:text-[#1B1B18] font-semibold hover:underline">
        &larr; Back to Order Log
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <!-- Left Column: Details & Items -->
    <div class="lg:col-span-2 space-y-8">
        <!-- Order Items Info -->
        <div class="bg-white border border-gray-150 rounded-lg shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-normal text-[#1B1B18]">Order Items</h2>
                <span class="text-xs text-gray-400 font-mono">Reference: #{{ $order->order_number }}</span>
            </div>
            
            <div class="divide-y divide-gray-100">
                @foreach($order->items as $item)
                    <div class="p-6 flex items-center gap-6">
                        <!-- Product Thumbnail -->
                        <div class="w-16 h-20 bg-gray-50 rounded overflow-hidden border flex-shrink-0">
                            @if($item->product && !empty($item->product->images))
                                <img src="{{ asset($item->product->images[0]) }}" alt="" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[10px] text-gray-300">No Image</div>
                            @endif
                        </div>

                        <!-- Product details -->
                        <div class="flex-grow">
                            <h4 class="text-base font-normal text-[#1B1B18]">{{ $item->product_name }}</h4>
                            <p class="text-xs text-gray-400 mt-1">Size: <span class="font-semibold text-[#1B1B18]">{{ $item->size }}</span></p>
                            <p class="text-xs text-gray-400">Qty: <span class="font-semibold text-[#1B1B18]">{{ $item->quantity }}</span> &times; ₦{{ number_format($item->price, 2) }}</p>
                        </div>

                        <!-- Price -->
                        <div class="text-base font-bold text-[#1B1B18]">
                            ₦{{ number_format($item->total, 2) }}
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Summary Calculations -->
            <div class="p-6 bg-gray-50 border-t border-gray-100 flex flex-col items-end gap-2 text-sm text-[#1B1B18]">
                <div class="flex justify-between w-64 text-gray-500">
                    <span>Subtotal:</span>
                    <span class="font-semibold text-[#1B1B18]">₦{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between w-64 text-gray-500">
                    <span>Shipping Fee:</span>
                    <span class="font-semibold text-[#1B1B18]">₦{{ number_format($order->shipping_fee, 2) }}</span>
                </div>
                <div class="flex justify-between w-64 border-t border-gray-200 pt-2 text-base font-bold">
                    <span>Total Estimate:</span>
                    <span>₦{{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Customer Address Block -->
        <div class="bg-white border border-gray-150 p-6 rounded-lg shadow-sm">
            <h2 class="text-lg font-normal text-[#1B1B18] pb-3 border-b border-gray-100 mb-4">Delivery & Contact Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6 text-sm">
                <div>
                    <span class="text-xs uppercase text-gray-400 tracking-wider font-semibold block mb-1">Customer Name</span>
                    <span class="text-[#1B1B18] font-medium">{{ $order->customer_name }}</span>
                </div>
                <div>
                    <span class="text-xs uppercase text-gray-400 tracking-wider font-semibold block mb-1">WhatsApp Phone</span>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer_phone) }}" target="_blank" class="text-green-600 hover:underline font-semibold flex items-center gap-1">
                        {{ $order->customer_phone }} 
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 00-2 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
                <div>
                    <span class="text-xs uppercase text-gray-400 tracking-wider font-semibold block mb-1">Email Address</span>
                    <span class="text-[#1B1B18]">{{ $order->customer_email }}</span>
                </div>
                <div>
                    <span class="text-xs uppercase text-gray-400 tracking-wider font-semibold block mb-1">Shipping State</span>
                    <span class="text-[#1B1B18]">{{ $order->state }}</span>
                </div>
                <div class="sm:col-span-2">
                    <span class="text-xs uppercase text-gray-400 tracking-wider font-semibold block mb-1">Street Address & City</span>
                    <span class="text-[#1B1B18] font-medium">{{ $order->shipping_address }}, {{ $order->city }}</span>
                    @if($order->postal_code) <span class="text-gray-400 font-mono">({{ $order->postal_code }})</span> @endif
                </div>
                @if($order->notes)
                    <div class="sm:col-span-2 p-3 bg-amber-50 border border-amber-200 rounded">
                        <span class="text-xs uppercase text-amber-800 tracking-wider font-bold block mb-1">Order Notes / Custom Details</span>
                        <p class="text-amber-900 whitespace-pre-line text-xs">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Status & WhatsApp Quick Link -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Order status updater -->
        <div class="bg-white border border-gray-150 p-6 rounded-lg shadow-sm">
            <h2 class="text-base font-bold text-[#1B1B18] mb-4">Update Order Status</h2>
            
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                
                <div>
                    <label for="status" class="sr-only">Status</label>
                    <select id="status" name="status" class="w-full px-3 py-2 bg-[#FAF9F6] border border-gray-200 rounded text-sm text-[#1B1B18] focus:outline-none focus:border-[#C5A880] transition">
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full py-2.5 bg-[#1B1B18] hover:bg-[#1B1B18]/90 text-white text-xs font-semibold uppercase tracking-wider transition rounded shadow">
                    Apply Status
                </button>
            </form>
        </div>

        <!-- WhatsApp Quick Link -->
        <div class="bg-white border border-gray-150 p-6 rounded-lg shadow-sm text-center">
            <h3 class="text-sm font-semibold uppercase tracking-widest text-[#C5A880] mb-2">WhatsApp Details</h3>
            <p class="text-xs text-gray-500 mb-4">Quick link to customer's chat thread:</p>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer_phone) }}" target="_blank" 
                class="w-full py-3 bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-semibold uppercase tracking-widest transition rounded shadow flex items-center justify-center gap-2">
                <svg class="h-4.5 w-4.5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.472 14.382c-.022-.008-1.043-.513-1.205-.572-.162-.06-.279-.09-.399.09-.12.18-.465.572-.57.69-.105.117-.21.13-.399.037-.189-.093-.797-.293-1.517-.938-.56-.497-.938-1.113-1.048-1.3-.11-.18-.01-.277.08-.368.08-.08.18-.21.27-.315.09-.105.12-.18.18-.3.06-.12.03-.225-.015-.315-.045-.09-.399-.96-.547-1.32-.144-.349-.29-.302-.399-.308-.102-.006-.219-.008-.337-.008a.65.65 0 00-.465.217c-.162.18-.618.603-.618 1.47 0 .867.633 1.707.72 1.827.087.12 1.248 1.905 3.023 2.67.422.182.75.291.1.378.423.11.83.09.1.144.156.027.358-.143.796-.398.868-.255.435-.615.48-.73.06-.115.015-.195-.03-.24zm-5.448-8.243a8.949 8.949 0 00-6.305 2.613c-3.483 3.483-3.483 9.135 0 12.618 1.02.102 2.015-.224 2.879-.762.247.146.52.223.8.223h.003c2.72 0 5.253-1.202 7.027-3.238.163-.187.35-.41.37-.433.02-.022.023-.05.023-.082s-.014-.06-.037-.075c-.015-.012-.224-.26-.35-.407-.197-.225-.4-.465-.487-.585-.088-.12-.132-.2-.232-.116-.088.077-.384.444-.48.55-.102.115-.205.132-.399.037-.189-.093-.797-.293-1.517-.938-.56-.497-.938-1.113-1.048-1.3-.11-.18-.01-.277.08-.368.08-.08.18-.21.27-.315.09-.105.12-.18.18-.3.06-.12.03-.225-.015-.315-.045-.09-.399-.96-.547-1.32-.144-.349-.29-.302-.399-.308-.102-.006-.219-.008-.337-.008a.65.65 0 00-.465.217c-.162.18-.618.603-.618 1.47 0 .867.633 1.707.72 1.827.087.12 1.248 1.905 3.023 2.67.422.182.75.291 1.006.378.378.13.723.1.99.06.299-.044.922-.377 1.052-.74.13-.364.13-.676.09-.74-.04-.064-.15-.1-.34-.195zM12 2C6.477 2 2 6.477 2 12c0 2.01.597 3.882 1.623 5.447L2 22l4.73-.1.223.123A9.916 9.916 0 0012 22c5.523 0 10-4.477 10-10S17.523 2 12 2z"/>
                </svg>
                Chat on WhatsApp
            </a>
        </div>
    </div>
</div>
@endsection
