<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Order Management</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-100 text-green-800 p-3 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Create Order</h3>
                <form method="POST" action="{{ route('orders.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    @csrf
                    <select name="user_id" class="border rounded p-2" required>
                        <option value="">Select Customer</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    <select name="menu_id" class="border rounded p-2" required>
                        <option value="">Select Rice Item</option>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->id }}" @selected(old('menu_id') == $menu->id)>
                                {{ $menu->name }} - {{ number_format($menu->price_per_kilo, 2) }}/kg
                            </option>
                        @endforeach
                    </select>
                    <input type="number" step="1" min="1" name="quantity" value="{{ old('quantity') }}" placeholder="Quantity (kg)" class="border rounded p-2" required>
                    <select name="status" class="border rounded p-2" required>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                    </select>
                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-200 border border-black rounded-md font-semibold text-sm text-black hover:bg-green-300 active:bg-green-400 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition ease-in-out duration-150">
                        Create Order
                    </button>
                </form>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Order Summary</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 border text-left">Customer</th>
                                <th class="p-2 border text-left">Rice Item</th>
                                <th class="p-2 border text-left">Quantity</th>
                                <th class="p-2 border text-left">Price/Kilo</th>
                                <th class="p-2 border text-left">Total Cost</th>
                                <th class="p-2 border text-left">Status</th>
                                <th class="p-2 border text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td class="p-2 border">{{ $order->user->name }}</td>
                                    <td class="p-2 border">{{ $order->menu->name }}</td>
                                    <td class="p-2 border">{{ $order->quantity }}</td>
                                    <td class="p-2 border">{{ number_format($order->price_per_kilo, 2) }}</td>
                                    <td class="p-2 border">{{ number_format($order->total_cost, 2) }}</td>
                                    <td class="p-2 border capitalize">{{ $order->status }}</td>
                                    <td class="p-2 border space-x-2">
                                        <a href="{{ route('orders.edit', $order) }}" class="inline-flex items-center px-3 py-1.5 bg-amber-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-400 active:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('orders.destroy', $order) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <x-danger-button type="submit">Delete</x-danger-button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="p-4 text-center text-gray-500 border">No orders yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $orders->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
