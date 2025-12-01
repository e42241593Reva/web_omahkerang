<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Omah Kerang</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* 1. Kunci Navbar di Atas */
        .main-header {
            position: fixed !important; /* Memaksa diam di tempat */
            top: 0;
            left: 0;
            width: 100%;
            height: 80px; /* Tinggi navbar */
            background-color: #ffffff; /* Wajib putih, biar gak transparan */
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); /* Bayangan */
            z-index: 9999; /* Pastikan selalu di lapisan paling depan */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* 2. Turunkan Konten Halaman */
        /* Karena navbar melayang, konten di bawahnya akan naik ketutupan. 
           Kita dorong body ke bawah setinggi navbar (80px) */
        body {
            padding-top: 80px;
        }

        /* Styling tambahan biar link navbar tetap rapi */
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
                <img src="{{ asset('img/logo.png') }}" alt="Omah Kerang" style="max-height: 50px;"> 
            </div>
            <nav>
                <ul>
                    <li><a href="/beranda" class="active">Beranda</a></li>
                    <li><a href="/menu">Menu</a></li>
                    <li><a href="/tentang">Tentang</a></li>
                    <li><a href="/galeri">Galeri</a></li>
                    <li><a href="/kontak">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="home-maroon-hero">
        <div class="maroon-bg-solid"></div>
        <div class="hero-pattern-overlay-maroon"></div>

        <div class="container relative-z">
            <div class="hero-wrapper-maroon">
                
                <div class="hero-text-maroon">
                    <h1 class="maroon-title-brand">OMAH KERANG</h1>
                    <p class="maroon-desc">
                        Nikmati kelezatan seafood segar dengan bumbu rahasia yang menggugah selera. 
                        Pengalaman kuliner seafood terbaik untuk Anda dan keluarga.
                    </p>
                    <div class="btn-wrapper-maroon">
                        <a href="/menu" class="btn-maroon-gold">
                            Lihat Menu Kami <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="hero-image-maroon">
                    <div class="glow-circle-maroon"></div>
                    <img src="{{ asset('img/kerangberanda.png') }}" alt="Seafood Spesial Omah Kerang" class="floating-dish-maroon">
                </div>

            </div>
        </div>
    </section>

    <section class="pencapaian">
        <div class="container">
            <div class="pencapaian-card">
                <h2>Pencapaian Kami</h2>
                <p class="subtitle">Perjalanan dan tonggak sejarah yang membentuk kami hingga saat ini</p>
                
                <div class="pencapaian-grid">
                    <div class="item">
                        <i class="fa-regular fa-calendar-days"></i>
                        <h3>2021</h3>
                        <h4>Tahun Berdiri</h4>
                        <p>Memulai perjalanan kuliner kami</p>
                    </div>
                    
                    <div class="item">
                        <i class="fa-solid fa-users-line"></i>
                        <h3>500+</h3>
                        <h4>Pelanggan Dilayani</h4>
                        <p>Menyajikan kebahagiaan disetiap piring</p>
                    </div>
                    
                    <div class="item">
                        <i class="fa-solid fa-utensils"></i>
                        <h3>5+</h3>
                        <h4>Menu Spesial</h4>
                        <p>Kreasi unik dari dapur terbaik kami</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="autentik">
        <div class="container autentik-container">
            
            <div class="image-collage">
                <div class="col-small">
                    <img src="{{ asset('img/suasanaberanda.png') }}" alt="Suasana Makan" class="img-top">
                    <img src="{{ asset('img/kerangijoberanda.png') }}" alt="kerang" class="img-bottom">
                </div>
                <div class="col-big">
                    <img src="{{ asset('img/seafoodberanda.png') }}" alt="seafood" class="img-tall">
                </div>
            </div>

            <div class="autentik-text">
                <h2>Surga Seafood dengan Rasa Autentik</h2>
                <p>
                    Berawal dari kecintaan pada masakan laut dan suasana makan yang akrab, 
                    Omah Kerang tumbuh menjadi tempat berkumpulnya keluarga untuk menikmati 
                    hidangan segar dan penuh rasa. Setiap piring yang kami sajikan memiliki 
                    cerita dan perhatian di dalamnya.
                </p>
                <a href="{{ route('tentang') }}" class="btn-primary">Selengkapnya</a>
            </div>

        </div>
    </section>

    <section class="menu-populer">
        <div class="container">
            <div class="section-title">
                <h2>Menu Populer</h2>
                <p>Pilihan favorit pelanggan kami</p>
            </div>

            <div class="menu-grid">
                
                <div class="menu-card">
                    <div class="card-img-wrapper">
                        <img src="{{ asset('img/ijoberanda.png') }}" alt="Kerang Ijo">
                    </div>
                    <div class="card-content">
                        <h3>Kerang Ijo</h3>
                        <p>Kerang ijo berdaging tebal dengan rasa gurih alami.</p>
                        <div class="card-footer">
                            <span class="price">Rp. 10.000</span>
                            <span class="rating"><i class="fa-solid fa-star"></i> 5</span>
                        </div>
                    </div>
                </div>

                <div class="menu-card">
                    <div class="card-img-wrapper">
                        <img src="{{ asset('img/kepitingberanda.png') }}" alt="Kepiting">
                    </div>
                    <div class="card-content">
                        <h3>Kepiting</h3>
                        <p>Kepiting segar berdaging manis dan tebal.</p>
                        <div class="card-footer">
                            <span class="price">Rp. 25.000</span>
                            <span class="rating"><i class="fa-solid fa-star"></i> 5</span>
                        </div>
                    </div>
                </div>

                <div class="menu-card">
                    <div class="card-img-wrapper">
                        <img src="{{ asset('img/daraberanda.png') }}" alt="Kerang Dara">
                    </div>
                    <div class="card-content">
                        <h3>Kerang Dara</h3>
                        <p>Kerang dara segar bertekstur lembut.</p>
                        <div class="card-footer">
                            <span class="price">Rp. 10.000</span>
                            <span class="rating"><i class="fa-solid fa-star"></i> 4.9</span>
                        </div>
                    </div>
                </div>

                <div class="menu-card">
                    <div class="card-img-wrapper">
                        <img src="{{ asset('img/udangberanda.png') }}" alt="Udang">
                    </div>
                    <div class="card-content">
                        <h3>Udang</h3>
                        <p>Udang segar bertekstur renyah dan manis alami.</p>
                        <div class="card-footer">
                            <span class="price">Rp. 15.000</span>
                            <span class="rating"><i class="fa-solid fa-star"></i> 4.8</span>
                        </div>
                    </div>
                </div>

                <div class="menu-card">
                    <div class="card-img-wrapper">
                        <img src="{{ asset('img/cumiberanda.png') }}" alt="Cumi-Cumi">
                    </div>
                    <div class="card-content">
                        <h3>Cumi-Cumi</h3>
                        <p>Cumi empuk dan juicy dengan bumbu khas.</p>
                        <div class="card-footer">
                            <span class="price">Rp. 15.000</span>
                            <span class="rating"><i class="fa-solid fa-star"></i> 4.8</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="komitmen">
        <div class="container">
            <div class="komitmen-box">
                <div class="komitmen-header">
                    <h2>Komitmen Kami</h2>
                    <p>Dedikasi kami untuk memberikan pengalaman kuliner yang tak terlupakan</p>
                </div>

                <div class="komitmen-grid">
                    <div class="komitmen-card">
                        <div class="icon-wrapper"><i class="fa-solid fa-book-open"></i></div>
                        <h3>Resep Istimewa</h3>
                        <p>Diolah dengan resep rahasia yang telah teruji.</p>
                    </div>

                    <div class="komitmen-card">
                        <div class="icon-wrapper"><i class="fa-regular fa-star"></i></div>
                        <h3>Bahan Segar</h3>
                        <p>Menggunakan seafood segar pilihan terbaik.</p>
                    </div>

                    <div class="komitmen-card">
                        <div class="icon-wrapper"><i class="fa-solid fa-clock-rotate-left"></i></div>
                        <h3>Layanan Cepat</h3>
                        <p>Pesanan disiapkan dengan cepat dan tepat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cerita-manis">
        <div class="container">
            <h2 class="title-manis">Cerita Manis</h2>
            
            <div class="slider-container">
                <div class="testimonial-track" id="track">
                    
                    <div class="testi-card">
                        <div class="testi-header">
                            <img src="{{ asset('img/revacantik.png') }}" alt="User 1">
                            <div class="testi-info">
                                <h3>Reva Cantik</h3>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            </div>
                        </div>
                        <p>"Vibes tempatnya homey dan nyaman. Seafood-nya segar, bumbunya bold dan balance."</p>
                    </div>

                    <div class="testi-card">
                        <div class="testi-header">
                            <img src="{{ asset('img/maria.png') }}" alt="User 2">
                            <div class="testi-info">
                                <h3>Maria Maksa</h3>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            </div>
                        </div>
                        <p>"Tempatnya cantik dan cozy. Kerang asam manisnya juara—segar dan nagih banget."</p>
                    </div>

                    <div class="testi-card">
                        <div class="testi-header">
                            <img src="{{ asset('img/revinka.png') }}" alt="User 3">
                            <div class="testi-info">
                                <h3>Sheyla Chan</h3>
                                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            </div>
                        </div>
                        <p>"Gak nyangka nemu seafood seenak ini. Udangnya gede-gede dan fresh banget."</p>
                    </div>
                    
                </div>
            </div>

            <div class="dots-container" id="dots">
                <button class="dot active" onclick="goToSlide(0)"></button>
                <button class="dot" onclick="goToSlide(1)"></button>
                <button class="dot" onclick="goToSlide(2)"></button>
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

    <script>
        const track = document.getElementById('track');
        const dots = document.getElementsByClassName('dot');
        
        function goToSlide(index) {
            for (let i = 0; i < dots.length; i++) {
                dots[i].classList.remove('active');
            }
            dots[index].classList.add('active');
            
            const isMobile = window.innerWidth <= 768;
            const slideWidth = isMobile ? 100 : 33.33; // Sesuaikan dengan lebar card
            
            track.style.transform = 'translateX(-' + (index * slideWidth) + '%)';
        }
    </script>
</body>
</html>