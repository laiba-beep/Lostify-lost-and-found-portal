<nav class="bg-[#0A2A43] border-b border-[#0E3A5F]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-16">

            {{-- LEFT: Logo --}}
            <div class="flex items-center space-x-3">
                <img src="{{ url('/images/logo.png') }}"
     alt="Lostify Logo"
     class="h-8 w-auto">
            </div>

            {{-- CENTER: Links --}}
            <div class="hidden md:flex items-center space-x-8 text-sm">

                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home')
                        ? 'px-4 py-2 rounded-md bg-[#0E3A5F] text-white'
                        : 'text-gray-300 hover:text-white' }}">
                    Home
                </a>

                <a href="{{ route('items.index') }}"
                   class="{{ request()->routeIs('items.*')
                        ? 'text-teal-400 font-medium'
                        : 'text-gray-300 hover:text-white' }}">
                    Lost & Found Items
                </a>

                <a href="{{ route('safety') }}"
                   class="{{ request()->routeIs('safety')
                        ? 'text-teal-400 font-medium'
                        : 'text-gray-300 hover:text-white' }}">
                    Safety Tips
                </a>

                <a href="{{ route('about') }}"
                   class="{{ request()->routeIs('about')
                        ? 'text-teal-400 font-medium'
                        : 'text-gray-300 hover:text-white' }}">
                    About Us
                </a>

                <a href="{{ route('contact') }}"
                   class="{{ request()->routeIs('contact')
                        ? 'text-teal-400 font-medium'
                        : 'text-gray-300 hover:text-white' }}">
                    Contact Us
                </a>

            </div>

            {{-- RIGHT: Login --}}
            <div>
                <a href="{{ route('login') }}"
                   class="bg-teal-500 hover:bg-teal-600 text-black px-5 py-2 rounded-md text-sm font-medium">
                    Login
                </a>
            </div>

        </div>
    </div>
</nav>
