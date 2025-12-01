<?php

namespace App\Http\Controllers; // <--- Namespace Standar (Tanpa \User)

use Illuminate\Http\Request;
use App\Models\Menu;

class UserMenuController extends Controller
{
    public function index()
    {
        // Ambil data menu
        $menus = Menu::all();
        
        // Kirim ke view
        return view('frontend.menu', compact('menus'));
    }
}