<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Payment</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="{{ route('payments.update', $payment) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <select name="order_id" class="border rounded p-2 w-full" required>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}" @selected(old('order_id', $payment->order_id) == $order->id)>
                                #{{ $order->id }} - {{ $order->user->name }} - {{ $order->menu->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="number" step="0.01" min="0" name="amount_given" value="{{ old('amount_given', $payment->amount_given) }}" class="border rounded p-2 w-full" required>
                    <select name="status" class="border rounded p-2 w-full" required>
                        <option value="unpaid" @selected(old('status', $payment->status) === 'unpaid')>Unpaid</option>
                        <option value="partial" @selected(old('status', $payment->status) === 'partial')>Partial</option>
                        <option value="paid" @selected(old('status', $payment->status) === 'paid')>Paid</option>
                    </select>
                    <div class="flex gap-3">
                        <x-primary-button>Update</x-primary-button>
                        <a href="{{ route('payments.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
