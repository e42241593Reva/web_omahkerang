<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Foto - Omah Kerang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #fdfbf7;">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 text-center">
                    <h4 class="mb-0 fw-bold" style="color: #800000;">Edit Galeri</h4>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="mb-3">
                            <label class="form-label fw-bold">Judul Foto</label>
                            <input type="text" name="judul" class="form-control" value="{{ old('judul', $galeri->judul) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto Saat Ini</label>
                            <div class="mb-2 p-2 border rounded text-center bg-light">
                                <img src="{{ asset('uploads/galeri/'.$galeri->foto) }}" style="max-height: 150px; border-radius: 8px;">
                            </div>
                            
                            <label class="form-label fw-bold mt-2">Ganti Foto (Opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn text-white py-2" style="background-color: #800000; border-radius: 50px;">Simpan Perubahan</button>
                            <a href="{{ route('admin.galeri.index') }}" class="btn btn-light" style="border-radius: 50px;">Batal</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>