<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - House of Ollytiana</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #FAF9F6; /* Alabaster Cream */
        }
        h1, h2, h3, h4, h5, h6, .font-serif-luxury {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 text-[#1B1B18] antialiased">
    <div class="max-w-md w-full bg-white border border-[#1b1b18]/5 p-8 sm:p-10 rounded-lg shadow-md">
        <!-- Logo Header -->
        <div class="text-center mb-8 flex flex-col items-center justify-center">
            <span class="font-serif-luxury text-3xl font-bold tracking-[0.2em] text-[#1B1B18] uppercase">
                OLLYTIANA
            </span>
            <span class="text-[10px] tracking-[0.4em] text-[#C5A880] uppercase mt-2 font-medium font-sans">
                ADMIN ACCESS PORTAL
            </span>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-3 rounded mb-6 text-xs text-green-800 font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 p-3 rounded mb-6 text-xs text-red-800 font-medium">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@houseofollytiana.com"
                    class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                @error('email')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••"
                    class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#1b1b18]/10 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                @error('password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <button type="submit" 
                class="w-full py-3.5 bg-[#1B1B18] hover:bg-[#1B1B18]/90 text-[#FAF9F6] text-xs font-semibold uppercase tracking-widest transition duration-300 rounded shadow-md">
                Sign In To Admin Panel
            </button>
        </form>

        <!-- Back Link -->
        <div class="text-center mt-8 pt-4 border-t border-gray-100">
            <a href="{{ route('products.index') }}" class="text-xs text-gray-400 hover:text-[#1B1B18] hover:underline transition font-medium">
                &larr; Back to Public Shop
            </a>
        </div>
    </div>
</body>
</html>
