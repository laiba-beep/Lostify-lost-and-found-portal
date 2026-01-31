<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- USERS --}}
    <div class="bg-[#123d5a] p-6 rounded shadow">
        <h3 class="text-3xl font-bold">{{ $users }}</h3>
        <p class="text-gray-300 mt-2">Total Users</p>
    </div>

    {{-- LOST --}}
    <div class="bg-[#0d6efd] p-6 rounded shadow">
        <h3 class="text-3xl font-bold">{{ $lost }}</h3>
        <p class="text-gray-200 mt-2">Lost Items</p>
    </div>

    {{-- FOUND --}}
    <div class="bg-[#198754] p-6 rounded shadow">
        <h3 class="text-3xl font-bold">{{ $found }}</h3>
        <p class="text-gray-200 mt-2">Found Items</p>
    </div>

</div>
