<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Pending Items
        </h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto">

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-4 text-green-500 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($items->isEmpty())
            <p class="text-gray-600 dark:text-gray-300">
                No pending items.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border border-gray-300 dark:border-gray-600">
                    <thead class="bg-gray-300 dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                        <tr>
                            <th class="p-3 text-left">Type</th>
                            <th class="p-3 text-left">Item</th>
                            <th class="p-3 text-left">Location</th>
                            <th class="p-3 text-left">Date</th>
                            <th class="p-3 text-left">User</th>
                            <th class="p-3 text-left">Action</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100">
                        @foreach($items as $item)
                            <tr class="border-t border-gray-300 dark:border-gray-600">
                                <td class="p-3 capitalize font-medium">
                                    {{ $item->type }}
                                </td>

                                <td class="p-3 font-medium">
                                    {{ $item->item_name }}
                                </td>

                                <td class="p-3">
                                    {{ $item->location }}
                                </td>

                                <td class="p-3">
                                    {{ $item->date }}
                                </td>

                                <td class="p-3">
                                    {{ $item->user->name }}
                                </td>

                                <td class="p-3 space-x-2">
                                    {{-- Approve --}}
                                    <form method="POST"
                                          action="{{ route('admin.items.approve', $item) }}"
                                          class="inline">
                                        @csrf
                                        <button
                                            class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
                                            Approve
                                        </button>
                                    </form>

                                    {{-- Reject --}}
                                    <form method="POST"
                                          action="{{ route('admin.items.destroy', $item) }}"
                                          class="inline"
                                          onsubmit="return confirm('Reject this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                            Reject
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</x-app-layout>
