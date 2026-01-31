@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.public')

@section('content')

<div class="py-10 max-w-7xl mx-auto px-6">

    {{-- PAGE TITLE --}}
    <h1 class="text-2xl font-bold text-white mb-6 text-center">
        Lost & Found Items
    </h1>

    {{-- 🔍 SEARCH & FILTER FORM --}}
    <form method="GET" action="{{ route('items.index') }}"
          class="mb-10 bg-gray-800 p-4 rounded shadow">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Search item name"
                   class="w-full rounded bg-gray-700 text-white border-gray-600">

            <select name="type"
                    class="w-full rounded bg-gray-700 text-white border-gray-600">
                <option value="">All Types</option>
                <option value="lost" {{ request('type')=='lost' ? 'selected' : '' }}>
                    Lost
                </option>
                <option value="found" {{ request('type')=='found' ? 'selected' : '' }}>
                    Found
                </option>
            </select>

            <input type="text"
                   name="location"
                   value="{{ request('location') }}"
                   placeholder="Location"
                   class="w-full rounded bg-gray-700 text-white border-gray-600">

            <button class="bg-teal-500 text-black rounded px-4 py-2 hover:bg-teal-600">
                Search
            </button>

        </div>
    </form>

    {{-- 🧾 ITEMS LIST --}}
    @if($items->isEmpty())
        <p class="text-gray-300 text-center">
            No items found.
        </p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

            @foreach($items as $item)
                <div class="bg-gray-800 shadow rounded overflow-hidden">

                    {{-- Image --}}
                    @if($item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}"
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-600 flex items-center justify-center">
                            <span class="text-gray-300">No Image</span>
                        </div>
                    @endif

                    <div class="p-4 text-white">

                        <h3 class="font-bold text-lg text-center">
                            {{ $item->item_name }}
                        </h3>

                        <div class="mt-3 text-center">
                            <span class="px-3 py-1 text-xs rounded
                                {{ $item->type === 'lost' ? 'bg-red-600' : 'bg-green-600' }}">
                                {{ strtoupper($item->type) }}
                            </span>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('items.show', $item->id) }}"
                               class="block text-center bg-teal-500 text-black py-2 rounded hover:bg-teal-600">
                                View Details
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>

        {{-- Pagination --}}
        <div class="mt-10">
            {{ $items->links() }}
        </div>
    @endif

</div>

@endsection
