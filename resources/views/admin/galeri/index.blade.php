<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Omah Kerang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="admin-wrapper">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Admin Panel</h3>
            </div>
            <ul class="sidebar-menu">
                <li><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li><a href="{{ route('admin.menu.index') }}"><i class="fa-solid fa-utensils"></i> Kelola Menu</a></li>
                <li><a href="{{ route('admin.galeri.index') }}" class="active"><i class="fa-solid fa-images"></i> Kelola Galeri</a></li>
                <li><a href="/" target="_blank"><i class="fa-solid fa-globe"></i> Lihat Website</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="content-header">
                <div>
                    <h1 class="page-title">Manajemen Galeri</h1>
                    <p class="page-subtitle">Koleksi foto terbaik Omah Kerang</p>
                </div>
                <a href="{{ route('admin.galeri.create') }}" class="btn-add">
                    <i class="fa-solid fa-cloud-arrow-up"></i> 
                    <span>Upload Foto</span>
                </a>
            </div>

            @if(session('success'))
                <div class="alert-success-custom" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <div class="gallery-grid">
                @forelse($galeris as $galeri)
                    <div class="gallery-card">
                        <div class="gallery-img-box">
                            <img src="{{ asset('uploads/galeri/' . $galeri->foto) }}" alt="{{ $galeri->judul }}">
                            
                            <div class="gallery-overlay">
                                <div class="overlay-actions" style="display: flex; gap: 10px;">
                                    
                                    <a href="{{ route('admin.galeri.edit', $galeri->id) }}" class="btn-circle btn-edit" title="Edit Foto">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-circle btn-delete" title="Hapus Foto">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h4 class="gallery-title">{{ $galeri->judul }}</h4>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 50px; background: white; border-radius: 15px;">
                        <i class="fa-regular fa-images" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                        <p style="color: #999;">Belum ada foto di galeri.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>

</body>
</html>