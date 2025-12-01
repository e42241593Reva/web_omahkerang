<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Menu - Omah Kerang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f4f4;">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0 text-dark fw-bold">Edit Menu</h4>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="mb-3">
                            <label class="form-label fw-bold">Nama Menu</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $menu->nama) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" value="{{ old('harga', $menu->harga) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="Makanan" {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                    <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-3">
    <label class="form-label">Rating (Skala 1.0 - 5.0)</label>
    <input type="number" step="0.1" min="1" max="5" name="rating" class="form-control" value="{{ $menu->rating }}" required>
</div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Menu (Biarkan kosong jika tidak diganti)</label>
                            <br>
                            <img src="{{ asset('uploads/menu/'.$menu->foto) }}" width="100" class="mb-2 rounded border">
                            
                            <input type="file" name="foto" class="form-control" accept="image/*">
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary me-md-2">Batal</a>
                            <button type="submit" class="btn btn-primary" style="background-color: #800000; border-color: #800000;">Update Menu</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>