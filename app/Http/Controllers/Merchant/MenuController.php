<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::where('merchant_id', session('merchant_id'))->latest()->get();
        return view('merchant.menus.index', compact('menus'));
    }

    public function create()
    {
        return view('merchant.menus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'description' => 'required',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = [
            'merchant_id' => session('merchant_id'),
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category' => $request->category,
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        Menu::create($data);
        return redirect()->route('merchant.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        if ($menu->merchant_id != session('merchant_id')) {
            abort(403);
        }
        return view('merchant.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        if ($menu->merchant_id != session('merchant_id')) {
            abort(403);
        }

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'description' => 'required',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category' => $request->category,
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        $menu->update($data);
        return redirect()->route('merchant.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->merchant_id != session('merchant_id')) {
            abort(403);
        }
        $menu->delete();
        return back()->with('success', 'Menu berhasil dihapus.');
    }

    public function show(Menu $menu)
    {
        return view('merchant.menus.show', compact('menu'));
    }
}
