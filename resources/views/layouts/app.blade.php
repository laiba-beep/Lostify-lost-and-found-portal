<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Lostify') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
<div class="min-h-screen bg-[#0A1F33] text-gray-100">

    {{-- 🔷 LOSTIFY ADMIN NAVBAR --}}
    <nav class="bg-[#0A2A43] border-b border-[#0E3A5F]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">

                {{-- LEFT --}}
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Lostify Logo"
                         class="h-8 w-auto">

                    <span class="text-white font-semibold text-lg">
                        Admin Dashboard
                    </span>
                </div>

                {{-- RIGHT --}}
                <div class="flex items-center space-x-6">
                    <span class="text-gray-300 text-sm">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="bg-teal-500 hover:bg-teal-600 text-black px-4 py-2 rounded-md text-sm font-medium">
                            Logout
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </nav>

    {{-- PAGE CONTENT --}}
    <main class="pt-8">
        {{ $slot }}
    </main>

</div>
</body>
</html>
