<x-public-layout>

    <div class="max-w-4xl mx-auto px-4">

        <div class="bg-slate-800 rounded-lg shadow p-6">

            {{-- Image --}}
            @if($item->image_path)
                <img src="{{ asset('storage/' . $item->image_path) }}"
                     class="w-full h-80 object-cover rounded mb-6">
            @endif

            <h1 class="text-3xl font-bold mb-4">
                {{ $item->item_name }}
            </h1>

            <p class="text-gray-300 mb-4">
                {{ $item->description }}
            </p>

            <div class="grid grid-cols-2 gap-4 text-sm text-gray-400">
                <div><strong>Type:</strong> {{ strtoupper($item->type) }}</div>
                <div><strong>Date:</strong> {{ $item->date }}</div>
                <div><strong>Location:</strong> {{ $item->location }}</div>
            </div>

            <div class="mt-6">
                <a href="{{ route('home') }}"
                   class="text-teal-400 hover:underline">
                    ← Back to items
                </a>
            </div>

        </div>

    </div>

</x-public-layout>
