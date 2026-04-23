<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::orderBy('name')->paginate(10);

        return view('menus.index', compact('menus'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:menus,name',
            'category' => 'required|string|max:255',
            'price_per_kilo' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
        ]);

        Menu::create($validated);

        return redirect()->route('menus.index')->with('status', 'Rice menu item added.');
    }

    public function show(Menu $menu): RedirectResponse
    {
        return redirect()->route('menus.edit', $menu);
    }

    public function edit(Menu $menu): View
    {
        return view('menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:menus,name,'.$menu->id,
            'category' => 'required|string|max:255',
            'price_per_kilo' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
        ]);

        $menu->update($validated);

        return redirect()->route('menus.index')->with('status', 'Rice menu item updated.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('menus.index')->with('status', 'Rice menu item deleted.');
    }
}
