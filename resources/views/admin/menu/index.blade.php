<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu - Omah Kerang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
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
                <li><a href="{{ route('admin.menu.index') }}" class="active"><i class="fa-solid fa-utensils"></i> Kelola Menu</a></li>
                <li><a href="{{ route('admin.galeri.index') }}"><i class="fa-solid fa-images"></i> Kelola Galeri</a></li>
                <li><a href="/" target="_blank"><i class="fa-solid fa-globe"></i> Lihat Website</a></li>
            </ul>
        </div>

        <div class="main-content">
            
            <div class="content-header">
                <div>
                    <h1 class="page-title">Manajemen Menu</h1>
                    <p class="page-subtitle">Kelola daftar makanan dan minuman Omah Kerang</p>
                </div>
                
                <a href="{{ route('admin.menu.create') }}" class="btn-add">
                    <i class="fa-solid fa-plus"></i> 
                    <span>Tambah Menu</span>
                </a>
            </div>

            @if(session('success'))
                <div class="alert-success-custom">
                    <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                    </div>
                </div>
            @endif

            <div class="card-container">
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="20%" class="text-left">Nama Menu</th>
                            <th width="15%" class="text-center">Foto</th>
                            <th width="15%" class="text-center">Harga</th>
                            <th width="25%" class="text-left">Deskripsi</th>
                            <th width="10%" class="text-center">Kategori</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $key => $menu)
                        <tr>
                            <td class="text-center fw-bold">{{ $key + 1 }}.</td>
                            <td class="text-left">
                                <span class="menu-name">{{ $menu->nama }}</span>
                            </td>
                            <td class="text-center">
                                <div class="img-thumbnail-box">
                                    <img src="{{ asset('uploads/menu/'.$menu->foto) }}" alt="{{ $menu->nama }}">
                                </div>
                            </td>
                            <td class="text-center menu-price">
                                Rp. {{ number_format($menu->harga, 0, ',', '.') }}
                            </td>
                            <td class="text-left menu-desc">
                                {{ Str::limit($menu->deskripsi, 50) }}
                            </td>
                            <td class="text-center">
                                <span class="badge {{ strtolower($menu->kategori) == 'makanan' ? 'badge-food' : 'badge-drink' }}">
                                    {{ $menu->kategori }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="action-group">
                                    
                                    <a href="{{ route('admin.menu.edit', $menu->id) }}" class="btn-icon btn-edit" title="Edit Menu">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon btn-delete" title="Hapus Menu">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fa-solid fa-plate-wheat" style="font-size: 3rem; color: #ccc; margin-bottom: 10px;"></i>
                                    <p style="color: #999;">Belum ada menu yang ditambahkan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>