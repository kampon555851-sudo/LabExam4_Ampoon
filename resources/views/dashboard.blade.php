<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rice Ordering and Management') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 sm:p-8 text-gray-900">
                    <div class="flex flex-col gap-2">
                        <p class="text-xl font-semibold">Welcome to the admin dashboard.</p>
                        <p class="text-gray-700">Use the modules below to manage products, orders, and payments.</p>
                    </div>

                    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                            <p class="text-lg font-semibold">Menu Management</p>
                            <p class="mt-1 text-sm text-gray-600">Create and maintain rice products.</p>
                            <div class="mt-5">
                                <a href="{{ route('menus.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-green-200 border border-black rounded-md font-semibold text-sm text-black hover:bg-green-300 active:bg-green-400 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition ease-in-out duration-150 w-full">
                                    Open Menu
                                </a>
                            </div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                            <p class="text-lg font-semibold">Order Management</p>
                            <p class="mt-1 text-sm text-gray-600">Create orders and monitor order status.</p>
                            <div class="mt-5">
                                <a href="{{ route('orders.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-green-200 border border-black rounded-md font-semibold text-sm text-black hover:bg-green-300 active:bg-green-400 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition ease-in-out duration-150 w-full">
                                    Open Orders
                                </a>
                            </div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                            <p class="text-lg font-semibold">Payment Management</p>
                            <p class="mt-1 text-sm text-gray-600">Track payments and transaction history.</p>
                            <div class="mt-5">
                                <a href="{{ route('payments.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-green-200 border border-black rounded-md font-semibold text-sm text-black hover:bg-green-300 active:bg-green-400 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition ease-in-out duration-150 w-full">
                                    Open Payments
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
