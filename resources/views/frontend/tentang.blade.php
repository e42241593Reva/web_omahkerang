<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Omah Kerang</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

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

    <header class="main-header">
        <div class="container nav-container">
            <div class="logo">
                <img src="{{ asset('img/logo.png') }}" alt="Omah Kerang"> 
            </div>
            <nav>
                <ul>
                    <li><a href="/beranda">Beranda</a></li>
                    <li><a href="/menu">Menu</a></li>
                    <li><a href="/tentang" class="active">Tentang</a></li>
                    <li><a href="/galeri">Galeri</a></li>
                    <li><a href="/kontak">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="about-hero-modern">
        
        <div class="about-bg-maroon"></div>

        <div class="container relative-z">
            <div class="about-modern-wrapper">
                
                <div class="about-image-box">
                    <div class="glow-circle-about"></div>
                    
                    <img src="{{ asset('img/tentang awal.png') }}" alt="Interior Omah Kerang" class="floating-about-img">
                </div>

                <div class="about-text-box">
                    <span class="modern-badge-line">EST. 2021</span>
                    <h1 class="about-modern-title">TENTANG <br> KAMI</h1>
                    <div class="gold-separator"></div>
                    <p class="about-modern-desc">
                        Lebih dari sekadar restoran seafood. Omah Kerang adalah tempat di mana cita rasa autentik bertemu dengan kehangatan suasana keluarga.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="story-section">
        <div class="container">
            <div class="story-wrapper">
                <div class="story-images">
                    <div class="img-col">
                        <img src="{{ asset('img/tentang 1.jpg') }}" alt="Masakan Kerang">
                    </div>
                    <div class="img-col">
                        <img src="{{ asset('img/tentang 3.png') }}" alt="Suasana Resto">
                    </div>
                </div>
                <div class="story-text">
                    <h3 class="script-subtitle">Tentang Kami</h3>
                    <h2 class="serif-title">Cerita di Balik Rasa</h2>
                    <p>
                        Omah Kerang adalah restoran keluarga yang menyajikan aneka hidangan laut segar dengan cita rasa khas nusantara. Kami mengutamakan bahan-bahan berkualitas dan pelayanan yang hangat agar setiap tamu merasakan pengalaman bersantap yang menyenangkan.
                    </p>
                    <p>
                        Setiap sajian di Omah Kerang menghadirkan cita rasa laut Indonesia dalam kehangatan suasana keluarga. Kami percaya bahwa makanan enak berawal dari bahan terbaik dan dimasak dengan hati.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="why-us">
        <div class="container">
            <h2 class="why-title">Mengapa Omah Kerang?</h2>
            <div class="why-grid">
                <div class="why-card">
                    <div class="icon-box"><i class="fa-solid fa-bag-shopping"></i></div>
                    <h3>Bahan Berkualitas</h3>
                    <p>Diolah dengan resep rahasia yang telah teruji kualitasnya.</p>
                </div>
                <div class="why-card">
                    <div class="icon-box"><i class="fa-solid fa-user-check"></i></div>
                    <h3>Bahan Segar</h3>
                    <p>Menggunakan seafood segar pilihan terbaik setiap harinya.</p>
                </div>
                <div class="why-card">
                    <div class="icon-box"><i class="fa-solid fa-medal"></i></div>
                    <h3>Cita Rasa Istimewa</h3>
                    <p>Resep rahasia yang telah diwariskan turun-temurun.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="journey-section">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="serif-title">Jejak Langkah</h2>
                <h1 class="main-journey-title">Perjalanan Omah Kerang</h1>
                <div class="title-line"></div>
            </div>
            <div class="timeline">
                <div class="timeline-item left">
                    <div class="timeline-marker"><span>2021</span></div>
                    <div class="timeline-content">
                        <h3>Awal Mula</h3>
                        <p>Kami memulai usaha seafood rumahan dengan resep keluarga dan komitmen pada kualitas rasa yang otentik.</p>
                    </div>
                </div>
                <div class="timeline-item right">
                    <div class="timeline-marker"><span>2022</span></div>
                    <div class="timeline-content">
                        <h3>Mulai Dikenal</h3>
                        <p>Usaha mulai dikenal luas. Kami menambah layanan pemesanan serta pengantaran online.</p>
                    </div>
                </div>
                <div class="timeline-item left">
                    <div class="timeline-marker"><span>2023</span></div>
                    <div class="timeline-content">
                        <h3>Ekspansi Layanan</h3>
                        <p>Kami mulai menerima pesanan catering untuk berbagai acara spesial dan kantor.</p>
                    </div>
                </div>
                <div class="timeline-item right">
                    <div class="timeline-marker"><span>2024</span></div>
                    <div class="timeline-content">
                        <h3>Inovasi Kemasan</h3>
                        <p>Berinovasi dengan kemasan higienis dan ramah lingkungan demi menjaga kualitas produk.</p>
                    </div>
                </div>
                <div class="timeline-item left">
                    <div class="timeline-marker"><span>2025</span></div>
                    <div class="timeline-content">
                        <h3>UMKM Terfavorit</h3>
                        <p>Berkembang menjadi salah satu UMKM seafood terfavorit dengan ratusan ulasan positif.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="hours-elegant">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="serif-title">Waktu Layanan</h2>
                <h1 class="main-journey-title">Jam Operasional</h1>
                <div class="title-line"></div>
            </div>
            <div class="hours-grid-elegant">
                <div class="time-card-elegant">
                    <div class="day-header">
                        <span class="day-name">Senin - Rabu</span>
                        <div class="gold-line"></div>
                    </div>
                    <div class="time-body-elegant">
                        <h2 class="time-range">15:00 - 22:00</h2>
                        <p class="time-desc">Weekday Vibes</p>
                    </div>
                </div>
                <div class="time-card-elegant closed-day">
                    <div class="day-header">
                        <span class="day-name">Kamis</span>
                        <div class="gold-line"></div>
                    </div>
                    <div class="time-body-elegant">
                        <div class="closed-icon"><i class="fa-solid fa-mug-hot"></i></div>
                        <h2 class="time-range closed-text">LIBUR</h2>
                        <p class="time-desc">Istirahat Sejenak</p>
                    </div>
                </div>
                <div class="time-card-elegant weekend-day">
                    <div class="day-header">
                        <span class="day-name">Jumat - Minggu</span>
                        <div class="gold-line"></div>
                    </div>
                    <div class="time-body-elegant">
                        <h2 class="time-range">16:00 - 23:00</h2>
                        <p class="time-desc">Weekend Seru</p>
                    </div>
                </div>
            </div>
            <div class="info-note-elegant text-center">
                <p>Kami siap menyambut kedatangan Anda dengan hidangan spesial.</p>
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
                    <div class="contact-row">
                        <i class="fa-solid fa-phone"></i>
                        <span>+62 857-2978-4951</span>
                    </div>
                    <div class="contact-row">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Jl. Pande Besi, Kec. Kapas, Kabupaten Bojonegoro, Jawa Timur.</span>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Jam Operasional</h3>
                    <div class="contact-row">
                        <i class="fa-regular fa-clock"></i>
                        <span>Senin - Jumat 10.00 - 16.00</span>
                    </div>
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