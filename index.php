<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sulawesi Selatan - Explore</title>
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
            color: white;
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
            color: white;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 30px;
        }

        .nav-links a {
            color: #ffffff;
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero {
            height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
            animation: fadeInUp 1s ease;
            color: var(--gold);
            letter-spacing: 2px;
        }

        .hero h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            font-weight: 300;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);
            animation: fadeInUp 1s ease 0.3s both;
            color: var(--light-gold);
        }

        .hero h3:last-of-type {
            font-size: 1.5rem;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.9);
        }

        .explore-btn {
            background-color: transparent;
            color: var(--gold);
            border: 2px solid var(--gold);
            padding: 15px 50px;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 30px;
            animation: fadeInUp 1s ease 0.6s both;
        }

        .explore-btn:hover {
            background-color: var(--gold);
            color: var(--maroon);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .main-content {
            background: var(--light-bg);
            min-height: 100vh;
            position: relative;
            z-index: 1;
            padding: 80px 0;
            box-shadow: 0 -20px 50px rgba(0, 0, 0, 0.1);
        }

        .content-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .categories-section {
            margin-bottom: 60px;
        }

        .section-title {
            font-size: 2rem;
            color: var(--maroon);
            margin-bottom: 30px;
            text-align: center;
        }

        .categories-grid {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
            margin: 0 auto;
            max-width: 800px;
        }

        .category-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--maroon), var(--red));
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(128, 0, 0, 0.2);
            border: 2px solid var(--gold);
        }

        .category-circle:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(128, 0, 0, 0.3);
        }

        .category-circle i {
            font-size: 24px;
            margin-bottom: 6px;
            color: var(--gold);
        }

        .category-circle span {
            font-size: 11px;
            font-weight: 500;
            text-align: center;
            line-height: 1.2;
        }

        .top-spots-section {
            margin-bottom: 80px;
        }

        .spots-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .spot-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(128, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            border: 1px solid #E8E8E8;
        }

        .spot-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(128, 0, 0, 0.15);
            border-color: var(--gold);
        }

        .spot-image {
            height: 180px;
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
            transform: scale(1.05);
        }

        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(128, 0, 0, 0.5));
            padding: 10px;
            color: white;
            font-size: 14px;
            font-weight: 500;
        }

        .spot-content {
            padding: 20px;
        }

        .spot-title {
            font-size: 1.2rem;
            color: var(--maroon);
            margin-bottom: 5px;
            font-weight: 600;
            line-height: 1.3;
        }

        .spot-location {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .location-detail {
            color: #888;
            font-size: 0.85rem;
            margin-top: 2px;
        }

        .rating {
            color: var(--gold);
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .rating-score {
            color: var(--maroon);
            font-weight: 600;
            font-size: 0.95rem;
            margin-left: 5px;
        }

        .spot-price {
            color: var(--red);
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: 10px;
            text-align: right;
        }

        footer {
            background: linear-gradient(135deg, #400000 0%, var(--maroon) 50%, #300000 100%);
            color: white;
            padding: 60px 0 30px;
            border-top: 3px solid var(--gold);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer-section h3 {
            font-size: 1.3rem;
            margin-bottom: 25px;
            color: var(--gold);
            position: relative;
            padding-bottom: 12px;
            font-weight: 700;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--gold);
            border-radius: 2px;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 12px;
        }

        .footer-section ul li a {
            color: #e0e0e0;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-section ul li a:hover {
            color: var(--gold);
            transform: translateX(5px);
        }

        .footer-section ul li a i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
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
            border-top: 1px solid rgba(255, 215, 0, 0.25);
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
            margin-bottom: 30px;
        }

        .footer-info p {
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 10px;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .footer-info strong {
            color: var(--gold);
            font-weight: 600;
        }

        .copyright {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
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

        .carousel-section {
            padding: 60px 20px;
            background: linear-gradient(to bottom, var(--white), var(--light-bg));
            margin: 40px 0;
            border-radius: 20px;
        }

        .carousel-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .carousel-title {
            font-size: 2rem;
            text-align: center;
            margin-bottom: 20px;
            color: var(--maroon);
        }

        .carousel-subtitle {
            text-align: center;
            color: var(--red);
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .carousel-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            background: var(--white);
            padding: 40px;
            box-shadow: 0 10px 30px rgba(128, 0, 0, 0.1);
        }

        .carousel-track {
            display: flex;
            gap: 30px;
            transition: transform 0.5s ease;
        }

        .carousel-card {
            min-width: 350px;
            background: var(--white);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(128, 0, 0, 0.1);
            border-left: 5px solid var(--gold);
        }

        .carousel-card p {
            color: #555;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: var(--maroon);
            border: 2px solid var(--gold);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s;
            z-index: 10;
            color: var(--gold);
        }

        .carousel-nav:hover {
            background: var(--red);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .carousel-prev {
            left: -25px;
        }

        .carousel-next {
            right: -25px;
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
            .spots-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }
            
            .logo-img {
                width: 40px;
                height: 40px;
            }
            
            .logo span {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero h3 {
                font-size: 1.2rem;
            }
            
            .hero h3:last-of-type {
                font-size: 1.1rem;
            }
            
            .button {
                flex-direction: column;
                gap: 10px;
            }
            
            header {
                padding: 15px 0;
            }
            
            .logo-img {
                width: 35px;
                height: 35px;
                margin-right: 8px;
            }
            
            .logo span {
                font-size: 1.1rem;
            }
            
            .main-content {
                padding: 60px 0;
                border-radius: 30px 30px 0 0;
            }
            
            .section-title {
                font-size: 1.7rem;
                margin-bottom: 25px;
            }
            
            .categories-grid {
                gap: 20px;
            }
            
            .spots-grid {
                grid-template-columns: 1fr;
                gap: 20px;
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
            
            .carousel-card {
                min-width: 300px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding-top: 70px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero h3 {
                font-size: 1rem;
            }
            
            .hero h3:last-of-type {
                font-size: 0.9rem;
            }
            
            .explore-btn {
                padding: 12px 30px;
                font-size: 1rem;
            }
            
            .logo span {
                font-size: 1rem;
            }
            
            .logo-img {
                width: 30px;
                height: 30px;
            }
            
            .social-circle {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
            
            .footer-section h3 {
                font-size: 1.2rem;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="image-background">
        <img src="asset/gambar1.jpeg" 
             alt="Background Sulawesi Selatan">
    </div>
  
    <div class="overlay"></div>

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

    <div class="container">
        <section class="hero">
            <h1>SULAWESI SELATAN</h1>
            <h3>Jelajahi Jiwa Petualang di Sulawesi Selatan</h3>
            <h3>Temukan pesona keindahan alam, kuliner autentik, dan keramahan masyarakatnya yang hangat.</h3>
            <button class="explore-btn">Jelajahi Sekarang</button>
        </section>
    </div>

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
                                <div>Makassar</div>
                                <div class="location-detail">Icon kota Makassar dengan sunset terkenal</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span class="rating-score">4.5</span>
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
                                <div>Bulukumba</div>
                                <div class="location-detail">Kawasan pantai dengan udara sejuk</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="rating-score">5.0</span>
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
                                <div>Kepulauan Makassar</div>
                                <div class="location-detail">Pulau kecil dengan keindahan bawah laut</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span class="rating-score">4.7</span>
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
                                <div>Makassar</div>
                                <div class="location-detail">Benteng peninggalan kolonial Belanda</div>
                            </div>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                                <span class="rating-score">4.0</span>
                            </div>
                            <div class="spot-price">Rp 25.000</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="carousel-section">
                <div class="carousel-container">
                    <h2 class="carousel-title">Ulasan Pengunjung</h2>
                    <p class="carousel-subtitle">Pengalaman berkesan dari para wisatawan yang telah mengunjungi Sulawesi Selatan</p>
                    
                    <div class="carousel-wrapper">
                        <div class="carousel-track" id="carouselTrack">
                            <div class="carousel-card">
                                <p>"Sulawesi Selatan benar-benar luar biasa! Dari pantai Losari yang memukau sampai keindahan Tanjung Bira yang mempesona. Keramahan penduduk lokal membuat perjalanan ini semakin berkesan."</p>
                            </div>
                            <div class="carousel-card">
                                <p>"Kuliner di sini autentik dan lezat. Coto Makassar, Konro, dan Pisang Epe adalah makanan yang wajib dicoba. Saya pasti akan kembali lagi!"</p>
                            </div>
                            <div class="carousel-card">
                                <p>"Benteng Rotterdam memberikan pengalaman sejarah yang mendalam. Arsitektur bangunannya masih terpelihara dengan baik. Sangat direkomendasikan untuk pecinta sejarah."</p>
                            </div>
                        </div>
                        <button class="carousel-nav carousel-prev" onclick="prevSlide()">←</button>
                        <button class="carousel-nav carousel-next" onclick="nextSlide()">→</button>
                    </div>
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
        document.querySelector('.explore-btn').addEventListener('click', function() {
            document.querySelector('.main-content').scrollIntoView({ 
                behavior: 'smooth' 
            });
        });

        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.style.padding = '10px 0';
                header.style.background = 'rgba(0, 0, 0, 0.3)';
            } else {
                header.style.padding = '20px 0';
                header.style.background = 'rgba(255, 255, 255, 0.1)';
            }
        });

        document.querySelectorAll('.category-circle').forEach(circle => {
            circle.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.05)';
            });
            
            circle.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        document.querySelectorAll('.spot-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        let currentSlide = 0;
        const track = document.getElementById('carouselTrack');
        const cards = document.querySelectorAll('.carousel-card');
        const cardWidth = 350 + 30; 

        function updateCarousel() {
            track.style.transform = `translateX(-${currentSlide * cardWidth}px)`;
        }

        function nextSlide() {
            if (currentSlide < cards.length - 1) {
                currentSlide++;
            } else {
                currentSlide = 0;
            }
            updateCarousel();
        }

        function prevSlide() {
            if (currentSlide > 0) {
                currentSlide--;
            } else {
                currentSlide = cards.length - 1;
            }
            updateCarousel();
        }

        setInterval(nextSlide, 5000);

        const logoImg = document.querySelector('.logo-img');
        logoImg.addEventListener('error', function() {
            console.log('Logo gagal dimuat');
            this.style.display = 'none';
            const logoPlaceholder = document.createElement('div');
            logoPlaceholder.className = 'logo-placeholder';
            logoPlaceholder.textContent = 'TE';
            logoPlaceholder.style.width = '70px';
            logoPlaceholder.style.height = '70px';
            logoPlaceholder.style.background = 'linear-gradient(135deg, var(--maroon), var(--red))';
            logoPlaceholder.style.borderRadius = '8px';
            logoPlaceholder.style.display = 'flex';
            logoPlaceholder.style.alignItems = 'center';
            logoPlaceholder.style.justifyContent = 'center';
            logoPlaceholder.style.color = 'var(--gold)';
            logoPlaceholder.style.fontWeight = 'bold';
            logoPlaceholder.style.marginRight = '12px';
            logoPlaceholder.style.fontSize = '1.8rem';
            logoPlaceholder.style.border = '2px solid var(--gold)';
            
            this.parentElement.insertBefore(logoPlaceholder, this);
        });
    </script>
</body>
</html>