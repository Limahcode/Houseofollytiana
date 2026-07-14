<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard') - House of Ollytiana</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #F3F4F6; /* Soft light gray for admin panel contrast */
        }
        h1, h2, h3, h4, h5, h6, .font-serif-luxury {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body class="min-h-screen flex bg-gray-50 text-[#1B1B18] antialiased">
    <!-- Sidebar Navigation -->
    <aside class="w-64 bg-[#1B1B18] text-[#FAF9F6]/80 flex flex-col flex-shrink-0 border-r border-[#FAF9F6]/5">
        <!-- Logo Area -->
        <div class="h-20 flex items-center px-6 border-b border-[#FAF9F6]/5">
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-start leading-none group">
                <span class="font-serif-luxury text-lg font-bold tracking-[0.15em] text-[#FAF9F6] uppercase">
                    OLLYTIANA
                </span>
                <span class="text-[8px] tracking-[0.3em] text-[#C5A880] uppercase mt-1 font-medium font-sans">
                    ADMIN PORTAL
                </span>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('admin.dashboard') }}" 
                class="flex items-center px-4 py-3 text-sm font-medium rounded-md transition {{ request()->is('admin') || request()->is('admin/dashboard') ? 'bg-[#C5A880] text-[#1B1B18]' : 'hover:bg-[#FAF9F6]/5 hover:text-white' }}">
                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                </svg>
                Dashboard
            </a>
            
            <a href="{{ route('admin.products.index') }}" 
                class="flex items-center px-4 py-3 text-sm font-medium rounded-md transition {{ request()->is('admin/products') || request()->is('admin/products/*/edit') ? 'bg-[#C5A880] text-[#1B1B18]' : 'hover:bg-[#FAF9F6]/5 hover:text-white' }}">
                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                Manage Products
            </a>

            <a href="{{ route('admin.products.create') }}" 
                class="flex items-center px-4 py-3 text-sm font-medium rounded-md transition {{ request()->is('admin/products/create') ? 'bg-[#C5A880] text-[#1B1B18]' : 'hover:bg-[#FAF9F6]/5 hover:text-white' }}">
                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Upload Dress
            </a>

            <a href="{{ route('admin.orders.index') }}" 
                class="flex items-center px-4 py-3 text-sm font-medium rounded-md transition {{ request()->is('admin/orders') || request()->is('admin/orders/*') ? 'bg-[#C5A880] text-[#1B1B18]' : 'hover:bg-[#FAF9F6]/5 hover:text-white' }}">
                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                Logged Orders
            </a>
        </nav>

        <!-- Sidebar Footer Actions -->
        <div class="p-4 border-t border-[#FAF9F6]/5 space-y-2">
            <a href="{{ route('products.index') }}" target="_blank" class="w-full flex items-center justify-center px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white border border-white/20 hover:border-white transition rounded">
                View Storefront
            </a>
            
            <form action="{{ route('admin.logout') }}" method="POST" onsubmit="return confirm('Are you sure you want to log out?');">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-red-400 hover:text-red-300 hover:bg-red-500/10 transition rounded">
                    Log Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Bar Header -->
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8">
            <h1 class="text-xl font-normal text-[#1B1B18]">@yield('header_title', 'Dashboard')</h1>
            <div class="flex items-center space-x-3">
                <span class="inline-block h-2 w-2 rounded-full bg-[#10B981]"></span>
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Admin Account</span>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-grow p-8 overflow-y-auto">
            <!-- Toast Notifications -->
            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-md shadow-sm mb-6 flex justify-between items-center">
                    <span class="text-sm text-green-800 font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-md shadow-sm mb-6 flex justify-between items-center">
                    <span class="text-sm text-red-800 font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
    @yield('scripts')
</body>
</html>
