<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Lostify</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-[#071A2C] text-white">

    {{-- ADMIN NAVBAR --}}
    <nav class="bg-[#0A2A43] px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" class="h-8">
            <span class="font-semibold text-lg">Lostify</span>
            <span class="ml-4 text-sm text-teal-400">Admin Dashboard</span>
        </div>

        <div class="flex items-center gap-4">
            <span>{{ auth()->user()->name }}</span>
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
