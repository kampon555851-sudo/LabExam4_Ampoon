<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Menu Item</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="{{ route('menus.update', $menu) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input name="name" value="{{ old('name', $menu->name) }}" placeholder="Name" class="border rounded p-2 w-full" required>
                    <input name="category" value="{{ old('category', $menu->category) }}" placeholder="Category" class="border rounded p-2 w-full" required>
                    <input type="number" step="0.01" min="1" name="price_per_kilo" value="{{ old('price_per_kilo', $menu->price_per_kilo) }}" placeholder="Price / Kilo" class="border rounded p-2 w-full" required>
                    <input type="number" min="0" name="stock" value="{{ old('stock', $menu->stock) }}" placeholder="Stock" class="border rounded p-2 w-full" required>
                    <div class="flex gap-3">
                        <x-primary-button>Update</x-primary-button>
                        <a href="{{ route('menus.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
