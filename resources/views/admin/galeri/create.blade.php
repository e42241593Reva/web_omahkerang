<!DOCTYPE html>
<html lang="id">
<head>
    <title>Upload Foto - Omah Kerang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #fdfbf7;">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 text-center">
                    <h4 class="mb-0 fw-bold" style="color: #800000;">Upload Foto Baru</h4>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Foto / Caption</label>
                            <input type="text" name="judul" class="form-control" required placeholder="Misal: Suasana Resto Malam Hari">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Foto</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                            <small class="text-muted">Max ukuran: 4MB (JPG, PNG)</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn text-white py-2" style="background-color: #800000; border-radius: 50px;">Upload Sekarang</button>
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