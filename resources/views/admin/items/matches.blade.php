<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Suggested Matches</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto">

        @forelse($matches as $match)
            <div class="bg-white dark:bg-gray-800 p-4 mb-4 rounded shadow">
                <p><strong>Lost:</strong> {{ $match->lostItem->item_name }}</p>
                <p><strong>Found:</strong> {{ $match->foundItem->item_name }}</p>

                <form method="POST" action="#">
                    <button class="mt-2 bg-green-600 text-white px-4 py-1 rounded">
                        Confirm Match
                    </button>
                </form>
            </div>
        @empty
            <p>No suggested matches.</p>
        @endforelse

    </div>
</x-app-layout>
