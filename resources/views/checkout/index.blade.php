@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-normal text-[#1B1B18] mb-10 relative after:content-[''] after:block after:h-0.5 after:w-16 after:bg-[#C5A880] after:mt-2">
        Shipping & Checkout
    </h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <!-- Billing Details Form -->
        <div class="lg:col-span-8 bg-white border border-[#1b1b18]/5 p-6 sm:p-8 rounded-lg shadow-sm">
            <h2 class="text-lg font-normal text-[#1B1B18] mb-6 pb-2 border-b border-[#1b1b18]/5">Contact & Delivery Information</h2>

            <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div class="sm:col-span-2">
                        <label for="customer_name" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Full Name *</label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required 
                            class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                        @error('customer_name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="customer_email" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Email Address *</label>
                        <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email') }}" required 
                            class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                        @error('customer_email')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label for="customer_phone" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">WhatsApp Phone Number *</label>
                        <input type="tel" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="e.g. 08025034999" required 
                            class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                        @error('customer_phone')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Shipping Address -->
                    <div class="sm:col-span-2">
                        <label for="shipping_address" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Shipping Street Address *</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" required placeholder="Apartment, suite, unit, building, street address" 
                            class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- City -->
                    <div>
                        <label for="city" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">City / Town *</label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}" placeholder="e.g. Alimosho, Ikeja" required 
                            class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                        @error('city')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- State -->
                    <div>
                        <label for="state" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">State *</label>
                        <input type="text" id="state" name="state" value="{{ old('state', 'Lagos State') }}" required 
                            class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                        @error('state')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Postal Code -->
                    <div>
                        <label for="postal_code" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Postal Code (Optional)</label>
                        <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}" 
                            class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                        @error('postal_code')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Order Notes -->
                    <div class="sm:col-span-2">
                        <label for="notes" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Order Notes / Custom Measurements (Optional)</label>
                        <textarea id="notes" name="notes" rows="4" placeholder="If you chose Custom size, specify bust, waist, hips, and length here, or write any delivery instructions." 
                            class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </form>
        </div>

        <!-- Order Summary & Checkout Action -->
        <div class="lg:col-span-4 bg-white border border-[#1b1b18]/5 p-6 rounded-lg shadow-sm">
            <h2 class="text-lg font-normal text-[#1B1B18] pb-4 border-b border-[#1b1b18]/10 mb-6">Order Summary</h2>

            <!-- Items Review -->
            <div class="max-h-60 overflow-y-auto mb-6 divide-y divide-[#1b1b18]/5 pr-1">
                @foreach($cart as $item)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="max-w-[70%]">
                            <p class="font-medium text-[#1B1B18] truncate">{{ $item['name'] }}</p>
                            <p class="text-gray-400 mt-0.5">Size: {{ $item['size'] }} &times; {{ $item['quantity'] }}</p>
                        </div>
                        <div class="font-semibold text-[#1B1B18]">
                            ₦{{ number_format($item['price'] * $item['quantity'], 2) }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Price Calculations -->
            <div class="space-y-4 text-sm mb-6 border-t border-[#1b1b18]/5 pt-4">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-semibold text-[#1B1B18]">₦{{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Shipping Fee</span>
                    <span class="font-semibold text-[#1B1B18]">₦{{ number_format($shippingFee, 2) }}</span>
                </div>
                <p class="text-[10px] text-gray-400 -mt-2 italic">Standard flat rate around Alimosho local government is ₦3,000</p>
                <div class="border-t border-[#1b1b18]/5 pt-4 flex justify-between text-base font-bold text-[#1B1B18]">
                    <span>Total Estimate</span>
                    <span>₦{{ number_format($total, 2) }}</span>
                </div>
            </div>

            <!-- Notice & Action Button -->
            <div class="p-4 bg-[#FAF9F6] border border-[#1b1b18]/5 rounded text-xs text-gray-500 mb-6 leading-relaxed">
                <p class="font-semibold text-[#1B1B18] mb-1.5 flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-[#C5A880]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    WhatsApp Checkout Model
                </p>
                Your order is securely saved in our database first. Once you click "Confirm & Order via WhatsApp" below, you will be redirected to WhatsApp to confirm size measurements, delivery fee details, and receive final payment instructions.
            </div>

            <button type="submit" form="checkout-form" 
                class="w-full py-4 bg-[#1B1B18] hover:bg-[#1B1B18]/90 text-[#FAF9F6] text-xs font-semibold uppercase tracking-widest transition rounded shadow-md flex items-center justify-center gap-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                Confirm & Order via WhatsApp
            </button>
        </div>
    </div>
</div>
@endsection
