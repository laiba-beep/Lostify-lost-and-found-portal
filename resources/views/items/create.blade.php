<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-white">
            Report Lost / Found Item
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto bg-gray-800 p-8 rounded-xl shadow-lg text-gray-200">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 text-green-400 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Type -->
                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1">
                        Type
                    </label>
                    <select name="type" required
                        class="w-full bg-gray-900 text-white rounded-md border border-gray-600 focus:ring-teal-500 focus:border-teal-500">
                        <option value="">Select</option>
                        <option value="lost">Lost</option>
                        <option value="found">Found</option>
                    </select>
                </div>

                <!-- Item Name -->
                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1">
                        Item Name
                    </label>
                    <input type="text" name="item_name" required
                        class="w-full bg-gray-900 text-white rounded-md border border-gray-600 focus:ring-teal-500 focus:border-teal-500">
                </div>

                <!-- Description -->
                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1">
                        Description
                    </label>
                    <textarea name="description" rows="4"
                        class="w-full bg-gray-900 text-white rounded-md border border-gray-600 focus:ring-teal-500 focus:border-teal-500"></textarea>
                </div>

                <!-- Location -->
                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1">
                        Location
                    </label>
                    <input type="text" name="location" required
                        class="w-full bg-gray-900 text-white rounded-md border border-gray-600 focus:ring-teal-500 focus:border-teal-500">
                </div>

                <!-- Date -->
                <div class="mb-5">
                    <label class="block text-sm font-medium mb-1">
                        Date
                    </label>
                    <input type="date" name="date" required
                        class="w-full bg-gray-900 text-white rounded-md border border-gray-600 focus:ring-teal-500 focus:border-teal-500">
                </div>

                <!-- Image -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">
                        Item Image
                    </label>
                    <input type="file" name="image"
                        class="w-full text-gray-300">
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="px-6 py-2 bg-teal-500 text-black font-semibold rounded-md hover:bg-teal-600 transition">
                    Submit Item
                </button>
            </form>

        </div>
    </div>
</x-app-layout>
