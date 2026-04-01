<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anita Konveksi - Modern, Tepat, Berkualitas</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;600;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #2C3E50;
            --secondary: #D4A373;
            --accent: #E9EDC9;
            --background: #FAFAFA;
            --surface: #FFFFFF;
            --text-main: #333333;
            --text-light: #777777;
            --font-headings: 'Outfit', sans-serif;
            --font-body: 'Inter', sans-serif;
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--background);
            color: var(--text-main);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: var(--font-headings);
            color: var(--primary);
            line-height: 1.2;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 1.5rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }

        .navbar.scrolled {
            padding: 1rem 5%;
            background: rgba(255, 255, 255, 0.98);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        .logo img {
            height: 40px;
            width: 40px;
            object-fit: cover;
            border-radius: 8px;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            font-weight: 500;
            font-size: 0.95rem;
            color: var(--primary);
            position: relative;
            padding-bottom: 5px;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--secondary);
            transition: var(--transition);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .btn {
            padding: 0.8rem 1.8rem;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(44, 62, 80, 0.2);
        }

        .btn-primary:hover {
            background-color: #1a252f;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(44, 62, 80, 0.3);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 0 5%;
            position: relative;
            margin-top: 60px;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background: radial-gradient(circle at 70% 50%, rgba(212, 163, 115, 0.05) 0%, rgba(250, 250, 250, 1) 100%);
            z-index: -1;
        }

        .hero-content {
            flex: 1;
            padding-right: 5%;
            max-width: 600px;
            animation: fadeUp 1s ease-out;
        }

        .badge {
            display: inline-block;
            padding: 0.4rem 1rem;
            background-color: rgba(212, 163, 115, 0.15);
            color: #b07e4d;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            letter-spacing: -1.5px;
        }

        .hero h1 span {
            color: var(--secondary);
        }

        .hero p {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 2.5rem;
            max-width: 450px;
        }

        .hero-image {
            flex: 1;
            position: relative;
            height: 600px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .image-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            animation: fadeLeft 1s ease-out 0.3s both;
        }

        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s ease;
        }

        .image-wrapper:hover img {
            transform: scale(1.05);
        }

        .experience-card {
            position: absolute;
            bottom: -30px;
            left: -30px;
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: fadeUp 1s ease-out 0.8s both;
        }

        .experience-card h3 {
            font-size: 2.5rem;
            color: var(--secondary);
        }

        .experience-card p {
            font-size: 0.9rem;
            color: var(--text-light);
            line-height: 1.2;
            font-weight: 500;
        }

        /* Services Section */
        .services {
            padding: 100px 5%;
            background-color: var(--surface);
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .section-header p {
            color: var(--text-light);
            max-width: 500px;
            margin: 0 auto;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
        }

        .service-card {
            padding: 3rem 2rem;
            background: var(--background);
            border-radius: 20px;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.03);
            text-align: center;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            background: white;
        }

        .service-icon {
            width: 70px;
            height: 70px;
            background: rgba(212, 163, 115, 0.1);
            color: var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1.5rem auto;
            transition: var(--transition);
        }

        .service-card:hover .service-icon {
            background: var(--secondary);
            color: white;
        }

        .service-card h3 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .service-card p {
            color: var(--text-light);
            font-size: 0.95rem;
        }

        /* Call to Action */
        .cta {
            padding: 100px 5%;
            background: var(--primary);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(212, 163, 115, 0.15) 0%, transparent 60%);
            z-index: 1;
        }

        .cta-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            margin: 0 auto;
        }

        .cta h2 {
            color: white;
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        .cta p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2.5rem;
            font-size: 1.1rem;
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background-color: #c09161;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 163, 115, 0.4);
        }

        /* Footer */
        footer {
            background: var(--surface);
            padding: 4rem 5% 2rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-brand {
            max-width: 300px;
        }

        .footer-brand p {
            color: var(--text-light);
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        .footer-links h4 {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: var(--text-light);
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--secondary);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            color: var(--text-light);
            font-size: 0.85rem;
        }

        /* Animations */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeLeft {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive */
        @media (max-width: 968px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 120px;
            }

            .hero-content {
                padding-right: 0;
                margin-bottom: 4rem;
            }

            .hero-content p {
                margin: 0 auto 2rem auto;
            }

            .nav-links {
                display: none;
            }

            .experience-card {
                left: 50%;
                transform: translateX(-50%);
                width: 90%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Anita Konveksi Logo">
            Anita Konveksi
        </div>
        <ul class="nav-links">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#layanan">Layanan</a></li>
            <li><a href="#tentang">Tentang Kami</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>
        <button class="btn btn-primary">Pesan Sekarang</button>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="hero-content">
            <span class="badge">Premium Konveksi</span>
            <h1>Wujudkan Pakaian Impian Anda <span>Bersama Kami.</span></h1>
            <p>Spesialis konveksi pakaian custom dengan desain modern, jahitan rapi, dan material terbaik. Kami hadir
                untuk memenuhi kebutuhan seragam, kaos, dan fashion brand Anda.</p>
            <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                <button class="btn btn-primary">Lihat Katalog Kami</button>
                <button class="btn"
                    style="background: transparent; border: 1px solid var(--primary); color: var(--primary);">Konsultasi
                    Gratis</button>
            </div>
        </div>
        <div class="hero-image">
            <div class="image-wrapper">
                <img src="{{ asset('images/hero.png') }}" alt="Factory Interior Anita Konveksi">
            </div>
            <div class="experience-card">
                <h3>10+</h3>
                <p>Tahun<br>Pengalaman</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="layanan">
        <div class="section-header">
            <h2>Layanan Kami</h2>
            <p>Dari desain hingga produksi, kami memastikan setiap helai pakaian melewati standar kualitas tertinggi
                (Quality Control) untuk hasil yang memuaskan.</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M20.38 3.46L16 2a4 4 0 01-8 0L3.62 3.46a2 2 0 00-1.34 2.23l.58 3.47a1 1 0 00.99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 002-2V10h2.15a1 1 0 00.99-.84l.58-3.47a2 2 0 00-1.34-2.23z" />
                    </svg>
                </div>
                <h3>Seragam Kantor & Instansi</h3>
                <p>Pembuatan seragam kemeja, pdh, korsa dengan material nyaman dan desain elegan untuk profesionalitas
                    tim Anda.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4l3 3" />
                    </svg>
                </div>
                <h3>Produksi Kaos Event</h3>
                <p>Kaos polos maupun sablon berkualitas tinggi, cocok untuk event, gathering, maupun merchandise
                    komunitas.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 2 7 12 12 22 7 12 2" />
                        <polyline points="2 17 12 22 22 17" />
                        <polyline points="2 12 12 17 22 12" />
                    </svg>
                </div>
                <h3>Mitra Fashion Brand</h3>
                <p>Kami menjadi vendor tepercaya untuk clothing line lokal dengan pengerjaan CMT (Cut, Make, Trim) yang
                    presisi.</p>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta" id="kontak">
        <div class="cta-content">
            <h2>Siap Memulai Proyek Anda?</h2>
            <p>Diskusikan kebutuhan konveksi Anda bersama tim ahli kami. Kami siap memberikan solusi terbaik dengan
                harga yang kompetitif tanpa mengurangi kualitas.</p>
            <button class="btn btn-secondary" style="padding: 1rem 2.5rem; font-size: 1.1rem;">Hubungi Kami di
                WhatsApp</button>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <div class="logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Anita Konveksi Logo">
                    Anita Konveksi
                </div>
                <p>Menjadi mitra unggulan dalam industri pakaian. Menghadirkan solusi pakaian custom berkualitas tinggi
                    dengan desain modern.</p>
            </div>
            <div class="footer-links">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#layanan">Layanan</a></li>
                    <li><a href="#tentang">Tentang Kaí</a></li>
                    <li><a href="#portofolio">Portofolio</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Kontak</h4>
                <ul>
                    <li><a href="#">+62 812 3456 7890</a></li>
                    <li><a href="#">halo@anitakonveksi.com</a></li>
                    <li><a href="#">Jl. Sudirman No 45, Jakarta</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Sosial Media</h4>
                <ul>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">TikTok</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Anita Konveksi. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>

</html>