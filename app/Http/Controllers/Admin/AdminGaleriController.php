<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Galeri;
use Illuminate\Support\Facades\File;

class AdminGaleriController extends Controller
{
    // 1. Tampilkan Daftar Foto
    public function index()
    {
        $galeris = Galeri::latest()->get(); 
        return response()->view('admin.galeri.index', compact('galeris'));
    }

    // 2. Tampilkan Form Upload
    public function create()
    {
        return response()->view('admin.galeri.create');
    }

    // 3. Proses Simpan Foto
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'judul' => 'required',
            'foto'  => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        // Cek file
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_foto = time() . "_" . $file->getClientOriginalName();
            
            // Simpan ke folder public
            $file->move(public_path('uploads/galeri'), $nama_foto);

            // Simpan ke Database
            Galeri::create([
                'judul' => $request->judul,
                'foto'  => $nama_foto
            ]);
        }

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil diupload!');
    }

    // ... function store di atas ...

    // 4. Tampilkan Halaman Edit
    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return response()->view('admin.galeri.edit', compact('galeri'));
    }

    // 5. Proses Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'foto'  => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        $galeri = Galeri::findOrFail($id);

        if ($request->hasFile('foto')) {
            $pathLama = public_path('uploads/galeri/' . $galeri->foto);
            if (File::exists($pathLama)) { File::delete($pathLama); }

            $file = $request->file('foto');
            $nama_foto = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/galeri'), $nama_foto);
            $galeri->foto = $nama_foto;
        }

        $galeri->update(['judul' => $request->judul]);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil diperbarui!');
    }
   
    // 6. Proses Hapus Foto
    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        
        // Hapus file fisik
        $path = public_path('uploads/galeri/' . $galeri->foto);
        if (File::exists($path)) {
            File::delete($path);
        }

        $galeri->delete();
        return redirect()->route('admin.galeri.index')->with('success', 'Foto dihapus!');
    }
}