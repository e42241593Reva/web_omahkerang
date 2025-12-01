<?php

namespace App\Http\Controllers; // <--- Namespace ini harus tepat

use Illuminate\Http\Request;
use App\Models\Galeri; // <--- Panggil Model Galeri

class GaleriController extends Controller
{
    public function index()
    {
        // Ambil data galeri dari database, urutkan dari yang terbaru
        $galeris = Galeri::latest()->get();
        
        // Kirim data ke view frontend
        return view('frontend.galeri', compact('galeris'));
    }
}