@extends('layouts.public')

@section('content')

<section class="relative min-h-[85vh] flex items-center">

    {{-- Background Image --}}
    <div class="absolute inset-0">
        <img src="{{ asset('images/hero-bg.jpg') }}"
             alt="Lost and Found"
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#081C2F]/80"></div>
    </div>

    {{-- Content --}}
    <div class="relative z-10 max-w-5xl mx-auto px-6">

        <span class="block text-sm text-gray-300 mb-3">
            Found Something Valuable?
        </span>

        <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
            Someone out there <br>
            is looking for it.
        </h1>

        <p class="text-gray-300 max-w-xl mb-8">
            Be someone’s hero by posting a found item. A few minutes can help
            someone recover what they lost.
        </p>

        <a href="{{ route('items.create') }}"
           class="inline-block border border-gray-300 px-8 py-4 rounded-md
                  hover:bg-white hover:text-black transition">
            Report a lost item
        </a>

    </div>

</section>
{{-- SECOND SECTION --}}
<section class="relative py-24 bg-[#081C2F]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        {{-- LEFT CONTENT --}}
        <div>
            <span class="text-sm text-gray-400 uppercase tracking-wide">
                The Online Avenue to Reunion
            </span>

            <h2 class="mt-4 text-4xl md:text-5xl font-bold leading-tight">
                Lost something?
                <span class="block text-teal-400 mt-2">
                    Find it here...
                </span>
            </h2>

            <p class="mt-6 text-gray-300 max-w-lg">
                Welcome to the new online depository for missing items and people.
                Lostify’s global platform makes it easy to find what — or whoever —
                you’ve lost.
            </p>

            <a href="{{ route('register') }}"
               class="inline-block mt-8 bg-teal-400 text-black px-8 py-4 rounded-full font-semibold
                      hover:bg-teal-300 transition">
                Sign up now, it’s free!
            </a>
        </div>

        {{-- RIGHT ILLUSTRATIONS --}}
        <div class="relative">

            {{-- Top illustration --}}
            <div class="absolute -top-16 left-8 bg-[#A7D4FF] rounded-2xl p-6 shadow-xl">
                <img src="{{ asset('images/hero-illustration.jpg') }}"
                     alt="Search Illustration"
                     class="w-64">
            </div>

            {{-- Bottom illustration --}}
            <div class="ml-32 mt-32 bg-[#B9DCFF] rounded-2xl p-6 shadow-xl">
                <img src="{{ asset('images/hero-illustrationn.jpg') }}"
                     alt="Find Item Illustration"
                     class="w-72">
            </div>

        </div>
    </div>
</section>
{{-- HOW LOSTIFY HELPS --}}
<section class="relative py-28 bg-gradient-to-b from-[#081C2F] to-[#061423]">

    {{-- Section Heading --}}
    <div class="text-center max-w-3xl mx-auto px-6 mb-20">
        <h2 class="text-3xl md:text-4xl font-bold">
            How <span class="text-teal-400">Lostify</span> Helps
        </h2>
        <p class="mt-4 text-gray-400">
            Lostify is your bridge to reuniting lost items with their owners.
            Here’s how we make that easier, safer, and smarter.
        </p>
    </div>

    {{-- Cards --}}
    <div class="max-w-7xl mx-auto px-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-10">

        {{-- Card 1 --}}
        <div class="bg-[#0E1F33] rounded-2xl p-8 text-center hover:translate-y-[-6px] transition">
            <div class="w-12 h-12 mx-auto flex items-center justify-center rounded-full bg-blue-500/20 text-blue-400 mb-5">
                🔍
            </div>
            <h3 class="text-lg font-semibold mb-2">Report a Lost Item</h3>
            <p class="text-sm text-gray-400">
                Share item details like location and description to help others assist in the search.
            </p>
        </div>

        {{-- Card 2 --}}
        <div class="bg-[#0E1F33] rounded-2xl p-8 text-center hover:translate-y-[-6px] transition">
            <div class="w-12 h-12 mx-auto flex items-center justify-center rounded-full bg-green-500/20 text-green-400 mb-5">
                📸
            </div>
            <h3 class="text-lg font-semibold mb-2">Post a Found Item</h3>
            <p class="text-sm text-gray-400">
                Help others by listing found items with photos and recovery details.
            </p>
        </div>

        {{-- Card 3 --}}
        <div class="bg-[#0E1F33] rounded-2xl p-8 text-center hover:translate-y-[-6px] transition">
            <div class="w-12 h-12 mx-auto flex items-center justify-center rounded-full bg-yellow-500/20 text-yellow-400 mb-5">
                🔐
            </div>
            <h3 class="text-lg font-semibold mb-2">Reconnect Securely</h3>
            <p class="text-sm text-gray-400">
                Once verified, Lostify helps both parties arrange returns securely and respectfully.
            </p>
        </div>

        {{-- Card 4 --}}
        <div class="bg-[#0E1F33] rounded-2xl p-8 text-center hover:translate-y-[-6px] transition">
            <div class="w-12 h-12 mx-auto flex items-center justify-center rounded-full bg-indigo-500/20 text-indigo-400 mb-5">
                🔔
            </div>
            <h3 class="text-lg font-semibold mb-2">Real-Time Notifications</h3>
            <p class="text-sm text-gray-400">
                Stay updated when someone posts a matching item or sends a recovery request.
            </p>
        </div>

        {{-- Card 5 --}}
        <div class="bg-[#0E1F33] rounded-2xl p-8 text-center hover:translate-y-[-6px] transition">
            <div class="w-12 h-12 mx-auto flex items-center justify-center rounded-full bg-pink-500/20 text-pink-400 mb-5">
                🛡️
            </div>
            <h3 class="text-lg font-semibold mb-2">Privacy First</h3>
            <p class="text-sm text-gray-400">
                Your data is secure with us. We keep your personal information protected.
            </p>
        </div>

        {{-- Card 6 --}}
        <div class="bg-[#0E1F33] rounded-2xl p-8 text-center hover:translate-y-[-6px] transition">
            <div class="w-12 h-12 mx-auto flex items-center justify-center rounded-full bg-orange-500/20 text-orange-400 mb-5">
                📜
            </div>
            <h3 class="text-lg font-semibold mb-2">Recovery History</h3>
            <p class="text-sm text-gray-400">
                Access your item recovery history anytime to track progress and updates.
            </p>
        </div>

    </div>

    {{-- Bottom Waves --}}
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
        <svg viewBox="0 0 1440 120" class="w-full h-32 fill-[#061423]">
            <path d="M0,64L60,80C120,96,240,128,360,122.7C480,117,600,75,720,64C840,53,960,75,1080,90.7C1200,107,1320,117,1380,122.7L1440,128L1440,0L1380,0C1320,0,1200,0,1080,0C960,0,840,0,720,0C600,0,480,0,360,0C240,0,120,0,60,0L0,0Z"></path>
        </svg>
    </div>

</section>



@endsection
