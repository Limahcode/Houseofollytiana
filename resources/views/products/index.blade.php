@extends('layouts.app')

@section('title', 'Shop Premium Ankara Fashion')

@section('content')
<!-- Hero Section -->
<section class="relative bg-[#1B1B18] text-[#FAF9F6] overflow-hidden py-24 md:py-32">
    <!-- Decorative background elements -->
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#C5A880_1px,transparent_1px)] [background-size:24px_24px]"></div>
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-[#C5A880] rounded-full blur-3xl opacity-20"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-[#C5A880] rounded-full blur-3xl opacity-10"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="text-xs uppercase tracking-[0.3em] text-[#C5A880] font-semibold mb-4 inline-block">New Arrival Collection</span>
        <h1 class="text-4xl md:text-6xl font-normal tracking-tight mb-6 max-w-4xl mx-auto leading-tight">
            Unveil Your African Radiance with <span class="italic font-serif-luxury text-transparent bg-clip-text bg-gradient-to-r from-[#BF953F] via-[#FCF6BA] to-[#B38728]">Ankara Luxury</span>
        </h1>
        <p class="text-base md:text-lg text-[#FAF9F6]/75 max-w-2xl mx-auto mb-10 leading-relaxed font-light">
            Indulge in vibrant handcrafted designs tailored to highlight your grace. From statement Ankara gowns to contemporary palazzo sets, style is redefined.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#collection" class="px-8 py-3 bg-[#FAF9F6] text-[#1B1B18] hover:bg-[#FAF9F6]/90 font-medium tracking-wider uppercase text-xs transition duration-300 shadow-lg">
                Explore Collection
            </a>
            <a href="https://wa.me/2348025034999" target="_blank" class="px-8 py-3 border border-[#FAF9F6]/20 hover:border-[#FAF9F6] font-medium tracking-wider uppercase text-xs transition duration-300 flex items-center gap-2">
                Chat With Designer
            </a>
        </div>
    </div>
</section>

<!-- Filter & Search Bar Section -->
<section id="collection" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white p-6 border border-[#1b1b18]/5 shadow-sm rounded-lg flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <!-- Search -->
        <form action="{{ route('products.index') }}" method="GET" class="w-full lg:max-w-md flex gap-2">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif
            <div class="relative flex-grow">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search gowns, two-pieces, Adire..." 
                    class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                @if(request('search'))
                    <a href="{{ route('products.index', request()->except('search')) }}" class="absolute right-3 top-3 text-xs text-gray-400 hover:text-[#1B1B18]">Clear</a>
                @endif
            </div>
            <button type="submit" class="px-5 py-2.5 bg-[#1B1B18] text-[#FAF9F6] hover:bg-[#1B1B18]/90 text-sm font-medium transition duration-300">
                Search
            </button>
        </form>

        <!-- Filters & Sorting -->
        <div class="flex flex-wrap items-center gap-4">
            <!-- Sort dropdown -->
            <div class="flex items-center gap-2">
                <label for="sort" class="text-xs uppercase tracking-wider text-gray-500 font-medium">Sort By:</label>
                <select id="sort" onchange="location = this.value;" class="bg-[#FAF9F6] border border-[#1b1b18]/10 rounded px-3 py-2 text-xs text-[#1B1B18] focus:outline-none focus:border-[#C5A880] transition">
                    <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'latest'])) }}" {{ request('sort') == 'latest' || !request('sort') ? 'selected' : '' }}>Newest first</option>
                    <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price_asc'])) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price_desc'])) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Category Filters Navigation -->
    <div class="mt-8 border-b border-[#1b1b18]/5 overflow-x-auto whitespace-nowrap scrollbar-none py-1">
        <div class="flex space-x-8">
            <a href="{{ route('products.index', request()->only('search', 'sort')) }}" 
                class="pb-4 text-xs uppercase tracking-widest font-semibold border-b-2 transition duration-300 {{ !request('category') || request('category') === 'all' ? 'border-[#1B1B18] text-[#1B1B18]' : 'border-transparent text-gray-400 hover:text-[#1B1B18]' }}">
                All Products
            </a>
            @foreach($categories as $slug => $name)
                <a href="{{ route('products.index', array_merge(request()->only('search', 'sort'), ['category' => $slug])) }}" 
                    class="pb-4 text-xs uppercase tracking-widest font-semibold border-b-2 transition duration-300 {{ request('category') === $slug ? 'border-[#1B1B18] text-[#1B1B18]' : 'border-transparent text-gray-400 hover:text-[#1B1B18]' }}">
                    {{ $name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Product Grid -->
    @if($products->isEmpty())
        <div class="text-center py-20 bg-white border border-[#1b1b18]/5 mt-10 rounded-lg">
            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">No items found</h3>
            <p class="mt-2 text-sm text-gray-500">Try modifying your category filters or search queries.</p>
            <a href="{{ route('products.index') }}" class="mt-6 inline-block px-6 py-2 bg-[#1B1B18] text-[#FAF9F6] text-xs font-semibold uppercase tracking-wider hover:bg-[#1B1B18]/90 transition">
                Reset All Filters
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-y-10 gap-x-8 mt-10">
            @foreach($products as $product)
                <div class="group flex flex-col relative bg-white border border-[#1b1b18]/5 rounded-lg overflow-hidden transition-all duration-300 hover:shadow-md hover:border-[#1b1b18]/10">
                    <!-- Image Area -->
                    <div class="aspect-[4/5] bg-white overflow-hidden relative border-b border-[#1b1b18]/5">
                        <img src="{{ asset($product->images[0]) }}" alt="{{ $product->name }}" 
                            class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-700 ease-out">
                        
                        <!-- Sale Badge -->
                        @if($product->has_discount)
                            <span class="absolute top-4 left-4 bg-[#EF4444] text-[#FAF9F6] text-[10px] font-bold uppercase tracking-wider px-2.5 py-1">
                                Sale -{{ $product->discount_percentage }}%
                            </span>
                        @endif
                    </div>

                    <!-- Details Area -->
                    <div class="p-6 flex-grow flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] uppercase tracking-widest text-[#C5A880] font-semibold mb-1.5 block">
                                {{ Str::title(str_replace('-', ' ', $product->category)) }}
                            </span>
                            <h3 class="text-lg font-normal text-[#1B1B18] leading-snug group-hover:text-[#C5A880] transition duration-200">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            
                            <!-- Price Block -->
                            <div class="mt-3 flex items-baseline gap-2">
                                @if($product->has_discount)
                                    <span class="text-lg font-semibold text-[#EF4444]">
                                        ₦{{ number_format($product->sale_price, 2) }}
                                    </span>
                                    <span class="text-sm text-gray-400 line-through">
                                        ₦{{ number_format($product->price, 2) }}
                                    </span>
                                @else
                                    <span class="text-lg font-semibold text-[#1B1B18]">
                                        ₦{{ number_format($product->price, 2) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-[#1b1b18]/5">
                            <a href="{{ route('products.show', $product->slug) }}" 
                                class="w-full inline-block text-center py-2.5 bg-[#1B1B18] hover:bg-[#1B1B18]/90 text-[#FAF9F6] text-xs font-semibold uppercase tracking-widest transition duration-300">
                                View Product Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
