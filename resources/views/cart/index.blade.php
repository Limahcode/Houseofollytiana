@extends('layouts.app')

@section('title', 'Your Shopping Bag')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-normal text-[#1B1B18] mb-10 relative after:content-[''] after:block after:h-0.5 after:w-16 after:bg-[#C5A880] after:mt-2">
        Shopping Bag
    </h1>

    @if(empty($cart))
        <div class="text-center py-20 bg-white border border-[#1b1b18]/5 rounded-lg shadow-sm">
            <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <h2 class="mt-4 text-xl font-medium text-gray-900">Your bag is empty</h2>
            <p class="mt-2 text-sm text-gray-500 max-w-sm mx-auto">Fill it with our premium handcrafted Ankara designs to style your day.</p>
            <a href="{{ route('products.index') }}" class="mt-8 inline-block px-8 py-3 bg-[#1B1B18] hover:bg-[#1B1B18]/90 text-[#FAF9F6] text-xs font-semibold uppercase tracking-widest transition">
                Shop Our Collection
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Items Column -->
            <div class="lg:col-span-8 bg-white border border-[#1b1b18]/5 rounded-lg shadow-sm overflow-hidden">
                <div class="divide-y divide-[#1b1b18]/5">
                    @foreach($cart as $key => $item)
                        <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center gap-6">
                            <!-- Thumbnail -->
                            <div class="w-24 h-30 bg-gray-50 rounded overflow-hidden flex-shrink-0 border border-[#1b1b18]/5">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                            </div>

                            <!-- Details -->
                            <div class="flex-grow">
                                <h3 class="text-base font-normal text-[#1B1B18]">
                                    <a href="{{ route('products.show', $item['slug']) }}" class="hover:text-[#C5A880] transition">
                                        {{ $item['name'] }}
                                    </a>
                                </h3>
                                <p class="text-xs text-gray-500 mt-1">Size: <span class="font-semibold text-[#1B1B18]">{{ $item['size'] }}</span></p>
                                
                                <div class="mt-4 flex items-center justify-between sm:justify-start sm:gap-12">
                                    <!-- Price -->
                                    <div class="text-sm font-semibold text-[#1B1B18]">
                                        ₦{{ number_format($item['price'], 2) }}
                                    </div>

                                    <!-- Quantity Selector -->
                                    <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-[#1b1b18]/10 rounded bg-[#FAF9F6]">
                                        @csrf
                                        <input type="hidden" name="cart_key" value="{{ $key }}">
                                        
                                        <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" 
                                            class="px-2 py-1.5 text-gray-500 hover:text-[#1B1B18] font-bold text-sm focus:outline-none">-</button>
                                        
                                        <input type="text" readonly value="{{ $item['quantity'] }}" 
                                            class="w-8 text-center bg-transparent border-0 focus:ring-0 text-xs font-semibold text-[#1B1B18] p-0">
                                        
                                        <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" 
                                            class="px-2 py-1.5 text-gray-500 hover:text-[#1B1B18] font-bold text-sm focus:outline-none">+</button>
                                    </form>
                                </div>
                            </div>

                            <!-- Subtotal & Remove -->
                            <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center w-full sm:w-auto gap-4 self-stretch sm:self-center border-t sm:border-t-0 pt-4 sm:pt-0 border-[#1b1b18]/5">
                                <div class="text-base font-bold text-[#1B1B18]">
                                    ₦{{ number_format($item['price'] * $item['quantity'], 2) }}
                                </div>
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="cart_key" value="{{ $key }}">
                                    <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium hover:underline flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Summary Column -->
            <div class="lg:col-span-4 bg-white border border-[#1b1b18]/5 p-6 rounded-lg shadow-sm">
                <h2 class="text-lg font-normal text-[#1B1B18] pb-4 border-b border-[#1b1b18]/10 mb-6">Bag Summary</h2>
                
                <div class="space-y-4 text-sm mb-6">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-semibold text-[#1B1B18]">₦{{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Shipping Fee</span>
                        <span class="font-semibold text-[#1B1B18]">₦{{ number_format($shippingFee, 2) }}</span>
                    </div>
                    <p class="text-[10px] text-gray-400 -mt-2 italic">Standard delivery for Lagos (Alimosho / Mainland / Island)</p>
                    <div class="border-t border-[#1b1b18]/5 pt-4 flex justify-between text-base font-bold text-[#1B1B18]">
                        <span>Total Estimate</span>
                        <span>₦{{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" 
                    class="w-full inline-block text-center py-4 bg-[#1B1B18] hover:bg-[#1B1B18]/90 text-[#FAF9F6] text-xs font-semibold uppercase tracking-widest transition rounded shadow-md">
                    Proceed To Checkout
                </a>

                <div class="mt-6 flex items-center justify-center gap-2 text-xs text-gray-400 font-medium border-t border-[#1b1b18]/5 pt-4">
                    <svg class="h-4 w-4 text-[#C5A880]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span>Finalize order securely via WhatsApp</span>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
