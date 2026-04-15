<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Absensi Siswa</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }

        /* Navbar */
        .navbar-landing {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-landing .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }

        .navbar-landing .logo img {
            width: 30px;
            height: 30px;
            border-radius: 8px;
        }

        .navbar-landing .nav-links {
            display: flex;
            gap: 15px;
        }

        .navbar-landing .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .navbar-landing .nav-links a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .navbar-landing .nav-links .btn-login {
            background-color: white;
            color: #667eea;
            font-weight: 600;
        }

        .navbar-landing .nav-links .btn-login:hover {
            background-color: #f0f0f0;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 30px;
            text-align: center;
            min-height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-content {
            max-width: 600px;
        }

        .hero-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.95;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .hero-buttons .btn {
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .hero-buttons .btn-primary-landing {
            background-color: white;
            color: #667eea;
        }

        .hero-buttons .btn-primary-landing:hover {
            background-color: #f0f0f0;
            transform: translateY(-2px);
        }

        /* Features Section */
        .features {
            padding: 80px 30px;
            background-color: #f5f7fa;
        }

        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .features h2 {
            text-align: center;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 60px;
            color: #333;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        /* About Section */
        .about {
            padding: 80px 30px;
            background-color: white;
        }

        .about-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .about-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .about-header h2 {
            font-size: 36px;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
        }

        .about-header p {
            font-size: 16px;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .about-content {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 40px;
            margin-bottom: 30px;
        }

        .about-content h3 {
            font-size: 22px;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .about-content h3 i {
            font-size: 28px;
        }

        .about-content p {
            color: #555;
            line-height: 1.8;
            margin-bottom: 10px;
        }

        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .about-item {
            background: white;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .about-item h4 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .about-item h4 i {
            color: #667eea;
            font-size: 20px;
        }

        .about-item p {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
            margin: 0;
        }

        /* Features Section */
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
        }

        .feature-card i {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .feature-card p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 30px;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .hero-buttons .btn {
                width: 100%;
            }

            .features h2 {
                font-size: 28px;
            }

            .about-header h2 {
                font-size: 28px;
            }

            .about-content {
                padding: 20px;
            }

            .about-grid {
                grid-template-columns: 1fr;
            }

            .navbar-landing .nav-links {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-landing d-flex justify-content-between align-items-center">
        <a href="/" class="logo">
            <img src="{{ asset('favicon.svg') }}" alt="Logo E-Absen Siswa">
            <span>E-Absen Siswa</span>
        </a>
        <div class="nav-links">
            <a href="#tentang">Tentang</a>
            <a href="#fitur">Fitur</a>
            <a href="{{ route('login') }}" class="btn-login">Login</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-icon">
                <i class="bi bi-bookmark-check"></i>
            </div>
            <h1>Sistem Informasi Absensi Siswa</h1>
            <p>Kelola data absensi siswa dengan mudah, cepat, dan efisien. Platform modern untuk sekolah Indonesia.</p>
            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn btn-primary-landing">
                    <i class="bi bi-box-arrow-in-right"></i> Login Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="tentang">
        <div class="about-container">
            <div class="about-header">
                <h2>Tentang Sistem Kami</h2>
                <p>Sistem Informasi Absensi Siswa adalah solusi digital modern yang dirancang khusus untuk memudahkan pengelolaan absensi di lingkungan pendidikan.</p>
            </div>

            <!-- Main About Content -->
            <div class="about-content">
                <h3>
                    <i class="bi bi-info-circle"></i>
                    Apa itu Sistem Informasi Absensi Siswa?
                </h3>
                <p>
                    Sistem Informasi Absensi Siswa adalah platform terintegrasi yang membantu sekolah dan institusi pendidikan dalam mengelola data kehadiran siswa secara digital, transparan, dan efisien. 
                    Dengan menggunakan teknologi web modern, sistem ini menghilangkan proses manual yang memakan waktu dan mengurangi kesalahan administrasi.
                </p>
                <p>
                    Dirancang dengan antarmuka yang user-friendly, sistem ini dapat digunakan oleh guru, wali kelas, dan administratif sekolah tanpa memerlukan pelatihan teknis yang rumit.
                </p>
            </div>

            <!-- Benefits Grid -->
            <h3 style="text-align: center; margin-bottom: 30px; color: #333;">Keuntungan Menggunakan Sistem Kami</h3>
            <div class="about-grid">
                <div class="about-item">
                    <h4>
                        <i class="bi bi-lightning-fill"></i>
                        Efisiensi Waktu
                    </h4>
                    <p>Proses pencatatan absensi yang lebih cepat dibandingkan metode manual, sehingga menghemat waktu pembelajaran.</p>
                </div>

                <div class="about-item">
                    <h4>
                        <i class="bi bi-shield-check"></i>
                        Akurasi Data
                    </h4>
                    <p>Mengurangi kesalahan pencatatan dan memastikan data absensi tersimpan secara aman dan terorganisir.</p>
                </div>

                <div class="about-item">
                    <h4>
                        <i class="bi bi-file-earmark-pdf"></i>
                        Laporan Otomatis
                    </h4>
                    <p>Menghasilkan laporan absensi yang komprehensif dan dapat di-export dalam format PDF untuk keperluan administratif.</p>
                </div>

                <div class="about-item">
                    <h4>
                        <i class="bi bi-cloud-check"></i>
                        Akses Fleksibel
                    </h4>
                    <p>Akses data absensi kapan saja dan dari mana saja melalui perangkat apa pun dengan koneksi internet.</p>
                </div>

                <div class="about-item">
                    <h4>
                        <i class="bi bi-graph-up"></i>
                        Analitik Mendalam
                    </h4>
                    <p>Dapatkan wawasan tentang pola kehadiran siswa dengan fitur analisis dan statistik yang detail.</p>
                </div>

                <div class="about-item">
                    <h4>
                        <i class="bi bi-lock-fill"></i>
                        Keamanan Terjamin
                    </h4>
                    <p>Sistem autentikasi dan enkripsi data memastikan informasi siswa terlindungi dari akses tidak sah.</p>
                </div>
            </div>

            <!-- Key Features -->
            <div class="about-content" style="margin-top: 40px;">
                <h3>
                    <i class="bi bi-star-fill"></i>
                    Fitur Utama Sistem
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div>
                        <h5 style="color: #667eea; font-weight: 600; margin-bottom: 10px;">📚 Manajemen Data Master</h5>
                        <p>Kelola data siswa, guru, kelas, dan mata pelajaran dalam satu dashboard terpusat dengan fitur search dan filter yang powerful.</p>
                    </div>
                    <div>
                        <h5 style="color: #667eea; font-weight: 600; margin-bottom: 10px;">✅ Input Absensi Real-time</h5>
                        <p>Catat kehadiran siswa per kelas dengan berbagai status (Hadir, Izin, Sakit, Alpha) secara real-time dan intuitif.</p>
                    </div>
                    <div>
                        <h5 style="color: #667eea; font-weight: 600; margin-bottom: 10px;">📊 Laporan Komprehensif</h5>
                        <p>Generate laporan absensi per siswa, per kelas, atau dalam periode tertentu dengan format yang rapi dan profesional.</p>
                    </div>
                    <div>
                        <h5 style="color: #667eea; font-weight: 600; margin-bottom: 10px;">🔐 Manajemen Akses</h5>
                        <p>Sistem hak akses berbasis role (Admin, Guru, Wali Kelas) untuk menjaga keamanan dan integritas data.</p>
                    </div>
                    <div>
                        <h5 style="color: #667eea; font-weight: 600; margin-bottom: 10px;">📱 Interface Responsif</h5>
                        <p>Dapat diakses dari desktop, tablet, dan smartphone dengan interface yang optimal untuk setiap perangkat.</p>
                    </div>
                    <div>
                        <h5 style="color: #667eea; font-weight: 600; margin-bottom: 10px;">⚙️ Manajemen Profil</h5>
                        <p>Pengguna dapat mengelola profil mereka sendiri termasuk mengubah password dengan sistem keamanan yang terpercaya.</p>
                    </div>
                </div>
            </div>

            <!-- Who Can Use -->
            <div class="about-content">
                <h3>
                    <i class="bi bi-people-fill"></i>
                    Siapa yang Dapat Menggunakan Sistem Ini?
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div style="background: white; padding: 20px; border-radius: 8px;">
                        <h5 style="color: #667eea; font-weight: 600; margin-bottom: 10px;">👨‍🏫 Guru Kelas</h5>
                        <p>Mencatat absensi siswa setiap hari dan memantau kehadiran kelas secara keseluruhan.</p>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 8px;">
                        <h5 style="color: #667eea; font-weight: 600; margin-bottom: 10px;">👨‍💼 Wali Kelas</h5>
                        <p>Melihat laporan absensi, memberikan disposisi, dan berkomunikasi dengan orang tua siswa terkait kehadiran.</p>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 8px;">
                        <h5 style="color: #667eea; font-weight: 600; margin-bottom: 10px;">💼 Administrasi Sekolah</h5>
                        <p>Mengelola seluruh data, membuat laporan analitik, dan mengawasi sistem keseluruhan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="fitur">
        <div class="features-container">
            <h2>Fitur Utama</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <i class="bi bi-people"></i>
                    <h3>Manajemen Siswa</h3>
                    <p>Kelola data seluruh siswa dengan fitur pencarian dan penyaringan. Simpan informasi lengkap mulai dari identitas, kelas, hingga riwayat kehadiran dalam satu sistem terpadu.</p>
                </div>
                <div class="feature-card">
                    <i class="bi bi-person-check"></i>
                    <h3>Input Absensi</h3>
                    <p>Catat kehadiran siswa per kelas dengan mudah. Pilih kelas, tanggal, dan status (Hadir/Izin/Sakit/Alpha) untuk setiap siswa dalam interface yang intuitif dan cepat.</p>
                </div>
                <div class="feature-card">
                    <i class="bi bi-file-earmark-pdf"></i>
                    <h3>Export Laporan</h3>
                    <p>Generate laporan absensi dalam format PDF dengan format profesional. Lakukan filtering berdasarkan kelas, bulan, atau periode tertentu sesuai kebutuhan Anda.</p>
                </div>
                <div class="feature-card">
                    <i class="bi bi-graph-up"></i>
                    <h3>Analisis Data</h3>
                    <p>Lihat statistik kehadiran siswa secara detail termasuk persentase kehadiran, pola penialangan, dan ringkasan status absensi untuk analisis lebih lanjut.</p>
                </div>
                <div class="feature-card">
                    <i class="bi bi-shield-lock"></i>
                    <h3>Keamanan Data</h3>
                    <p>Semua data dienkripsi dan dilindungi dengan sistem autentikasi berbasis role. Hanya pengguna yang berwenang yang dapat mengakses informasi sensitif siswa.</p>
                </div>
                <div class="feature-card">
                    <i class="bi bi-bell"></i>
                    <h3>Notifikasi</h3>
                    <p>Hasilkan pesan notifikasi untuk wali murid tentang kehadiran siswa. Fitur ini membantu meningkatkan transparansi dan komunikasi antara sekolah dengan orang tua.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Sistem Informasi Absensi Siswa. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
