<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu - Omah Kerang</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* 1. Kunci Navbar di Atas */
        .main-header {
            position: fixed !important; /* Memaksa diam di tempat */
            top: 0;
            left: 0;
            width: 100%;
            height: 80px; /* Tinggi navbar */
            background-color: #ffffff; /* Wajib putih */
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); /* Bayangan halus */
            z-index: 9999; /* Selalu di depan */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* 2. Turunkan Konten Halaman */
        /* Supaya judul 'CONTACT US' tidak ketutupan navbar */
        body {
            padding-top: 80px;
        }

        /* Styling container navbar biar rapi */
        .nav-container {
            height: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>

    <style>
        /* --- 1. HEADER KHUSUS FOTO SENDIRI --- */
        .header-custom {
            position: relative;
            width: 100%;
            height: 600px; /* Atur tinggi header di sini */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 50px;
        }

        
        body { background-color: #fcfcfc; font-family: 'Montserrat', sans-serif; }

        /* --- 1. FILTER BUTTONS --- */
        .menu-categories { 
            text-align: left; 
            margin-bottom: 30px; 
        }

        .cat-btn {
            background: white; 
            border: 1px solid #e0e0e0; 
            padding: 8px 25px;
            margin-right: 10px; 
            border-radius: 50px; 
            cursor: pointer; 
            transition: 0.3s;
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .cat-btn:hover { background: #f0f0f0; }

        .cat-btn.active {
            background: #800000; 
            color: white; 
            border-color: #800000;
        }

        /* --- 2. GRID MENU (PERBAIKAN UTAMA DISINI) --- */
        .menu-grid {
            display: grid;
            /* PAKSA 3 KOLOM */
            grid-template-columns: repeat(3, 1fr); 
            gap: 30px; /* Jarak antar kartu biar gak tumpang tindih */
            padding-bottom: 60px;
        }

        /* RESPONSIF: Agar di layar kecil tidak maksa 3 kolom */
        @media (max-width: 992px) {
            .menu-grid { grid-template-columns: repeat(2, 1fr); } /* Tablet 2 Kolom */
        }
        @media (max-width: 576px) {
            .menu-grid { grid-template-columns: 1fr; } /* HP 1 Kolom */
        }

        /* --- 3. KARTU MENU --- */
        .menu-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #f0f0f0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%; /* Agar tinggi kartu seragam dalam satu baris */
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        /* Area Foto */
        .card-img-wrapper {
            position: relative;
            height: 250px; /* Tinggi foto fix biar rapi */
            width: 100%;
        }

        .card-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Foto menyesuaikan frame tanpa gepeng */
        }

        /* Badge "Tersedia" */
        .status-badge {
            position: absolute;
            top: 15px; left: 15px;
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(5px);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #333;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            z-index: 2;
        }

        /* Konten Kartu */
        .card-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .menu-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #800000;
            margin: 0 0 10px 0;
            line-height: 1.3;
        }

        .menu-desc {
            font-size: 0.9rem;
            color: #777;
            line-height: 1.5;
            margin-bottom: 20px;
            flex-grow: 1; 
        }

        /* Footer Kartu */
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            border-top: 1px solid #f9f9f9;
            padding-top: 15px;
        }

        .menu-price {
            font-weight: 700;
            color: #800000;
            font-size: 1.1rem;
        }

        .menu-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            color: #555;
            font-weight: 600;
        }

        .menu-rating i { color: #ffc107; }
    </style>
</head>
<body>

    <header class="main-header">
        <div class="container nav-container">
            <div class="logo">
                <img src="{{ asset('img/logo.png') }}" alt="Omah Kerang"> 
            </div>
    
            <nav>
                <ul>
                    <li><a href="/beranda" style="color: #333;">Beranda</a></li>
                    <li><a href="/menu" class="active" style="color: #800000;">Menu</a></li>
                    <li><a href="/tentang" style="color: #333;">Tentang</a></li>
                    <li><a href="/galeri" style="color: #333;">Galeri</a></li>
                    <li><a href="/kontak" style="color: #333;">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="header-custom" style="background-image: url('{{ asset('img/menuomahkerang.png') }}');">
    </section>

    <section class="menu-section">
        <div class="container">
            
            <div class="menu-categories">
                <button class="cat-btn active" onclick="filterMenu('all', this)">Semua</button>
                <button class="cat-btn" onclick="filterMenu('makanan', this)">Makanan</button>
                <button class="cat-btn" onclick="filterMenu('minuman', this)">Minuman</button>
            </div>

            <div class="menu-grid">
                
                @forelse($menus as $menu)
                    <div class="menu-card animate-up" data-category="{{ strtolower($menu->kategori) }}">
                        
                        <div class="card-img-wrapper">
                            <span class="status-badge">Tersedia</span>
                            <img src="{{ asset('uploads/menu/' . $menu->foto) }}" alt="{{ $menu->nama }}">
                        </div>

                        <div class="card-body">
                            <h3 class="menu-title">{{ $menu->nama }}</h3>
                            <p class="menu-desc">{{ Str::limit($menu->deskripsi, 80) }}</p>
                            
                            <div class="card-footer">
                                <span class="menu-price">Rp. {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                
                                <div class="menu-rating">
                                    <i class="fa-solid fa-star"></i>
                                    <span>{{ $menu->rating }}</span>
                                </div>
                            </div>
                        </div>
                    
                    </div>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                        <i class="fa-solid fa-utensils" style="font-size: 3rem; color: #ddd; margin-bottom: 20px;"></i>
                        <p style="color: #999;">Belum ada menu tersedia.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

    
    <script>
        function filterMenu(category, btn) {
            let buttons = document.getElementsByClassName('cat-btn');
            for (let i = 0; i < buttons.length; i++) {
                buttons[i].classList.remove('active');
            }
            btn.classList.add('active');

            let cards = document.getElementsByClassName('menu-card');
            for (let i = 0; i < cards.length; i++) {
                let cardCategory = cards[i].getAttribute('data-category');
                
                if (category === 'all' || category === cardCategory) {
                    cards[i].style.display = "flex"; // Gunakan flex agar layout card tetap benar
                    cards[i].style.opacity = '0';
                    setTimeout(() => cards[i].style.opacity = '1', 100);
                } else {
                    cards[i].style.display = "none";
                }
            }
        }
    </script>
        <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h3>OMAH KERANG</h3>
                    <p>Warung Seafood dengan cita rasa istimewa. Nikmati kelezatan seafood segar.</p>
                </div>
                <div class="footer-col">
                    <h3>Kontak & Lokasi</h3>
                    <div class="contact-row"><i class="fa-solid fa-phone"></i><span>+62 857-2978-4951</span></div>
                    <div class="contact-row"><i class="fa-solid fa-location-dot"></i><span>Jl. Pande Besi, Kec. Kapas, Kabupaten Bojonegoro, Jawa Timur.</span></div>
                </div>
                <div class="footer-col">
                    <h3>Jam Operasional</h3>
                    <div class="contact-row"><i class="fa-regular fa-clock"></i><span>Senin - Jumat 10.00 - 16.00</span></div>
                </div>
            </div>
            <hr class="footer-line">
            <div class="footer-bottom">
                <p>&copy; 2025 Omah Kerang - Warung Seafood. All rights reserved.</p>
                 <div class="social-icons">
                    <a href="https://www.instagram.com/omahkerang.id?igsh=c2R1aGF2Y2VpdW03" class="social-btn ig"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.facebook.com/share/17i8A8j58V/" class="social-btn fb"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.tiktok.com/@omahkerang.id?_r=1&_t=ZS-91rE5F7aF0e" class="social-btn tt"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
        </div>
    </footer>


</body>
</html>