<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Omah Kerang</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <section class="login-split-screen">
        
        <div class="login-visual-side">
            <div class="visual-overlay"></div>
            <div class="visual-bg" style="background-image: url('{{ asset('img/gallery-1.jpg') }}');"></div>
            
            <div class="visual-content">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Omah Kerang" class="login-logo-img">
                <h1 class="visual-title">OMAH KERANG</h1>
                <p class="visual-desc">Sistem Manajemen Restoran & Pelayanan Pelanggan</p>
                <div class="visual-line"></div>
                <p class="visual-quote">"Rasa Autentik, Manajemen Terbaik"</p>
            </div>
        </div>

        <div class="login-form-side">
            <div class="form-wrapper">
                
                <div class="form-header">
                    <h2 class="welcome-text">Selamat Datang</h2>
                    <p class="sub-welcome">Silakan masuk untuk mengelola restoran.</p>
                </div>

                <form action="{{ route('admin.login.submit') }}" method="POST">
    
    @csrf <div class="input-group-login">
        <label for="username">Username</label>
        <div class="input-field">
            <i class="fa-regular fa-user"></i>
            <input type="text" id="username" name="username" placeholder="Masukkan ID Admin" required>
        </div>
    </div>

    <div class="input-group-login">
        <label for="password">Password</label>
        <div class="input-field">
            <i class="fa-solid fa-lock"></i>
            <input type="password" id="password" name="password" placeholder="Masukkan Kata Sandi" required>
        </div>
    </div>

                    <button type="submit" class="btn-login-admin">
                        MASUK DASHBOARD <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </button>

                </form>

                <div class="form-footer">
                    <p>&copy; 2025 Omah Kerang Technology.</p>
                </div>

            </div>
        </div>

    </section>

</body>
</html>