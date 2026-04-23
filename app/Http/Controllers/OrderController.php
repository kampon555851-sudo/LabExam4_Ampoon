<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['user', 'menu'])->latest()->paginate(10);
        $menus = Menu::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('orders.index', compact('orders', 'menus', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:pending,processing,completed',
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);

        if ($menu->stock < $validated['quantity']) {
            return back()->withInput()->withErrors([
                'quantity' => 'Insufficient stock for this rice menu item.',
            ]);
        }

        $validated['price_per_kilo'] = $menu->price_per_kilo;
        $validated['total_cost'] = $validated['quantity'] * $menu->price_per_kilo;

        Order::create($validated);
        $menu->decrement('stock', (int) $validated['quantity']);

        return redirect()->route('orders.index')->with('status', 'Order created successfully.');
    }

    public function show(Order $order): RedirectResponse
    {
        return redirect()->route('orders.edit', $order);
    }

    public function edit(Order $order): View
    {
        $menus = Menu::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('orders.edit', compact('order', 'menus', 'users'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:pending,processing,completed',
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);
        $validated['price_per_kilo'] = $menu->price_per_kilo;
        $validated['total_cost'] = $validated['quantity'] * $menu->price_per_kilo;

        $order->update($validated);

        return redirect()->route('orders.index')->with('status', 'Order updated successfully.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('orders.index')->with('status', 'Order deleted.');
    }
}
