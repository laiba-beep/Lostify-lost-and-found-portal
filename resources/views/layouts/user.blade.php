<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard | Lostify</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-[#071A2C] text-white">

    {{-- USER NAVBAR --}}
    <nav class="bg-[#0A2A43] px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" class="h-8">
            <span class="font-semibold text-lg"></span>
        </div>

        <div class="flex items-center gap-6">
            <a href="{{ route('user.dashboard') }}" class="hover:text-teal-400">
                My Dashboard
            </a>
            <a href="{{ route('items.create') }}" class="hover:text-teal-400">
                Report Item
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-teal-500 px-4 py-2 rounded text-black">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="p-8">
        @yield('content')
    </main>

</body>
</html>
