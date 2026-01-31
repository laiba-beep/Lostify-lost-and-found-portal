@extends('layouts.public')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-16">

    {{-- Heading --}}
    <div class="text-center mb-16">
        <h1 class="text-3xl font-bold text-white mb-3">Get in touch with us</h1>
        <p class="text-gray-400">
            Have questions or feedback? We’re here to help you.
        </p>
    </div>

    <div class="grid md:grid-cols-2 gap-12">

        {{-- Contact Form --}}
        <div class="bg-gray-800 p-8 rounded-lg">

            <form>
                <div class="mb-4">
                    <label class="text-gray-300 text-sm">Your Name</label>
                    <input type="text"
                           class="w-full mt-1 rounded bg-gray-700 border-gray-600 text-white">
                </div>

                <div class="mb-4">
                    <label class="text-gray-300 text-sm">Your Email</label>
                    <input type="email"
                           class="w-full mt-1 rounded bg-gray-700 border-gray-600 text-white">
                </div>

                <div class="mb-6">
                    <label class="text-gray-300 text-sm">Your Message</label>
                    <textarea rows="4"
                              class="w-full mt-1 rounded bg-gray-700 border-gray-600 text-white"></textarea>
                </div>

                <button type="submit"
                        class="bg-teal-500 hover:bg-teal-600 text-black px-6 py-2 rounded">
                    Send Message
                </button>
            </form>
        </div>

        {{-- Contact Info + Map --}}
        <div class="space-y-6">

            <div class="bg-gray-800 p-5 rounded flex items-center gap-4">
                <span class="text-teal-400">📧</span>
                <p class="text-gray-300">support@lostify.com</p>
            </div>

            <div class="bg-gray-800 p-5 rounded flex items-center gap-4">
                <span class="text-teal-400">📞</span>
                <p class="text-gray-300">+92 300 1234567</p>
            </div>

            <div class="bg-gray-800 p-5 rounded flex items-center gap-4">
                <span class="text-teal-400">📍</span>
                <p class="text-gray-300">Lahore, Pakistan</p>
            </div>

            {{-- Google Map --}}
            <div class="overflow-hidden rounded-lg border border-gray-700">
                <iframe
                    src="https://www.google.com/maps?q=Lahore,Pakistan&output=embed"
                    class="w-full h-64 border-0"
                    loading="lazy">
                </iframe>
            </div>

        </div>
    </div>

</div>

@endsection
