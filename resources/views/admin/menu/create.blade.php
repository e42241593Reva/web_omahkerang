<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Menu Baru</title>
    <!-- Gunakan CSS style.css atau Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f4f4;">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0 text-dark fw-bold">Tambah Menu Baru</h4>
                </div>
                <div class="card-body p-4">
                    
                    <!-- Form Upload (Penting: enctype="multipart/form-data") -->
                    <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Menu</label>
                            <input type="text" name="nama" class="form-control" required placeholder="Contoh: Kerang Ijo Saos Padang">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" required placeholder="Contoh: 25000">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="Makanan">Makanan</option>
                                    <option value="Minuman">Minuman</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan menu ini secara singkat..."></textarea>
                        </div>

                      <div class="mb-3">
    <label class="form-label">Rating (Skala 1.0 - 5.0)</label>
    <input type="number" step="0.1" min="1" max="5" name="rating" class="form-control" placeholder="Contoh: 4.5" required>
</div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Menu</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                            <small class="text-muted">Format: jpg, jpeg, png. Maksimal 2MB.</small>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary me-md-2">Batal</a>
                            <button type="submit" class="btn btn-danger" style="background-color: #800000; border-color: #800000;">Simpan Menu</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>