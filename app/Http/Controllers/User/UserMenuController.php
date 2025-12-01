<?php

namespace App\Http\Controllers; // <--- Namespace Standar

use Illuminate\Http\Request;
use App\Models\Menu; // <--- Panggil Model Menu

class UserMenuController extends Controller
{
    public function index()
    {
        // Ambil data menu
        $menus = Menu::all();
        
        // Kirim ke view frontend
        return view('frontend.menu', compact('menus'));
    }
}