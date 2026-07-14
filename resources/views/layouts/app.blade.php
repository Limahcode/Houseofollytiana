<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'House of Ollytiana') - Luxury Ankara Fashion Boutique</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Inline styles to apply premium fonts and minor overrides -->
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #FAF9F6; /* Soft Alabaster Cream */
        }
        h1, h2, h3, h4, h5, h6, .font-serif-luxury {
            font-family: 'Playfair Display', serif;
        }
        .luxury-gold-gradient {
            background: linear-gradient(135deg, #BF953F 0%, #FCF6BA 25%, #B38728 50%, #FBF5B7 75%, #AA771C 100%);
        }
    </style>
    @yield('styles')
</head>
<body class="min-h-screen flex flex-col text-[#1B1B18] antialiased">
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-[#FAF9F6]/90 backdrop-blur-md border-b border-[#1b1b18]/5 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('products.index') }}" class="flex flex-col items-start leading-none group">
                        <span class="font-serif-luxury text-xl sm:text-2xl font-bold tracking-[0.2em] text-[#1B1B18] uppercase group-hover:text-[#C5A880] transition duration-300">
                            OLLYTIANA
                        </span>
                        <span class="text-[9px] sm:text-[10px] tracking-[0.4em] text-[#C5A880] uppercase mt-1 font-medium font-sans">
                            HOUSE OF FASHION
                        </span>
                    </a>
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex space-x-10">
                    <a href="{{ route('products.index') }}" class="text-sm font-medium tracking-wider text-[#1B1B18] hover:text-[#C5A880] uppercase transition duration-200">Shop Catalog</a>
                    <a href="{{ route('products.index') }}?category=ankara-gowns" class="text-sm font-medium tracking-wider text-[#1B1B18] hover:text-[#C5A880] uppercase transition duration-200">Ankara Gowns</a>
                    <a href="{{ route('products.index') }}?category=two-pieces" class="text-sm font-medium tracking-wider text-[#1B1B18] hover:text-[#C5A880] uppercase transition duration-200">Two-Piece</a>
                    <a href="{{ route('products.index') }}?category=palazzo-sets" class="text-sm font-medium tracking-wider text-[#1B1B18] hover:text-[#C5A880] uppercase transition duration-200">Palazzo</a>
                </nav>

                <!-- Cart Button -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="relative group p-2 border border-[#1b1b18]/10 hover:border-[#1B1B18] rounded-full transition duration-300">
                        <svg class="h-5 w-5 text-[#1B1B18] group-hover:text-[#C5A880] transition duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        @php
                            $cartItemCount = array_sum(array_column(session()->get('cart', []), 'quantity'));
                        @endphp
                        @if ($cartItemCount > 0)
                            <span class="absolute -top-1 -right-1 bg-[#1B1B18] text-[#FAF9F6] text-[10px] font-bold h-5 w-5 rounded-full flex items-center justify-center border border-[#FAF9F6]">
                                {{ $cartItemCount }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="bg-[#EFF6FF] border-l-4 border-[#3B82F6] p-4 rounded-r-md shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-[#3B82F6]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-[#1E3A8A]">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="bg-[#FEF2F2] border-l-4 border-[#EF4444] p-4 rounded-r-md shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-[#EF4444]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-[#7F1D1D]">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#1B1B18] text-[#FAF9F6]/80 pt-16 pb-8 border-t border-[#FAF9F6]/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <a href="{{ route('products.index') }}" class="flex flex-col items-start leading-none group mb-4">
                        <span class="font-serif-luxury text-2xl sm:text-3xl font-bold tracking-[0.2em] text-[#FAF9F6] uppercase group-hover:text-[#C5A880] transition duration-300">
                            OLLYTIANA
                        </span>
                        <span class="text-[10px] sm:text-[11px] tracking-[0.4em] text-[#C5A880] uppercase mt-1.5 font-medium font-sans">
                            HOUSE OF FASHION
                        </span>
                    </a>
                    <p class="text-sm text-[#FAF9F6]/60 leading-relaxed max-w-sm mt-4">
                        Premium fashion house specializing in vibrant Ankara gowns, contemporary two-piece outfits, elegant palazzo sets, and bespoke dresses tailored for the modern African woman.
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-bold tracking-widest uppercase text-[#FAF9F6] mb-4">Product Categories</h4>
                    <ul class="space-y-2 text-sm text-[#FAF9F6]/60">
                        <li><a href="{{ route('products.index') }}?category=ankara-gowns" class="hover:text-[#C5A880] transition">Ankara Gowns</a></li>
                        <li><a href="{{ route('products.index') }}?category=two-pieces" class="hover:text-[#C5A880] transition">Two-Piece Outfits</a></li>
                        <li><a href="{{ route('products.index') }}?category=palazzo-sets" class="hover:text-[#C5A880] transition">Palazzo Sets</a></li>
                        <li><a href="{{ route('products.index') }}?category=dresses" class="hover:text-[#C5A880] transition">Dresses & Jumpsuits</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold tracking-widest uppercase text-[#FAF9F6] mb-4">Our Store</h4>
                    <ul class="space-y-2 text-sm text-[#FAF9F6]/60">
                        <li>Standard Delivery: Alimosho & Lagos Wide</li>
                        <li>Payment: Manual Transfer on WhatsApp Confirmation</li>
                        <li>Support: 24/7 via WhatsApp chat</li>
                        <li class="mt-4 flex items-center">
                            <span class="inline-block h-2 w-2 rounded-full bg-[#10B981] mr-2"></span>
                            <span class="text-xs text-[#FAF9F6]/50">WhatsApp Checkout Active</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-[#FAF9F6]/10 pt-8 text-center text-xs text-[#FAF9F6]/40">
                <p>&copy; {{ date('Y') }} House of Ollytiana Clothing. All rights reserved. Elegant Afrocentric Fashion.</p>
            </div>
        </div>
    </footer>
    @yield('scripts')
</body>
</html>
