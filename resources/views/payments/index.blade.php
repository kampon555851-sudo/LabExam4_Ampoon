<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Payment Management</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-100 text-green-800 p-3 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Process Payment</h3>
                <form method="POST" action="{{ route('payments.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    @csrf
                    <select name="order_id" class="border rounded p-2" required>
                        <option value="">Select Order</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}" @selected(old('order_id') == $order->id)>
                                #{{ $order->id }} - {{ $order->user->name }} - {{ $order->menu->name }} (Total: {{ number_format($order->total_cost, 2) }})
                            </option>
                        @endforeach
                    </select>
                    <input type="number" step="0.01" min="0" name="amount_given" value="{{ old('amount_given') }}" class="border rounded p-2" placeholder="Amount Given" required>
                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-200 border border-black rounded-md font-semibold text-sm text-black hover:bg-green-300 active:bg-green-400 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition ease-in-out duration-150">
                        Record Payment
                    </button>
                </form>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Transaction History</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 border text-left">Order</th>
                                <th class="p-2 border text-left">Customer</th>
                                <th class="p-2 border text-left">Amount Given</th>
                                <th class="p-2 border text-left">Amount Paid</th>
                                <th class="p-2 border text-left">Remaining</th>
                                <th class="p-2 border text-left">Change</th>
                                <th class="p-2 border text-left">Status</th>
                                <th class="p-2 border text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td class="p-2 border">#{{ $payment->order_id }}</td>
                                    <td class="p-2 border">{{ $payment->order->user->name }}</td>
                                    <td class="p-2 border">{{ number_format($payment->amount_given, 2) }}</td>
                                    <td class="p-2 border">{{ number_format($payment->amount_paid, 2) }}</td>
                                    <td class="p-2 border">{{ number_format($payment->remaining_balance, 2) }}</td>
                                    <td class="p-2 border">{{ number_format($payment->change_amount, 2) }}</td>
                                    <td class="p-2 border capitalize">{{ $payment->status }}</td>
                                    <td class="p-2 border space-x-2">
                                        <a href="{{ route('payments.edit', $payment) }}" class="inline-flex items-center px-3 py-1.5 bg-amber-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-400 active:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('payments.destroy', $payment) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <x-danger-button type="submit">Delete</x-danger-button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="p-4 text-center text-gray-500 border">No payment logs yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $payments->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
