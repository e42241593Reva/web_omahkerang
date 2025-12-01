<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - Omah Kerang</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* 1. Navbar Fixed */
        .main-header {
            position: fixed !important;
            top: 0; left: 0; width: 100%; height: 80px;
            background-color: #ffffff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            z-index: 9999;
            display: flex; align-items: center; justify-content: center;
        }

        /* 2. Body turun */
        body { padding-top: 80px; }

        .nav-container {
            height: 100%;
            display: flex; justify-content: space-between; align-items: center;
        }

        /* 3. Grid Galeri */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr); 
            gap: 30px; 
            padding-bottom: 50px;
        }

        .gallery-item {
            position: relative;
            border-radius: 15px;
            overflow: hidden; 
            height: 350px; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            background-color: #eee;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        .gallery-item img {
            width: 100%; height: 100%;
            object-fit: cover; object-position: center;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img { transform: scale(1.1); }

        .overlay-content {
            position: absolute; bottom: 0; left: 0; width: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 20px; color: white; opacity: 0;
            transform: translateY(20px); transition: all 0.3s ease;
        }

        .gallery-item:hover .overlay-content { opacity: 1; transform: translateY(0); }

        .text-box h3 {
            font-family: 'Playfair Display', serif; font-size: 1.2rem;
            margin: 0; color: #ffc107;
        }

        @media (max-width: 992px) { .gallery-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 576px) { .gallery-grid { grid-template-columns: 1fr; } }

        .empty-state {
            grid-column: 1 / -1; text-align: center; padding: 50px;
            background: #f9f9f9; border-radius: 15px; color: #888;
        }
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
                    <li><a href="/beranda">Beranda</a></li>
                    <li><a href="/menu">Menu</a></li>
                    <li><a href="/tentang">Tentang</a></li>
                    <li><a href="/galeri" class="active">Galeri</a></li>
                    <li><a href="/kontak">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="gallery-hero-innovative">
        <div class="hero-center-box" style="z-index: 10; position: relative;">
            
            <h3 class="script-subtitle" style="color: #ffc107 !important; opacity: 1 !important;">Keindahan Rasa</h3>
            
            <h1 class="hero-title" style="
                font-family: 'Playfair Display', serif; 
                font-size: 4rem; 
                font-weight: 800;
                letter-spacing: 5px; 
                margin-top: 5px; 
                margin-bottom: 10px;
                color: #ffc107 !important; /* Warna Emas */
                opacity: 1 !important;     /* Pasti Muncul */
                text-shadow: 2px 2px 4px rgba(0,0,0,0.1); /* Bayangan dikit biar tegas */
            ">
                GALERI
            </h1>
            
            <p style="color: #ffffff; opacity: 1 !important;">Menangkap kelezatan dan kehangatan dalam setiap bingkai.</p>
            
            <div class="scroll-indicator" style="margin-top: 30px;">
                <span style="background-color: #800000;"></span>
            </div>

        </div>

        <div class="float-card card-1"><img src="{{ asset('img/seafoodberanda.png') }}" alt="Foto 1"></div>
        <div class="float-card card-2"><img src="{{ asset('img/udanggaler1.png') }}" alt="Foto 2"></div>
        <div class="float-card card-3"><img src="{{ asset('img/keranggaler1.png') }}" alt="Foto 3"></div>
        <div class="float-card card-4"><img src="{{ asset('img/kepitinggaler1.png') }}" alt="Foto 4"></div>
    </section>

    <section class="gallery-content">
        <div class="container">
            <div class="gallery-grid">
                
                @forelse($galeris as $galeri)
                    <div class="gallery-item">
                        <img src="{{ asset('uploads/galeri/' . $galeri->foto) }}" alt="{{ $galeri->judul }}">
                        
                        <div class="overlay-content">
                            <div class="text-box">
                                <h3>{{ $galeri->judul }}</h3>
                                <p style="font-size: 0.8rem; opacity: 0.8;">
                                    <i class="fa-regular fa-clock"></i> {{ $galeri->created_at->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fa-regular fa-images" style="font-size: 3rem; margin-bottom: 10px;"></i>
                        <p>Belum ada foto momen yang diunggah.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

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