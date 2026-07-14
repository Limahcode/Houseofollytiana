@extends('layouts.app')

@section('title', 'Finalizing Order #' . $order->order_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-20 text-center">
    <div class="bg-white border border-[#1b1b18]/5 p-8 sm:p-12 rounded-lg shadow-sm flex flex-col items-center">
        <!-- Success Check Icon -->
        <div class="h-16 w-16 bg-green-50 rounded-full flex items-center justify-center mb-6">
            <svg class="h-10 w-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>

        <h1 class="text-3xl font-normal text-[#1B1B18] mb-4">Order Placed Successfully!</h1>
        <p class="text-sm text-gray-500 max-w-md mb-8 leading-relaxed font-light">
            Thank you, <span class="font-semibold text-[#1B1B18]">{{ $order->customer_name }}</span>. Your order <span class="font-semibold text-[#1B1B18]">#{{ $order->order_number }}</span> has been recorded in our database.
        </p>

        <!-- Redirecting Spinner & Notice -->
        <div class="flex flex-col items-center gap-4 py-6 px-8 bg-[#FAF9F6] border border-[#1b1b18]/5 rounded-lg w-full max-w-md mb-8">
            <div class="relative flex items-center justify-center">
                <!-- Outer animate spin ring -->
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-[#C5A880]"></div>
            </div>
            <div class="text-center">
                <p class="text-xs uppercase tracking-wider text-[#1B1B18] font-bold">Redirecting to WhatsApp</p>
                <p class="text-[11px] text-gray-400 mt-1">Please confirm the chat message to receive manual payment instructions.</p>
            </div>
        </div>

        <!-- Order Summary Detail -->
        <div class="w-full max-w-md text-left text-xs text-gray-500 divide-y divide-[#1b1b18]/5 border-t border-b border-[#1b1b18]/5 py-4 mb-8">
            <div class="py-2.5 flex justify-between">
                <span>Order Reference:</span>
                <span class="font-semibold text-[#1B1B18]">#{{ $order->order_number }}</span>
            </div>
            <div class="py-2.5 flex justify-between">
                <span>Total Amount:</span>
                <span class="font-bold text-[#1B1B18] text-sm">₦{{ number_format($order->total, 2) }}</span>
            </div>
            <div class="py-2.5 flex justify-between">
                <span>WhatsApp Destination:</span>
                <span class="font-semibold text-[#1B1B18]">{{ config('ollytiana.whatsapp_phone', '+2348025034999') }}</span>
            </div>
        </div>

        <!-- Manual Actions -->
        <div class="flex flex-col gap-3 w-full max-w-md">
            <a href="{{ $whatsappUrl }}" id="whatsapp-btn" 
                class="w-full py-4 bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-semibold uppercase tracking-widest transition rounded shadow flex items-center justify-center gap-2">
                <!-- WhatsApp SVG icon -->
                <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.472 14.382c-.022-.008-1.043-.513-1.205-.572-.162-.06-.279-.09-.399.09-.12.18-.465.572-.57.69-.105.117-.21.13-.399.037-.189-.093-.797-.293-1.517-.938-.56-.497-.938-1.113-1.048-1.3-.11-.18-.01-.277.08-.368.08-.08.18-.21.27-.315.09-.105.12-.18.18-.3.06-.12.03-.225-.015-.315-.045-.09-.399-.96-.547-1.32-.144-.349-.29-.302-.399-.308-.102-.006-.219-.008-.337-.008a.65.65 0 00-.465.217c-.162.18-.618.603-.618 1.47 0 .867.633 1.707.72 1.827.087.12 1.248 1.905 3.023 2.67.422.182.75.291.1.378.423.11.83.09.1.144.156.027.358-.143.796-.398.868-.255.435-.615.48-.73.06-.115.015-.195-.03-.24zm-5.448-8.243a8.949 8.949 0 00-6.305 2.613c-3.483 3.483-3.483 9.135 0 12.618 1.02.102 2.015-.224 2.879-.762.247.146.52.223.8.223h.003c2.72 0 5.253-1.202 7.027-3.238.163-.187.35-.41.37-.433.02-.022.023-.05.023-.082s-.014-.06-.037-.075c-.015-.012-.224-.26-.35-.407-.197-.225-.4-.465-.487-.585-.088-.12-.132-.2-.232-.116-.088.077-.384.444-.48.55-.102.115-.205.132-.399.037-.189-.093-.797-.293-1.517-.938-.56-.497-.938-1.113-1.048-1.3-.11-.18-.01-.277.08-.368.08-.08.18-.21.27-.315.09-.105.12-.18.18-.3.06-.12.03-.225-.015-.315-.045-.09-.399-.96-.547-1.32-.144-.349-.29-.302-.399-.308-.102-.006-.219-.008-.337-.008a.65.65 0 00-.465.217c-.162.18-.618.603-.618 1.47 0 .867.633 1.707.72 1.827.087.12 1.248 1.905 3.023 2.67.422.182.75.291 1.006.378.378.13.723.1.99.06.299-.044.922-.377 1.052-.74.13-.364.13-.676.09-.74-.04-.064-.15-.1-.34-.195zM12 2C6.477 2 2 6.477 2 12c0 2.01.597 3.882 1.623 5.447L2 22l4.73-.1.223.123A9.916 9.916 0 0012 22c5.523 0 10-4.477 10-10S17.523 2 12 2z"/>
                </svg>
                Open WhatsApp Manually
            </a>
            <a href="{{ route('products.index') }}" class="text-xs text-gray-400 hover:text-[#1B1B18] transition hover:underline mt-2">
                Return to Shop Catalog
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Automatically redirect to WhatsApp after 3 seconds
        setTimeout(function() {
            window.location.href = "{{ $whatsappUrl }}";
        }, 3000);
    });
</script>
@endsection
