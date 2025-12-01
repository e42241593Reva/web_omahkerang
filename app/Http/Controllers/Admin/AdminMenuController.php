<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // Panggil Controller Induk
use Illuminate\Http\Request;
use App\Models\Menu; 
use Illuminate\Support\Facades\File; 

class AdminMenuController extends Controller
{
    // 1. Tampilkan Daftar Menu
    public function index()
    {
        $menus = Menu::all();
        // Gunakan response()->view agar aman dari error middleware
        return response()->view('admin.menu.index', compact('menus'));
    }

    // 2. Tampilkan Form Tambah Menu
    public function create()
    {
        return response()->view('admin.menu.create');
    }

    // 3. Proses Simpan Data (Create)
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'kategori' => 'required',
            'rating' => 'required|numeric|min:1|max:5',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $nama_foto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_foto = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/menu'), $nama_foto); 
        }

        Menu::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'rating' => $request->rating,
            'foto' => $nama_foto
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    // --- TAMBAHAN BARU: FITUR EDIT & UPDATE ---

    // 4. Tampilkan Halaman Edit
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        // Kirim data menu lama ke view edit
        return response()->view('admin.menu.edit', compact('menu'));
    }

    // 5. Proses Update Data
    public function update(Request $request, $id)
    {
        // Validasi (Foto boleh kosong/nullable jika tidak diganti)
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'kategori' => 'required',
            'rating' => 'required|numeric|min:1|max:5',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $menu = Menu::findOrFail($id);

        // Cek apakah ada foto baru yang diupload?
        if ($request->hasFile('foto')) {
            // Hapus foto lama dulu biar server gak penuh
            $pathLama = public_path('uploads/menu/' . $menu->foto);
            if (File::exists($pathLama)) {
                File::delete($pathLama);
            }

            // Upload foto baru
            $file = $request->file('foto');
            $nama_foto = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/menu'), $nama_foto);
            
            // Simpan nama foto baru ke database
            $menu->foto = $nama_foto;
        }

        // Update data lainnya (tanpa mengubah foto jika tidak ada upload baru)
        $menu->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'rating' => $request->rating,
            // Foto diupdate otomatis lewat $menu->foto di atas
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui!');
    }
    // ------------------------------------------

    // 6. Proses Hapus Menu
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->foto) {
            $path = public_path('uploads/menu/' . $menu->foto);
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $menu->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus!');
    }
}