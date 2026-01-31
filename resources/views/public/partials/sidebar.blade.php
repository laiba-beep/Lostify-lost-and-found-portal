<aside class="w-64 bg-[#071a2e] min-h-screen fixed left-0 top-16">
    <nav class="mt-6">
        <a href="{{ route('dashboard') }}"
           class="block px-6 py-3 text-teal-400 bg-[#0E3A5F]">
            Dashboard
        </a>

        <a href="{{ route('admin.items.pending') }}"
           class="block px-6 py-3 text-gray-300 hover:bg-[#0E3A5F]">
            Pending Items
        </a>

        <a href="{{ route('items.index') }}"
           class="block px-6 py-3 text-gray-300 hover:bg-[#0E3A5F]">
            Approved Items
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full text-left px-6 py-3 text-red-400 hover:bg-[#0E3A5F]">
                Logout
            </button>
        </form>
    </nav>
</aside>
