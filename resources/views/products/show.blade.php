@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="flex text-xs uppercase tracking-wider text-gray-500 mb-8 gap-2">
        <a href="{{ route('products.index') }}" class="hover:text-[#1B1B18] transition">Shop</a>
        <span>/</span>
        <a href="{{ route('products.index') }}?category={{ $product->category }}" class="hover:text-[#1B1B18] transition">
            {{ Str::title(str_replace('-', ' ', $product->category)) }}
        </a>
        <span>/</span>
        <span class="text-[#1B1B18] font-semibold">{{ $product->name }}</span>
    </nav>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 bg-white p-6 sm:p-10 border border-[#1b1b18]/5 rounded-lg shadow-sm">
        <!-- Images Column -->
        <div class="lg:col-span-6 flex flex-col gap-4">
            <div class="aspect-[4/5] bg-white rounded-lg overflow-hidden border border-[#1b1b18]/5 relative">
                <img id="main-image" src="{{ asset($product->images[0]) }}" alt="{{ $product->name }}" 
                    class="w-full h-full object-contain transition duration-500">
                @if($product->has_discount)
                    <span class="absolute top-4 left-4 bg-[#EF4444] text-[#FAF9F6] text-[10px] font-bold uppercase tracking-wider px-2.5 py-1">
                        Sale -{{ $product->discount_percentage }}%
                    </span>
                @endif
            </div>
            
            <!-- Multiple image thumbnails list if any -->
            @if(count($product->images) > 1)
                <div class="flex gap-2">
                    @foreach($product->images as $index => $img)
                        <button onclick="document.getElementById('main-image').src = '{{ asset($img) }}'" 
                            class="w-20 h-20 border border-[#1b1b18]/10 hover:border-[#1B1B18] rounded overflow-hidden transition bg-white">
                            <img src="{{ asset($img) }}" alt="" class="w-full h-full object-contain">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Info Column -->
        <div class="lg:col-span-6 flex flex-col justify-between">
            <div>
                <span class="text-xs uppercase tracking-widest text-[#C5A880] font-semibold mb-2 block">
                    {{ Str::title(str_replace('-', ' ', $product->category)) }}
                </span>
                <h1 class="text-3xl sm:text-4xl font-normal text-[#1B1B18] mb-4 leading-tight">
                    {{ $product->name }}
                </h1>

                <!-- Price Block -->
                <div class="flex items-baseline gap-3 mb-6">
                    @if($product->has_discount)
                        <span class="text-2xl font-bold text-[#EF4444]">
                            ₦{{ number_format($product->sale_price, 2) }}
                        </span>
                        <span class="text-base text-gray-400 line-through">
                            ₦{{ number_format($product->price, 2) }}
                        </span>
                    @else
                        <span class="text-2xl font-bold text-[#1B1B18]">
                            ₦{{ number_format($product->price, 2) }}
                        </span>
                    @endif
                </div>

                <div class="border-t border-b border-[#1b1b18]/5 py-6 mb-6">
                    <h3 class="text-xs uppercase tracking-widest font-semibold text-gray-500 mb-2">Description</h3>
                    <p class="text-sm text-gray-600 leading-relaxed font-light">
                        {{ $product->description }}
                    </p>
                </div>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <!-- Sizes Selector -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xs uppercase tracking-widest font-semibold text-gray-500">Select Size</h3>
                            <button type="button" onclick="document.getElementById('size-modal').classList.remove('hidden')" class="text-xs text-[#C5A880] hover:underline">
                                Size Guide
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                            @foreach($product->sizes as $size)
                                <label class="cursor-pointer border border-[#1b1b18]/10 hover:border-[#1B1B18] rounded flex items-center justify-center p-3 text-sm font-semibold select-none transition-all duration-200 peer-checked:bg-[#1B1B18] has-[:checked]:bg-[#1B1B18] has-[:checked]:text-[#FAF9F6] has-[:checked]:border-[#1B1B18]">
                                    <input type="radio" name="size" value="{{ $size }}" class="sr-only" required {{ $loop->first ? 'checked' : '' }}>
                                    <span>{{ $size }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-[11px] text-gray-400 mt-2 italic">
                            * Custom size orders: Our designer will reach out on WhatsApp to request your custom bust, waist, hips, and length details at no extra charge.
                        </p>
                    </div>

                    <!-- Quantity Selector -->
                    <div class="mb-8">
                        <h3 class="text-xs uppercase tracking-widest font-semibold text-gray-500 mb-3">Quantity</h3>
                        <div class="flex items-center w-32 border border-[#1b1b18]/10 rounded bg-[#FAF9F6]">
                            <button type="button" onclick="var q = document.getElementById('quantity'); if(q.value > 1) q.value--;" 
                                class="px-3 py-2 text-gray-600 hover:text-[#1B1B18] font-bold text-lg focus:outline-none">-</button>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" 
                                class="w-full text-center bg-transparent border-0 focus:ring-0 text-sm font-medium text-[#1B1B18]">
                            <button type="button" onclick="var q = document.getElementById('quantity'); q.value++;" 
                                class="px-3 py-2 text-gray-600 hover:text-[#1B1B18] font-bold text-lg focus:outline-none">+</button>
                        </div>
                    </div>

                    <!-- Cart CTA -->
                    @if($product->in_stock)
                        <button type="submit" class="w-full py-4 bg-[#1B1B18] hover:bg-[#1B1B18]/90 text-[#FAF9F6] text-xs font-semibold uppercase tracking-widest transition duration-300 rounded shadow-md flex items-center justify-center gap-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Add To Shopping Bag
                        </button>
                    @else
                        <button type="button" disabled class="w-full py-4 bg-gray-200 text-gray-400 text-xs font-semibold uppercase tracking-widest cursor-not-allowed rounded">
                            Sold Out
                        </button>
                    @endif
                </form>
            </div>

            <!-- Features Trust Block -->
            <div class="mt-8 grid grid-cols-3 gap-4 border-t border-[#1b1b18]/5 pt-6 text-center text-[10px] uppercase tracking-wider text-gray-400 font-semibold">
                <div class="flex flex-col items-center gap-1.5">
                    <svg class="h-5 w-5 text-[#C5A880]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Secure DB Order</span>
                </div>
                <div class="flex flex-col items-center gap-1.5">
                    <svg class="h-5 w-5 text-[#C5A880]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span>WhatsApp Checkout</span>
                </div>
                <div class="flex flex-col items-center gap-1.5">
                    <svg class="h-5 w-5 text-[#C5A880]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <span>Handmade Premium</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if(!$relatedProducts->isEmpty())
        <div class="mt-20">
            <h2 class="text-2xl font-normal text-[#1B1B18] mb-8 relative after:content-[''] after:block after:h-0.5 after:w-12 after:bg-[#C5A880] after:mt-2">
                You May Also Like
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <div class="group flex flex-col bg-white border border-[#1b1b18]/5 rounded-lg overflow-hidden transition-all duration-300 hover:shadow-sm">
                        <div class="aspect-[4/5] bg-gray-100 overflow-hidden relative">
                            <img src="{{ asset($related->images[0]) }}" alt="{{ $related->name }}" 
                                class="w-full h-full object-cover object-center group-hover:scale-102 transition duration-500">
                        </div>
                        <div class="p-4 flex-grow flex flex-col justify-between">
                            <div>
                                <span class="text-[9px] uppercase tracking-widest text-[#C5A880] font-semibold mb-1 block">
                                    {{ Str::title(str_replace('-', ' ', $related->category)) }}
                                </span>
                                <h4 class="text-sm font-normal text-[#1B1B18] hover:text-[#C5A880] transition">
                                    <a href="{{ route('products.show', $related->slug) }}">
                                        {{ $related->name }}
                                    </a>
                                </h4>
                                <div class="mt-1 flex items-baseline gap-2">
                                    @if($related->has_discount)
                                        <span class="text-sm font-semibold text-[#EF4444]">
                                            ₦{{ number_format($related->sale_price, 2) }}
                                        </span>
                                        <span class="text-xs text-gray-400 line-through">
                                            ₦{{ number_format($related->price, 2) }}
                                        </span>
                                    @else
                                        <span class="text-sm font-semibold text-[#1B1B18]">
                                            ₦{{ number_format($related->price, 2) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- Size Modal -->
<div id="size-modal" class="hidden fixed inset-0 z-50 bg-[#1B1B18]/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white max-w-lg w-full p-8 rounded-lg shadow-xl relative max-h-[90vh] overflow-y-auto">
        <button onclick="document.getElementById('size-modal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-[#1B1B18] focus:outline-none">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <h2 class="text-2xl font-normal text-[#1B1B18] mb-6">House of Ollytiana Size Guide</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-[#1b1b18]/10 text-gray-500 uppercase tracking-widest">
                        <th class="py-3 px-2 font-semibold">Size</th>
                        <th class="py-3 px-2 font-semibold">Bust (in)</th>
                        <th class="py-3 px-2 font-semibold">Waist (in)</th>
                        <th class="py-3 px-2 font-semibold">Hips (in)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1b1b18]/5 text-sm text-[#1B1B18]">
                    <tr>
                        <td class="py-3 px-2 font-semibold">S</td>
                        <td class="py-3 px-2">34 - 35</td>
                        <td class="py-3 px-2">26 - 27</td>
                        <td class="py-3 px-2">36 - 37</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-2 font-semibold">M</td>
                        <td class="py-3 px-2">36 - 37</td>
                        <td class="py-3 px-2">28 - 29</td>
                        <td class="py-3 px-2">38 - 39</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-2 font-semibold">L</td>
                        <td class="py-3 px-2">38 - 40</td>
                        <td class="py-3 px-2">30 - 32</td>
                        <td class="py-3 px-2">40 - 42</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-2 font-semibold">XL</td>
                        <td class="py-3 px-2">42 - 44</td>
                        <td class="py-3 px-2">34 - 36</td>
                        <td class="py-3 px-2">44 - 46</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-2 font-semibold">XXL</td>
                        <td class="py-3 px-2">46 - 48</td>
                        <td class="py-3 px-2">38 - 40</td>
                        <td class="py-3 px-2">48 - 50</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-2 font-semibold">Custom</td>
                        <td class="py-3 px-2 colspan-3 italic text-gray-500">Provide measurements on WhatsApp</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-6 p-4 bg-[#FAF9F6] border border-[#1b1b18]/5 rounded text-xs text-gray-500 leading-relaxed">
            <p class="font-semibold text-[#1B1B18] mb-1">Fitting Tip:</p>
            If you're between sizes, we recommend selecting **Custom** and supplying your exact measurements to ensure the perfect couture fit.
        </div>
    </div>
</div>
@endsection
