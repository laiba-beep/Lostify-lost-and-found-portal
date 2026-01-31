<x-app-layout>
    {{-- HEADER --}}
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-white">
            Admin Dashboard
        </h2>
        <p class="text-sm text-gray-400 mt-1">
            Overview of system activity
        </p>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto px-6">

        {{-- STATS CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            {{-- TOTAL USERS --}}
            <div class="bg-gradient-to-r from-cyan-600 to-cyan-500 rounded-2xl p-6 shadow-lg text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-80">Total Members</p>
                        <h3 class="text-3xl font-bold mt-1">
                            {{ $totalUsers }}
                        </h3>
                    </div>
                    <div class="text-4xl opacity-80">
                        👥
                    </div>
                </div>
            </div>

            {{-- LOST ITEMS --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-500 rounded-2xl p-6 shadow-lg text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-80">Total Lost Items</p>
                        <h3 class="text-3xl font-bold mt-1">
                            {{ $pendingItems + $approvedItems }}
                        </h3>
                    </div>
                    <div class="text-4xl opacity-80">
                        🎒
                    </div>
                </div>
            </div>

            {{-- FOUND ITEMS --}}
            <div class="bg-gradient-to-r from-green-600 to-green-500 rounded-2xl p-6 shadow-lg text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-80">Approved Items</p>
                        <h3 class="text-3xl font-bold mt-1">
                            {{ $approvedItems }}
                        </h3>
                    </div>
                    <div class="text-4xl opacity-80">
                        ✅
                    </div>
                </div>
            </div>

        </div>

        {{-- ACTION CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">

            {{-- Pending --}}
            <a href="{{ route('admin.items.pending') }}"
               class="bg-gray-800/70 backdrop-blur rounded-xl p-6 shadow
                      hover:bg-gray-700 transition">

                <h3 class="text-lg font-semibold text-yellow-400">
                    Pending Items
                </h3>

                <p class="text-gray-400 text-sm mt-2">
                    Review & approve/reject items
                </p>

                <p class="mt-4 text-yellow-300 text-sm">
                    Manage →
                </p>
            </a>

            {{-- Approved --}}
            <a href="{{ route('admin.items.approved') }}"
               class="bg-gray-800/70 backdrop-blur rounded-xl p-6 shadow
                      hover:bg-gray-700 transition">

                <h3 class="text-lg font-semibold text-green-400">
                    Approved Items
                </h3>

                <p class="text-gray-400 text-sm mt-2">
                    View approved lost & found items
                </p>

                <p class="mt-4 text-green-300 text-sm">
                    View →
                </p>
            </a>

            {{-- Public --}}
            <a href="{{ route('items.index') }}"
               class="bg-gray-800/70 backdrop-blur rounded-xl p-6 shadow
                      hover:bg-gray-700 transition">

                <h3 class="text-lg font-semibold text-teal-400">
                    Public View
                </h3>

                <p class="text-gray-400 text-sm mt-2">
                    See how users see items
                </p>

                <p class="mt-4 text-teal-300 text-sm">
                    Open →
                </p>
            </a>

        </div>

    </div>
</x-app-layout>
