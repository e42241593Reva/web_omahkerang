<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Pastikan nama tabel di database kamu 'menus'
    protected $table = 'menus'; 

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama', 
        'harga', 
        'deskripsi', 
        'kategori', 
        'foto',
        'rating',
    ];
}