<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Omah Kerang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f4f4; margin: 0; font-family: 'Montserrat', sans-serif; }
        .admin-container { display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #800000; /* Maroon */
            color: white;
            padding: 20px;
            flex-shrink: 0;
        }
        .sidebar h2 { font-family: 'Playfair Display', serif; margin-bottom: 40px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 20px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar li { margin-bottom: 10px; }
        .sidebar a { 
            color: rgba(255,255,255,0.8); 
            text-decoration: none; 
            font-size: 1rem; 
            display: flex; 
            align-items: center;
            gap: 15px;
            padding: 12px 15px; 
            border-radius: 8px; 
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active { 
            background-color: rgba(255,255,255,0.15); 
            color: #ffc107; 
            font-weight: 600; 
        }
        .sidebar i { width: 25px; text-align: center; }

        /* Content */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        .header-admin { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .header-admin h1 { font-family: 'Playfair Display', serif; color: #333; margin: 0; }
        
        /* Kartu Statistik */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; }
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        
        .stat-icon { 
            width: 60px; height: 60px; 
            background-color: #fff5e6; 
            border-radius: 50%; 
            display: flex; justify-content: center; align-items: center;
            font-size: 1.8rem; color: #ffc107; 
        }
        
        .stat-info h3 { font-size: 2rem; color: #800000; margin: 0; font-weight: 800; }
        .stat-info p { color: #888; margin: 5px 0 0 0; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; }

        /* Tombol Logout */
        .btn-logout {
            padding: 10px 25px;
            background: #800000;
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-logout:hover { background: #600000; box-shadow: 0 5px 15px rgba(128,0,0,0.3); }
    </style>
</head>
<body>

    <div class="admin-container">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="#" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                
                <li><a href="/admin/menu"><i class="fa-solid fa-utensils"></i> Kelola Menu</a></li>
                
                <li><a href="{{ route('admin.galeri.index') }}"><i class="fa-solid fa-images"></i> Kelola Galeri</a></li>
                
                <li><a href="/" target="_blank"><i class="fa-solid fa-globe"></i> Lihat Website</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header-admin">
                <h1>Selamat Datang, Admin! 👋</h1>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Logout <i class="fa-solid fa-right-from-bracket"></i></button>
                </form>
            </div>

            <div class="stat-grid">
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-utensils"></i></div>
                    <div class="stat-info">
                        <h3>12</h3> <p>Total Menu</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-images"></i></div>
                    <div class="stat-info">
                        <h3>9</h3> <p>Foto Galeri</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
                    <div class="stat-info">
                        <h3>4.9</h3>
                        <p>Rating Resto</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>