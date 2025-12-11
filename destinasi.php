<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinasi Wisata - TamExplore Sulawesi Selatan</title>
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

        .destinasi-hero {
            background: linear-gradient(rgba(128, 0, 0, 0.8), rgba(178, 34, 34, 0.8)), 
                        url('asset/gambar1.jpeg');
            background-size: cover;
            background-position: center;
            padding: 100px 0 60px;
            text-align: center;
            color: white;
            margin-bottom: 50px;
            border-bottom: 5px solid var(--gold);
        }

        .destinasi-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            color: var(--gold);
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
            letter-spacing: 1px;
        }

        .destinasi-hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 30px;
            color: var(--light-gold);
            line-height: 1.6;
        }

        .filter-section {
            max-width: 1200px;
            margin: 0 auto 40px;
            padding: 0 20px;
        }

        .filter-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(128, 0, 0, 0.1);
            border: 2px solid var(--gold);
        }

        .filter-title {
            font-size: 1.5rem;
            color: var(--maroon);
            margin-bottom: 20px;
            text-align: center;
            font-weight: 700;
        }

        .filter-options {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .filter-btn {
            padding: 10px 25px;
            background: white;
            border: 2px solid var(--maroon);
            border-radius: 25px;
            color: var(--maroon);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-btn:hover {
            background: var(--maroon);
            color: white;
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: var(--maroon);
            color: white;
            border-color: var(--gold);
        }

        .main-content {
            min-height: 100vh;
            position: relative;
            padding: 0 0 80px;
        }

        .content-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .top-spots-section {
            margin-bottom: 80px;
        }

        .section-title {
            font-size: 2.5rem;
            color: var(--maroon);
            margin-bottom: 40px;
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
            width: 100px;
            height: 4px;
            background: linear-gradient(to right, var(--maroon), var(--gold));
            border-radius: 2px;
        }

        .spots-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .spot-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(128, 0, 0, 0.1);
            transition: all 0.4s ease;
            position: relative;
            border: 2px solid transparent;
        }

        .spot-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(128, 0, 0, 0.2);
            border-color: var(--gold);
        }

        .spot-image {
            height: 200px;
            position: relative;
            overflow: hidden;
        }

        .spot-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .spot-card:hover .spot-image img {
            transform: scale(1.1);
        }

        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(128, 0, 0, 0.7));
            padding: 15px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            text-align: center;
        }

        .spot-content {
            padding: 25px;
        }

        .spot-title {
            font-size: 1.4rem;
            color: var(--maroon);
            margin-bottom: 10px;
            font-weight: 700;
            line-height: 1.3;
        }

        .spot-location {
            color: #666;
            font-size: 1rem;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .location-detail {
            color: #888;
            font-size: 0.9rem;
            margin-top: 5px;
            line-height: 1.5;
        }

        .rating {
            color: var(--gold);
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .rating-score {
            color: var(--maroon);
            font-weight: 700;
            font-size: 1rem;
            margin-left: 8px;
        }

        .spot-price {
            color: var(--red);
            font-weight: 800;
            font-size: 1.3rem;
            margin-top: 15px;
            text-align: right;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 50px;
            gap: 10px;
        }

        .pagination-btn {
            padding: 12px 25px;
            background: var(--maroon);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 2px solid transparent;
        }

        .pagination-btn:hover {
            background: var(--red);
            transform: translateY(-2px);
            border-color: var(--gold);
        }

        .page-numbers {
            display: flex;
            gap: 10px;
        }

        .page-number {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 2px solid var(--maroon);
            border-radius: 50%;
            color: var(--maroon);
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }

        .page-number:hover {
            background: var(--maroon);
            color: white;
            transform: scale(1.1);
        }

        .page-number.active {
            background: var(--maroon);
            color: white;
            border-color: var(--gold);
        }

        footer {
            background: linear-gradient(135deg, #400000 0%, var(--maroon) 50%, #300000 100%);
            color: white;
            padding: 50px 0 25px;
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

        .social-logos {
            display: flex;
            gap: 20px;
            justify-content: flex-start;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .social-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid rgba(255, 215, 0, 0.3);
        }

        .social-circle:hover {
            background: var(--gold);
            color: var(--maroon);
            transform: translateY(-5px) scale(1.1);
            border-color: var(--gold);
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

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (max-width: 1024px) {
            .spots-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }
            
            .destinasi-hero h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .destinasi-hero h1 {
                font-size: 2.2rem;
            }
            
            .destinasi-hero p {
                font-size: 1rem;
            }
            
            .button {
                flex-direction: column;
                gap: 10px;
            }
            
            .section-title {
                font-size: 2rem;
                margin-bottom: 30px;
            }
            
            .spots-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 40px;
            }
            
            .social-logos {
                justify-content: center;
            }
            
            .footer-section h3::after {
                left: 50%;
                transform: translateX(-50%);
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding-top: 70px;
            }
            
            .destinasi-hero {
                padding: 80px 0 40px;
            }
            
            .destinasi-hero h1 {
                font-size: 1.8rem;
            }
            
            .filter-btn {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
            
            .logo-img {
                width: 45px;
                height: 45px;
            }
            
            .logo span {
                font-size: 1.2rem;
            }
            
            .login-btn, .register-btn {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <nav>
            <a href="#" class="logo">
                <img src="asset/Untitled design (5).png" alt="Logo Sulawesi Selatan" class="logo-img">
                <span>TamExplore</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="destinasi.php">Destination</a></li>
            </ul>
            <ul class="button">
                <li><a href="login.php" class="login-btn">Login</a></li>
                <li><a href="register.php" class="register-btn">Register</a></li>
            </ul>
        </nav>
    </header>

    <section class="destinasi-hero">
        <div class="content-wrapper">
            <h1>Destinasi Wisata Sulawesi Selatan</h1>
            <p>Jelajahi keindahan alam, budaya, dan sejarah yang mempesona dari Sulawesi Selatan. Temukan pengalaman tak terlupakan di setiap sudut provinsi ini.</p>
        </div>
    </section>

    <section class="filter-section">
        <div class="filter-container">
            <h2 class="filter-title">Filter Destinasi</h2>
            <div class="filter-options">
                <button class="filter-btn active">Semua</button>
                <button class="filter-btn">Pantai</button>
                <button class="filter-btn">Gunung</button>
                <button class="filter-btn">Sejarah</button>
                <button class="filter-btn">Kuliner</button>
                <button class="filter-btn">Budaya</button>
            </div>
        </div>
    </section>

    <main class="main-content">
        <div class="content-wrapper">

            <section class="top-spots-section">
                <h2 class="section-title">Destinasi Unggulan</h2>
                <div class="spots-grid">
                    <div class="spot-card">
                        <div class="spot-image">
                            <img src="asset/Losari Beach, Makassar.jpg" alt="Pantai Losari">
                            <div class="image-overlay">Pantai Losari</div>
                        </div>
                        <div class="spot-content">
                            <h3 class="spot-title">Pantai Losari</h3>
                            <div class="spot-location">
                                <div><i class="fas fa-map-marker-alt"></i> Makassar</div>
                                <div class="location-detail">Icon kota Makassar dengan sunset terkenal dan berbagai kuliner khas</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span class="rating-score">4.5 (1,200 review)</span>
                            </div>
                            <div class="spot-price">Rp 15.000</div>
                        </div>
                    </div>

                    <div class="spot-card">
                        <div class="spot-image">
                            <img src="asset/tanjung bira.jpg" alt="Tanjung Bira">
                            <div class="image-overlay">Tanjung Bira</div>
                        </div>
                        <div class="spot-content">
                            <h3 class="spot-title">Tanjung Bira</h3>
                            <div class="spot-location">
                                <div><i class="fas fa-map-marker-alt"></i> Bulukumba</div>
                                <div class="location-detail">Pantai dengan pasir putih dan air laut jernih yang mempesona</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="rating-score">5.0 (850 review)</span>
                            </div>
                            <div class="spot-price">Rp 20.000</div>
                        </div>
                    </div>

                    <div class="spot-card">
                        <div class="spot-image">
                            <img src="asset/Samalona Beach - SulSel.jpg" alt="Pulau Samalona">
                            <div class="image-overlay">Pulau Samalona</div>
                        </div>
                        <div class="spot-content">
                            <h3 class="spot-title">Pulau Samalona</h3>
                            <div class="spot-location">
                                <div><i class="fas fa-map-marker-alt"></i> Kepulauan Makassar</div>
                                <div class="location-detail">Pulau kecil dengan keindahan bawah laut yang luar biasa untuk snorkeling</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span class="rating-score">4.7 (980 review)</span>
                            </div>
                            <div class="spot-price">Rp 150.000</div>
                        </div>
                    </div>

                    <div class="spot-card">
                        <div class="spot-image">
                            <img src="asset/benteng.jpg" alt="Benteng Rotterdam">
                            <div class="image-overlay">Benteng Rotterdam</div>
                        </div>
                        <div class="spot-content">
                            <h3 class="spot-title">Benteng Rotterdam</h3>
                            <div class="spot-location">
                                <div><i class="fas fa-map-marker-alt"></i> Makassar</div>
                                <div class="location-detail">Benteng peninggalan kolonial Belanda dengan arsitektur yang terpelihara</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                                <span class="rating-score">4.0 (650 review)</span>
                            </div>
                            <div class="spot-price">Rp 25.000</div>
                        </div>
                    </div>

                    <div class="spot-card">
                        <div class="spot-image">
                            <img src="asset/Malino.jpg" alt="Malino">
                            <div class="image-overlay">Malino</div>
                        </div>
                        <div class="spot-content">
                            <h3 class="spot-title">Malino</h3>
                            <div class="spot-location">
                                <div><i class="fas fa-map-marker-alt"></i> Gowa</div>
                                <div class="location-detail">Kawasan pegunungan dengan udara sejuk dan pemandangan alam yang indah</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span class="rating-score">4.6 (1,100 review)</span>
                            </div>
                            <div class="spot-price">Rp 30.000</div>
                        </div>
                    </div>

                    <div class="spot-card">
                        <div class="spot-image">
                            <img src="asset/Kayangan Island, Coron Palawan.jpg" alt="Pulau Kayangan">
                            <div class="image-overlay">Pulau Kayangan</div>
                        </div>
                        <div class="spot-content">
                            <h3 class="spot-title">Pulau Kayangan</h3>
                            <div class="spot-location">
                                <div><i class="fas fa-map-marker-alt"></i> Makassar</div>
                                <div class="location-detail">Pulau kecil dengan pantai pasir putih dan air laut yang jernih</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="rating-score">5.0 (920 review)</span>
                            </div>
                            <div class="spot-price">Rp 200.000</div>
                        </div>
                    </div>

                    <div class="spot-card">
                        <div class="spot-image">
                            <img src="asset/Bantimurung National Park.jpg" alt="Bantimurung">
                            <div class="image-overlay">Taman Nasional Bantimurung</div>
                        </div>
                        <div class="spot-content">
                            <h3 class="spot-title">Taman Nasional Bantimurung</h3>
                            <div class="spot-location">
                                <div><i class="fas fa-map-marker-alt"></i> Maros</div>
                                <div class="location-detail">Kerajaan kupu-kupu dengan air terjun yang indah</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                                <span class="rating-score">4.2 (780 review)</span>
                            </div>
                            <div class="spot-price">Rp 35.000</div>
                        </div>
                    </div>

                    <div class="spot-card">
                        <div class="spot-image">
                            <img src="asset/Rammang-Rammang.jpg" alt="Rammang-Rammang">
                            <div class="image-overlay">Rammang-Rammang</div>
                        </div>
                        <div class="spot-content">
                            <h3 class="spot-title">Rammang-Rammang</h3>
                            <div class="spot-location">
                                <div><i class="fas fa-map-marker-alt"></i> Maros</div>
                                <div class="location-detail">Kawasan karst terbesar ketiga di dunia dengan keindahan alam luar biasa</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span class="rating-score">4.8 (1,350 review)</span>
                            </div>
                            <div class="spot-price">Rp 50.000</div>
                        </div>
                    </div>
                </div>

                <div class="pagination">
                    <button class="pagination-btn"><i class="fas fa-chevron-left"></i> Sebelumnya</button>
                    <div class="page-numbers">
                        <span class="page-number active">1</span>
                        <span class="page-number">2</span>
                        <span class="page-number">3</span>
                        <span class="page-number">4</span>
                        <span class="page-number">5</span>
                    </div>
                    <button class="pagination-btn">Selanjutnya <i class="fas fa-chevron-right"></i></button>
                </div>
            </section>

        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Navigasi</h3>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="destinasi.php"><i class="fas fa-map-marked-alt"></i> Destinasi</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle"></i> Tentang Kami</a></li>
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
            <p>&copy; 2025 TamExplore Sulawesi Selatan. All rights reserved. | <a href="#" style="color: var(--gold);">Privacy Policy</a> | <a href="#" style="color: var(--gold);">Terms of Service</a></p>
        </div>
    </footer>

    <script>
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => {
                    b.classList.remove('active');
                });
                this.classList.add('active');
                
                console.log('Filter:', this.textContent);
            });
        });

        document.querySelectorAll('.page-number').forEach(page => {
            page.addEventListener('click', function() {
                document.querySelectorAll('.page-number').forEach(p => {
                    p.classList.remove('active');
                });
                this.classList.add('active');
                
                console.log('Go to page:', this.textContent);
            });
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

        document.querySelectorAll('.spot-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>