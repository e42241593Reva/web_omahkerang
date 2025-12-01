<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - Omah Kerang</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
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

    <header class="main-header">
        <div class="container nav-container">
            <div class="logo">
                <img src="{{ asset('img/logo.png') }}" alt="Omah Kerang" style="max-height: 50px;"> 
            </div>
            <nav>
                <ul>
                    <li><a href="/beranda">Beranda</a></li>
                    <li><a href="/menu">Menu</a></li>
                    <li><a href="/tentang">Tentang</a></li>
                    <li><a href="/galeri">Galeri</a></li>
                    <li><a href="/kontak" class="active">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="contact-hero-maroon-gold">
        <div class="hero-content-luxury">
            <span class="luxury-subtitle">Perlu Info Lebih Lanjut?</span>
            <h1 class="luxury-title-gold">HUBUNGI KAMI</h1>
            <div class="luxury-divider-gold"></div>
            <p class="luxury-description">
                Kami siap memberikan informasi yang Anda perlukan.
            </p>
        </div>
    </section>

    <section class="contact-glass-section">
        <div class="container">
            <div class="contact-wrapper-glass">
                
                <div class="contact-visual-glass">
                    <div class="polaroid p-glass-1">
                        <img src="{{ asset('img/suasanapelanggan.png') }}" alt="Lokasi Omah Kerang">
                    </div>
                    <div class="polaroid p-glass-2">
                        <img src="{{ asset('img/suasanaberanda.png') }}" alt="Interior">
                    </div>

                    <div class="visual-text-glass">
                        <h2 class="serif-title">Lokasi &<br>Suasana</h2>
                        <div class="info-list-glass">
                            <div class="item-glass">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>Jl. Pande Besi, Kec. Kapas, Kabupaten Bojonegoro, Jawa Timur.</p>
                            </div>
                            <div class="item-glass">
                                <i class="fa-brands fa-whatsapp"></i>
                                <p>+62 857-2978-4951</p>
                            </div>
                            <div class="item-glass">
                                <i class="fa-regular fa-envelope"></i>
                                <p>halo@omahkerang.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-box-glass">
    <form onsubmit="kirimKeWhatsapp(event)">
        
        <h3 class="form-heading-glass" style="color: #333; font-family: 'Playfair Display'; font-size: 2rem; margin-bottom: 10px;">Kirim Pesan</h3>
        <p class="form-sub-glass" style="color: #666; margin-bottom: 30px;">Kami sangat menghargai setiap masukan Anda.</p>

        <div class="input-modern-glass" style="margin-bottom: 20px;">
            <input type="text" id="nama" class="form-control" required placeholder="Nama Lengkap" 
                   style="width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: 10px; background: #fff;">
        </div>

        <div class="input-modern-glass" style="margin-bottom: 20px;">
            <input type="text" id="nomor" class="form-control" required placeholder="Nomor WhatsApp" 
                   style="width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: 10px; background: #fff;">
        </div>

        <div class="input-modern-glass" style="margin-bottom: 20px;">
            <textarea id="pesan" rows="4" required placeholder="Tulis pesan atau pertanyaan Anda disini..." 
                      style="width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: 10px; background: #fff;"></textarea>
        </div>

        <button type="submit" class="btn-submit-glass" 
                style="background-color: #800000; color: white; border: none; padding: 15px 40px; border-radius: 50px; font-weight: bold; font-size: 1.1rem; cursor: pointer; transition: 0.3s; width: 100%;">
            Kirim Pesan <i class="fa-solid fa-paper-plane" style="margin-left: 10px;"></i>
        </button>

    </form>
</div>
<script>
    function kirimKeWhatsapp(e) {
        e.preventDefault(); // Mencegah halaman refresh

        // 1. Ambil Data dari Inputan
        const nama = document.getElementById('nama').value;
        const nomor = document.getElementById('nomor').value;
        const pesan = document.getElementById('pesan').value;

        // 2. NOMOR ADMIN (GANTI DENGAN NOMOR KAMU DISINI)
        const nomorAdmin = "6285729784951"; // Contoh: 62857xxxx (Pakai 62)

        // 3. Susun Pesan Biar Rapi
        // %0A artinya Enter (Garis baru)
        const text = `Halo Admin Omah Kerang, ada pesan baru nih:%0A%0A` +
                     `👤 *Nama:* ${nama}%0A` +
                     `📱 *Nomor WA:* ${nomor}%0A` +
                     `💬 *Pesan:* ${pesan}%0A%0A` +
                     `Mohon segera dibalas ya, terima kasih!`;

        // 4. Buka WhatsApp
        const url = `https://wa.me/6285729784951?text=Tulis%20pesanmu%20disini%3A%20%0A`;
        window.open(url, '_blank');
    }
</script>
</body>
</html>
            </div>
        </div>
    </section>

    <section class="map-section-gray">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.9602495634356!2d111.8821!3d-7.1500!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMDknMDAuMCJTIDExMcKwNTInNTUuNiJF!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid" 
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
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