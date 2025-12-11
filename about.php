<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - TamExplore Sulawesi Selatan</title>
    <style>
        :root {
            --maroon: #800000;
            --red: #B22222;
            --gold: #FFD700;
            --light-gold: #FFF8DC;
            --dark: #2C2C2C;
            --white: #FFFFFF;
            --light-bg: #FFF5F5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            overflow-x: hidden;
            min-height: 100vh;
            padding-top: 80px; 
        }

        .image-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
        }

        .image-background img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: -1;
        }

        header {
            padding: 20px 0;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .logo {
            color: black;
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .logo-img {
            width: 70px;
            height: 70px;
            margin-top: 10px;
            margin-right: 12px;
            border-radius: 8px;
            object-fit: contain;
            transition: transform 0.3s ease;
            background-color: rgba(255, 255, 255, 0);
        }

        .logo:hover .logo-img {
            transform: scale(1.05);
        }

        .logo span {
            font-size: 1.3rem;
            letter-spacing: 0.5px;
            color: black;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 30px;
        }

        .nav-links a {
            color: #000000ff;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            color: #D32F2F;
            background: rgba(255, 255, 255, 0.15);
        }

        .button {
            display: flex;
            list-style: none;
            gap: 15px;
        }

        .login-btn, .register-btn {
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            border: 2px solid transparent;
            display: inline-block;
        }

        .login-btn {
            background-color: rgba(133, 20, 20, 0.95);
            color: #fff;
        }

        .login-btn:hover {
            background-color: rgba(255, 255, 255, 0.95);
            color: #D32F2F;
            transform: translateY(-2px);
            border-color: #D32F2F;
        }

        .register-btn {
            background-color: rgba(255, 255, 255, 0.85);
            color: #D32F2F;
        }

        .register-btn:hover {
            background-color: rgba(133, 20, 20, 0.95);
            color: #ffffff;
            transform: translateY(-2px);
            border-color: white;
        }

        .about-hero {
            background: linear-gradient(rgba(128, 0, 0, 0.9), rgba(178, 34, 34, 0.9)), 
                        url('asset/gambar1.jpeg');
            background-size: cover;
            background-position: center;
            padding: 120px 0 80px;
            text-align: center;
            color: white;
            margin-bottom: 60px;
            border-bottom: 5px solid var(--gold);
        }

        .about-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            color: var(--gold);
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
            letter-spacing: 1px;
        }

        .about-hero p {
            font-size: 1.3rem;
            max-width: 800px;
            margin: 0 auto;
            color: var(--light-gold);
            line-height: 1.6;
        }

        .about-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 80px;
        }

        .about-section {
            background: white;
            border-radius: 20px;
            padding: 50px;
            margin-bottom: 50px;
            box-shadow: 0 10px 30px rgba(128, 0, 0, 0.1);
            border: 2px solid var(--gold);
            transition: transform 0.3s ease;
        }

        .about-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(128, 0, 0, 0.15);
        }

        .section-title {
            font-size: 2.2rem;
            color: var(--maroon);
            margin-bottom: 25px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--maroon), var(--gold));
            border-radius: 2px;
        }

        .about-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 20px;
            text-align: justify;
        }

        .highlight {
            color: var(--maroon);
            font-weight: 700;
        }

        .gold-text {
            color: var(--gold);
            font-weight: 700;
        }

        .mission-vision {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin: 50px 0;
        }

        .mission-card, .vision-card {
            background: linear-gradient(145deg, #f8f8f8, #ffffff);
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(128, 0, 0, 0.08);
            border-top: 5px solid var(--gold);
            transition: all 0.3s ease;
        }

        .mission-card:hover, .vision-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(128, 0, 0, 0.15);
        }

        .mission-card h3, .vision-card h3 {
            font-size: 1.8rem;
            color: var(--maroon);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .mission-card p, .vision-card p {
            font-size: 1.05rem;
            line-height: 1.7;
            color: #666;
        }

        .team-section {
            margin-top: 60px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .team-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(128, 0, 0, 0.1);
            transition: all 0.3s ease;
            text-align: center;
            border: 2px solid transparent;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(128, 0, 0, 0.2);
            border-color: var(--gold);
        }

        .team-image {
            height: 200px;
            background: linear-gradient(135deg, var(--maroon), var(--red));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 4rem;
        }

        .team-content {
            padding: 25px;
        }

        .team-name {
            font-size: 1.3rem;
            color: var(--maroon);
            margin-bottom: 5px;
            font-weight: 700;
        }

        .team-role {
            color: var(--red);
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }

        .team-desc {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .value-card {
            background: white;
            border-radius: 15px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(128, 0, 0, 0.08);
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .value-card:hover {
            transform: translateY(-5px);
            border-color: var(--gold);
            box-shadow: 0 10px 25px rgba(128, 0, 0, 0.15);
        }

        .value-icon {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 20px;
            display: inline-block;
            width: 70px;
            height: 70px;
            line-height: 70px;
            background: linear-gradient(135deg, rgba(128, 0, 0, 0.1), rgba(178, 34, 34, 0.1));
            border-radius: 50%;
            border: 2px solid var(--gold);
        }

        .value-title {
            font-size: 1.2rem;
            color: var(--maroon);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .value-desc {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        footer {
            background: linear-gradient(135deg, #400000 0%, var(--maroon) 50%, #300000 100%);
            color: white;
            padding: 60px 0 30px;
            border-top: 5px solid var(--gold);
            margin-top: 80px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 50px;
        }

        .footer-section h3 {
            font-size: 1.4rem;
            margin-bottom: 25px;
            color: var(--gold);
            position: relative;
            padding-bottom: 10px;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--gold);
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 12px;
        }

        .footer-section ul li a {
            color: #ddd;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-section ul li a:hover {
            color: var(--gold);
            transform: translateX(5px);
        }

        .follow-section {
            margin-top: 10px;
        }

        .follow-section p {
            color: #ddd;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .social-logos {
            display: flex;
            gap: 12px;
            justify-content: flex-start;
            flex-wrap: wrap;
        }

        .social-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 18px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid rgba(255, 215, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .social-circle::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s;
        }

        .social-circle:hover::before {
            left: 100%;
        }

        .social-circle:hover {
            background: var(--gold);
            color: var(--maroon);
            transform: translateY(-5px) rotate(5deg);
            border-color: var(--gold);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }

        .social-circle:nth-child(1):hover {
            background: #E1306C;
            color: white;
        }

        .social-circle:nth-child(2):hover {
            background: #1877F2;
            color: white;
        }

        .social-circle:nth-child(3):hover {
            background: #1DA1F2;
            color: white;
        }

        .social-circle:nth-child(4):hover {
            background: #FF0000;
            color: white;
        }

        .social-circle i {
            transition: transform 0.3s;
        }

        .social-circle:hover i {
            transform: scale(1.2);
        }

        .footer-divider {
            border: none;
            border-top: 2px solid rgba(255, 215, 0, 0.3);
            margin: 40px auto;
            max-width: 1200px;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .footer-info p {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 10px;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .footer-info strong {
            color: var(--gold);
            font-size: 1rem;
        }

        .copyright {
            text-align: center;
            margin-top: 40px;
            padding-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }

        .copyright a {
            color: var(--gold);
            text-decoration: none;
            transition: all 0.3s;
            margin: 0 8px;
        }

        .copyright a:hover {
            color: white;
            text-decoration: underline;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1024px) {
            .about-hero h1 {
                font-size: 2.8rem;
            }
            
            .mission-vision {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .about-hero {
                padding: 100px 0 60px;
            }
            
            .about-hero h1 {
                font-size: 2.2rem;
            }
            
            .about-hero p {
                font-size: 1.1rem;
            }
            
            .about-section {
                padding: 30px;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .about-text {
                font-size: 1rem;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 40px;
            }
            
            .footer-section h3::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .social-logos {
                justify-content: center;
            }
            
            .follow-section p {
                text-align: center;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding-top: 70px;
            }
            
            .about-hero {
                padding: 80px 0 40px;
            }
            
            .about-hero h1 {
                font-size: 1.8rem;
            }
            
            .mission-card, .vision-card {
                padding: 30px 20px;
            }
            
            .team-grid, .values-grid {
                grid-template-columns: 1fr;
            }
            
            .social-circle {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">
                <img src="asset/Untitled design (5).png" alt="Logo Sulawesi Selatan" class="logo-img">
                <span>TamExplore</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php" class="active">About</a></li>
                <li><a href="destinasi.php">Destination</a></li>
                <li><a href="#">Budaya</a></li>
            </ul>
            <ul class="button">
                <li><a href="login.php" class="login-btn">Login</a></li>
                <li><a href="register.php" class="register-btn">Register</a></li>
            </ul>
        </nav>
    </header>

    <section class="about-hero">
        <div class="about-content">
            <h1>Tentang TamExplore</h1>
            <p>Menjadi jembatan penghubung antara keindahan Sulawesi Selatan dengan dunia, memperkenalkan kekayaan alam, budaya, dan keramahan masyarakatnya.</p>
        </div>
    </section>

    <main class="about-content">
        <section class="about-section">
            <h2 class="section-title">Siapa Kami?</h2>
            <p class="about-text">
                <span class="highlight">TamExplore</span> adalah platform pariwisata resmi Provinsi Sulawesi Selatan yang didedikasikan untuk mempromosikan dan mengembangkan potensi wisata di wilayah ini. Kami hadir sebagai solusi digital yang komprehensif bagi wisatawan lokal maupun mancanegara yang ingin mengeksplorasi keindahan Sulawesi Selatan.
            </p>
            <p class="about-text">
                Didirikan pada tahun 2023, TamExplore lahir dari visi untuk menciptakan ekosistem pariwisata yang terintegrasi, berkelanjutan, dan memberikan pengalaman terbaik bagi setiap pengunjung. Kami percaya bahwa Sulawesi Selatan bukan hanya sekadar destinasi, tetapi sebuah pengalaman hidup yang mengubah perspektif.
            </p>
            <p class="about-text">
                Dengan tagline <span class="gold-text">"Jelajahi Jiwa Petualang di Sulawesi Selatan"</span>, kami mengajak setiap pengunjung untuk tidak hanya melihat, tetapi merasakan dan menghayati setiap momen di tanah Sulawesi Selatan yang penuh kejutan.
            </p>
        </section>

        <div class="mission-vision">
            <div class="mission-card">
                <h3><i class="fas fa-bullseye"></i> Misi Kami</h3>
                <p>Memperkenalkan keindahan alam, budaya, dan kuliner Sulawesi Selatan kepada dunia melalui platform digital yang inovatif dan informatif. Membangun jaringan kolaborasi dengan pelaku pariwisata lokal untuk menciptakan pengalaman wisata yang autentik dan berkelanjutan.</p>
            </div>
            
            <div class="vision-card">
                <h3><i class="fas fa-eye"></i> Visi Kami</h3>
                <p>Menjadi platform referensi utama pariwisata Sulawesi Selatan yang diakui secara nasional dan internasional, serta menjadi katalisator pertumbuhan ekonomi kreatif berbasis pariwisata di wilayah Sulawesi Selatan.</p>
            </div>
        </div>

        <section class="about-section">
            <h2 class="section-title">Nilai-Nilai Kami</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3 class="value-title">Kolaborasi</h3>
                    <p class="value-desc">Bekerja sama dengan masyarakat lokal dan pelaku pariwisata untuk menciptakan manfaat bersama.</p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3 class="value-title">Keberlanjutan</h3>
                    <p class="value-desc">Mempromosikan pariwisata yang ramah lingkungan dan mendukung pelestarian alam.</p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3 class="value-title">Kualitas</h3>
                    <p class="value-desc">Menjamin informasi yang akurat dan pengalaman wisata yang berkualitas tinggi.</p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="value-title">Keramahan</h3>
                    <p class="value-desc">Mencerminkan keramahan khas masyarakat Sulawesi Selatan dalam setiap layanan.</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Navigasi</h3>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="destinasi.php"><i class="fas fa-map-marked-alt"></i> Destinasi</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle"></i> Tentang Kami</a></li>
                    <li><a href="#"><i class="fas fa-landmark"></i> Budaya</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Kontak Kami</h3>
                <ul>
                    <li><a href="tel:+6283124567890"><i class="fas fa-phone"></i> (0831) 24567890</a></li>
                    <li><a href="mailto:info@tamexploresulsel.id"><i class="fas fa-envelope"></i> info@tamexploresulsel.id</a></li>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> Jl. Jenderal Sudirman No. 23, Makassar</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Ikuti Kami</h3>
                <div class="follow-section">
                    <p>Jangan lewatkan update terbaru tentang destinasi wisata Sulawesi Selatan</p>
                    <div class="social-logos">
                        <div class="social-circle">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <div class="social-circle">
                            <i class="fab fa-facebook-f"></i>
                        </div>
                        <div class="social-circle">
                            <i class="fab fa-twitter"></i>
                        </div>
                        <div class="social-circle">
                            <i class="fab fa-youtube"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            <div class="footer-info">
                <div>
                    <p><strong>TamExplore Sulawesi Selatan</strong></p>
                    <p>Platform resmi pariwisata Provinsi Sulawesi Selatan yang memberikan informasi lengkap tentang destinasi wisata, budaya, dan kuliner khas Sulsel.</p>
                </div>
                <div>
                    <p><strong>Jam Operasional:</strong></p>
                    <p>Senin - Jumat: 08:00 - 17:00 WITA</p>
                    <p>Sabtu: 08:00 - 14:00 WITA</p>
                    <p>Minggu & Hari Libur: Tutup</p>
                </div>
            </div>
        </div>

        <div class="copyright">
            <p>&copy; 2025 TamExplore Sulawesi Selatan. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.padding = '10px 0';
                header.style.boxShadow = '0 5px 20px rgba(128, 0, 0, 0.5)';
            } else {
                header.style.padding = '15px 0';
                header.style.boxShadow = '0 5px 20px rgba(128, 0, 0, 0.3)';
            }
        });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        document.querySelectorAll('.about-section, .mission-card, .vision-card, .team-card, .value-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = this.classList.contains('mission-card') || this.classList.contains('vision-card') 
                    ? 'translateY(-10px)' 
                    : this.classList.contains('value-card')
                    ? 'translateY(-5px)'
                    : 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        const logoImg = document.querySelector('.logo-img');
        logoImg.addEventListener('error', function() {
            console.log('Logo gagal dimuat');
            this.style.display = 'none';
            const logoPlaceholder = document.createElement('div');
            logoPlaceholder.className = 'logo-placeholder';
            logoPlaceholder.textContent = 'TE';
            logoPlaceholder.style.width = '60px';
            logoPlaceholder.style.height = '60px';
            logoPlaceholder.style.background = 'linear-gradient(135deg, var(--maroon), var(--red))';
            logoPlaceholder.style.borderRadius = '8px';
            logoPlaceholder.style.display = 'flex';
            logoPlaceholder.style.alignItems = 'center';
            logoPlaceholder.style.justifyContent = 'center';
            logoPlaceholder.style.color = 'var(--gold)';
            logoPlaceholder.style.fontWeight = 'bold';
            logoPlaceholder.style.marginRight = '12px';
            logoPlaceholder.style.fontSize = '1.5rem';
            logoPlaceholder.style.border = '2px solid var(--gold)';
            
            this.parentElement.insertBefore(logoPlaceholder, this);
        });
    </script>
</body>
</html>