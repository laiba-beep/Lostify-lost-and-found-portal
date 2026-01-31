<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-white">
            Approved Items
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto">
        @if($items->isEmpty())
            <p class="text-gray-400">No approved items found.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($items as $item)
                    <div class="bg-gray-800 p-4 rounded">
                        <h3 class="font-bold text-white">{{ $item->item_name }}</h3>
                        <p class="text-sm text-gray-400">
                            {{ ucfirst($item->type) }} item
                        </p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
