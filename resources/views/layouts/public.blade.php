<!DOCTYPE html>
<html lang="en" class="dark">
<head>    


    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Lostify') }}</title>
     

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#081C2F] text-gray-100">

    {{-- NAVBAR --}}
    @include('public.partials.navbar')

    {{-- PAGE CONTENT --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

     {{-- FOOTER --}}
    <footer class="bg-[#1F1B18] text-gray-300 pt-16 pb-6">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-8">

            <div>
                <h4 class="font-semibold mb-4">About us</h4>
                <p class="text-sm text-gray-400">
                    Welcome to the new online depository for missing items and people.
                </p>
            </div>

            <div>
                <h4 class="font-semibold mb-4">Legal</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>Terms of use</li>
                    <li>Privacy policy</li>
                    <li>Cookie policy</li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="/">Home</a></li>
                    <li><a href="/items">Lost & Found Items</a></li>
                    <li>Safety Tips</li>
                    <li>About Us</li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold mb-4">Quick Contact</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>📍 Lahore, Pakistan</li>
                    <li>📞 +880 1234 567890</li>
                    <li>✉️ info@lostify.com</li>
                </ul>
            </div>

        </div>

        <div class="mt-12 text-center text-sm text-gray-500 border-t border-gray-700 pt-6">
            © {{ date('Y') }} Lostify. All rights reserved.
        </div>
    </footer>

</body>
</html>
