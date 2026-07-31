<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuLevel;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('level')->get();
        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        $levels = MenuLevel::all();
        return view('menus.create', compact('levels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_name' => 'required',
            'menu_link' => 'required',
        ]);

        Menu::create([
            'menu_level_id' => $request->menu_level_id,
            'menu_name' => $request->menu_name,
            'menu_link' => $request->menu_link,
            'menu_icon' => $request->menu_icon ?? 'box',
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan!');
    }
}
