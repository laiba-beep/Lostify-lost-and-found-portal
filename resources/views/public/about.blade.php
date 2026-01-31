@extends('layouts.public')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-16">

    {{-- Heading --}}
    <div class="text-center mb-16">
        <h1 class="text-3xl font-bold text-white mb-3">About Us</h1>
        <p class="text-gray-400">
            We’re more than a tool — we’re a community committed to doing the right thing.
        </p>
    </div>

    {{-- Content --}}
    <div class="grid md:grid-cols-2 gap-14 items-center">

        {{-- Illustration --}}
        <div class="flex justify-center">
            <img src="{{ asset('images/about-illustration.png') }}"
                 alt="About Lostify"
                 class="max-w-md w-full">
        </div>

        {{-- Cards --}}
        <div class="space-y-6">

            <div class="bg-gray-800 p-6 rounded-lg border-l-4 border-teal-400">
                <h3 class="text-teal-400 font-semibold mb-2">Our Mission</h3>
                <p class="text-gray-300 text-sm">
                    Lostify helps people reunite with their lost belongings through community-powered reporting and searching.
                </p>
            </div>

            <div class="bg-gray-800 p-6 rounded-lg border-l-4 border-teal-400">
                <h3 class="text-teal-400 font-semibold mb-2">How It Works</h3>
                <p class="text-gray-300 text-sm">
                    Users report lost or found items, browse approved listings, and connect securely to return items.
                </p>
            </div>

            <div class="bg-gray-800 p-6 rounded-lg border-l-4 border-teal-400">
                <h3 class="text-teal-400 font-semibold mb-2">Why Trust Us?</h3>
                <p class="text-gray-300 text-sm">
                    Verified users, privacy-first design, and transparent processes make Lostify a safe platform.
                </p>
            </div>

            <div class="bg-gray-800 p-6 rounded-lg border-l-4 border-teal-400">
                <h3 class="text-teal-400 font-semibold mb-2">Our Vision</h3>
                <p class="text-gray-300 text-sm">
                    To become the most reliable lost & found network, empowering communities worldwide.
                </p>
            </div>

        </div>
    </div>

</div>

@endsection
