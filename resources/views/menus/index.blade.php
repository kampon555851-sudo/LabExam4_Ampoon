<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Menu Management</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-100 text-green-800 p-3 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Add Rice Product</h3>
                <form method="POST" action="{{ route('menus.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    @csrf
                    <input name="name" value="{{ old('name') }}" placeholder="Name" class="border rounded p-2" required>
                    <input name="category" value="{{ old('category') }}" placeholder="Category" class="border rounded p-2" required>
                    <input type="number" step="0.01" min="1" name="price_per_kilo" value="{{ old('price_per_kilo') }}" placeholder="Price / Kilo" class="border rounded p-2" required>
                    <input type="number" min="0" name="stock" value="{{ old('stock') }}" placeholder="Stock" class="border rounded p-2" required>
                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-200 border border-black rounded-md font-semibold text-sm text-black hover:bg-green-300 active:bg-green-400 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition ease-in-out duration-150">
                        Save Menu Item
                    </button>
                </form>
                @error('name') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
                @error('category') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
                @error('price_per_kilo') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
                @error('stock') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Rice Product List</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 border text-left">Name</th>
                                <th class="p-2 border text-left">Category</th>
                                <th class="p-2 border text-left">Price/Kilo</th>
                                <th class="p-2 border text-left">Stock</th>
                                <th class="p-2 border text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($menus as $menu)
                                <tr>
                                    <td class="p-2 border">{{ $menu->name }}</td>
                                    <td class="p-2 border">{{ $menu->category }}</td>
                                    <td class="p-2 border">{{ number_format($menu->price_per_kilo, 2) }}</td>
                                    <td class="p-2 border">{{ $menu->stock }}</td>
                                    <td class="p-2 border space-x-2">
                                        <a href="{{ route('menus.edit', $menu) }}" class="inline-flex items-center px-3 py-1.5 bg-amber-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-400 active:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('menus.destroy', $menu) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <x-danger-button type="submit">Delete</x-danger-button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-4 border text-center text-gray-500">No menu items yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $menus->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
