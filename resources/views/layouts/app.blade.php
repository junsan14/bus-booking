<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Bus Booking Rwanda') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gradient-to-br from-gray-50 to-gray-200 text-gray-800">

<div class="min-h-screen flex flex-col">

    <!-- Top Navigation -->
    <header class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo -->
            <a href="/" class="text-xl font-bold tracking-tight text-gray-900">
                🚌 Bus Booking
            </a>

            <!-- Right Menu -->
            <nav class="flex items-center gap-6 text-sm font-medium">
                <a href="/" class="hover:text-black transition">Search</a>

                @auth

                    <a href="{{ route('my.bookings') }}" class="hover:text-black transition">My Bookings</a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-red-600 hover:text-red-800 transition">
                            Logout
                        </button>
                    </form>
                    @if(auth()->user()->role === 'company')
                        <a href="{{ route('company.buses.index') }}" class="hover:text-black transition">Company Buses</a>
                        <a href="{{ route('company.trips.index') }}" class="hover:text-black transition">Company Trips</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hover:text-black transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                        Register
                    </a>
                @endauth
                
                
            </nav>

        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-1">
        <div class="max-w-6xl mx-auto px-6 py-10">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t py-6 text-center text-sm text-gray-500">
        © {{ date('Y') }} Bus Booking Rwanda. All rights reserved.
    </footer>

</div>

</body>
</html>
