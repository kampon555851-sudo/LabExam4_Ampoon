<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Order</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="{{ route('orders.update', $order) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <select name="user_id" class="border rounded p-2 w-full" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $order->user_id) == $user->id)>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    <select name="menu_id" class="border rounded p-2 w-full" required>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->id }}" @selected(old('menu_id', $order->menu_id) == $menu->id)>
                                {{ $menu->name }} - {{ number_format($menu->price_per_kilo, 2) }}/kg
                            </option>
                        @endforeach
                    </select>
                    <input type="number" step="1" min="1" name="quantity" value="{{ old('quantity', $order->quantity) }}" class="border rounded p-2 w-full" required>
                    <select name="status" class="border rounded p-2 w-full" required>
                        <option value="pending" @selected(old('status', $order->status) === 'pending')>Pending</option>
                        <option value="processing" @selected(old('status', $order->status) === 'processing')>Processing</option>
                        <option value="completed" @selected(old('status', $order->status) === 'completed')>Completed</option>
                    </select>
                    <div class="flex gap-3">
                        <x-primary-button>Update</x-primary-button>
                        <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
