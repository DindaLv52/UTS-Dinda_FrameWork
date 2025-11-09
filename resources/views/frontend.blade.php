<!DOCTYPE html> 
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IllustrArt - Jasa Ilustrasi & Lukisan Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

     <style>
        /* Variabel Warna */
        :root {
            --primary-color: #ae44c4ff; /* Ungu elegan */
            --accent-color: #e84393;  /* Pink cerah */
            --light-bg: #fff0f6;      /* Pink pastel */
            --dark-text: #4a235a;     /* Ungu tua */
            --light-text: #FFFFFF;
            --gray-text: #7d5a7c;
            --danger-color: #E74C3C;
        }

        /* Base Styles */
        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            color: var(--dark-text);
            background-color: var(--light-bg);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            color: var(--primary-color);
            margin-bottom: 0.8em;
        }

        h1 { font-size: 2.8em; }
        h2 { font-size: 2.2em; }
        h3 { font-size: 1.8em; }

        p {
            margin-bottom: 1em;
        }

        a {
            color: var(--accent-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: var(--priary-colorm);
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            transition: background-color 0.3s ease, color 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background-color: var(--accent-color);
            color: var(--light-text);
        }

        .btn-primary:hover {
            background-color: #d81b60;
        }

        .btn-secondary {
            background-color: var(--primary-color);
            color: var(--light-text);
        }

        .btn-secondary:hover {
            background-color: #ae44c4ff;
        }

        .btn-outline-primary {
            background-color: transparent;
            color: var(--accent-color);
            border: 2px solid var(--accent-color);
        }

        .btn-outline-primary:hover {
            background-color: var(--accent-color);
            color: var(--light-text);
        }

        .btn-large {
            padding: 15px 30px;
            font-size: 1.1em;
        }

        .btn-danger {
            background-color: var(--danger-color);
            color: var(--light-text);
        }

        .btn-danger:hover {
            background-color: #C0392B;
        }


        /* Header & Navbar */
        .main-header {
            background-color: var(--light-text);
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            padding: 2px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar h2 {
            font-family: 'Parisienne', cursive;
            font-size: 1.1em;
            font-weight: normal;
            background: linear-gradient(45deg, #e84393, #8e44ad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.2);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            color: var(--primary-color);
            font-weight: 500;
        }

        .nav-links a:hover {
            color: var(--accent-color);
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background-color: var(--light-text);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            min-width: 180px;
            z-index: 10;
            border-radius: 5px;
            overflow: hidden;
            padding: 10px 0;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        /* Hero Section */
        .hero-section {
            background-image: linear-gradient(rgba(203, 148, 224, 0.52), rgba(243, 124, 181, 0.54)), url('/img/background.jpg') no-repeat center center/cover;
            color: var(--light-text);
            padding: 100px 20px;
        }

        .hero-container {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
        }

        .hero-buttons .btn {
            margin: 0 10px;
        }

        .hero-content {
            flex: 1;
            min-width: 300px;
        }

        .hero-image {
            flex: 1;
            text-align: center;
        }

        .hero-image img {
            width: 100%;
            max-width: 350px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            object-fit: cover;
            border: 6px solid #fff;
        }


        /* Services Overview */
        .services-overview {
            padding: 80px 0;
            background-color: var(--light-bg);
            text-align: center;
        }

        .service-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .service-card {
            background-color: var(--light-text);
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card .icon {
            font-size: 3em;
            color: var(--accent-color);
            margin-bottom: 20px;
        }

        .service-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-bottom: 4px solid var(--accent-color);
        }

        /* about */
        .about-section { 
            position: relative; 
            background: linear-gradient(120deg, rgba(142,68,173,0.1), rgba(232,67,147,0.05)); 
            padding: 100px 20px; 
            overflow: hidden; 
        } 
        
        .about-section::before { 
            content: ""; 
            position: absolute; 
            top: 0; left: 0; 
            width: 100%; 
            height: 100%; 
            background: radial-gradient(circle at top left, rgba(232,67,147,0.2), transparent 60%); 
            z-index: 0; 
        } 
        
        .about-container { 
            display: flex; 
            flex-wrap: wrap; 
            align-items: center; 
            justify-content: space-between; 
            position: relative; 
            z-index: 1; 
            gap: 40px;
        } 
            
        .about-text { 
            flex: 1 1 500px; 
        } 
        
        .about-text h2 { 
            font-size: 2.4em; 
            color: var(--primary-color); 
            margin-bottom: 10px; 
        } 
        
        .about-text h3 { 
            font-weight: 400; 
            color: var(--dark-text); 
            margin-bottom: 20px; 
            line-height: 1.4; 
        } 
        
        .about-text .highlight { 
            color: var(--accent-color); 
            font-weight: 700; 
        } 
        
        .about-text p { 
            font-size: 1.1em; 
            color: var(--gray-text); 
            margin-bottom: 25px; 
            max-width: 520px; 
        }

        /* Call to Action Section */
        .call-to-action {
            background-color: var(--primary-color);
            color: var(--light-text);
            padding: 60px 20px;
            text-align: center;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        /* Footer */
        .main-footer {
            background-color: var(--primary-color);
            color: var(--light-text);
            padding: 20px;
            font-size: 0.9em;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .footer-col h4 {
            color: var(--light-text);
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        .footer-col ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-col ul li {
            margin-bottom: 10px;
        }

        .footer-col ul li a {
            color: var(--light-text);
            opacity: 0.8;
        }

        .footer-col ul li a:hover {
            opacity: 1;
            color: var(--accent-color);
        }

        .footer-col i {
            margin-right: 8px;
            color: var(--accent-color);
        }

        .social-icons a {
            color: var(--light-text);
            font-size: 1.5em;
            margin-right: 15px;
            opacity: 0.8;
        }

        .social-icons a:hover {
            color: var(--accent-color);
            opacity: 1;
        }

        .footer-bottom {
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 20px;
            opacity: 0.7;
        }

        /* Smooth Scroll Behavior */
        html {
            scroll-behavior: smooth;
        }


        /* Responsive adjustments */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
                margin-top: 15px;
                display: none;
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links li {
                margin: 0;
                width: 100%;
            }

            .hero-title {
                font-size: 2.2em;
            }

            .hero-section p {
                font-size: 1em;
            }
        }

        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.8em;
            color: var(--primary-color);
            cursor: pointer;
            padding: 5px 10px;
        }
    </style>
</head>
<body>
    <header class="main-header">
    <nav class="navbar container">
        <h2>IllustrArt Studio</h2>
        <button class="mobile-menu-toggle" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>
        <ul class="nav-links">
        <li><a href="#beranda">Beranda</a></li>
        <li><a href="#layanan">Layanan</a></li>
        <li><a href="#produk">Artstyle</a></li>
        <li><a href="#tentang-kami">Tentang Kami</a></li>
        <li><a href="#kontak">Hubungi Kami</a></li>
            @guest
            <li><a href="{{ route('login') }}">Login</a></li>
                @if (Route::has('register'))
                <li><a href="{{ route('register') }}" >Daftar</a></li>
                @endif
            @else
                <li class="dropdown">
                <a href="#">{{ Auth::user()->name }} <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="{{ url('/dashboard') }}">Dashboard</a>
                        <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="btn-danger-link">
                        Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </div>
                </li>
            @endguest
        </ul>
    </nav>
    </header>


    <main>
        <section id="beranda" class="hero-section" style="background: linear-gradient(rgba(177, 104, 206, 0.52), rgba(212, 90, 149, 0.54))">
            <div class="container hero-container">
                <div class="hero-content">
                    <h1>Karya Seni yang Mewakili Imajinasi Anda</h1>
                    <p>Kami menghadirkan layanan ilustrasi digital, lukisan, dan desain karakter yang dibuat dengan sentuhan personal sesuai permintaan Anda.</p>
                    <div class="hero-buttons">
                        <a href="{{ url('/pesan') }}" class="btn btn-primary btn-large">Pesan Karya</a>
                        <a href="#produk" class="btn btn-secondary btn-large">Lihat Artstyle</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="/img/photosaya.jpg" alt="photosaya">
                </div>
            </div>
        </section>

        <section id="layanan" class="services-overview">
            <div class="container">
                <h2>Layanan Seni Kami</h2>
                <div class="service-cards">
                    <div class="service-card">
                        <i class="fas fa-paint-brush icon"></i>
                        <h3>Ilustrasi Digital</h3>
                        <p>Dibuat secara digital dengan detail dan gaya sesuai keinginan klien.</p>
                    </div>
                    <div class="service-card">
                        <i class="fas fa-palette icon"></i>
                        <h3>Lukisan Tradisional</h3>
                        <p>Karya cat akrilik, watercolor, dan media campuran untuk hasil yang lebih klasik.</p>
                    </div>
                    <div class="service-card">
                        <i class="fas fa-user-astronaut icon"></i>
                        <h3>Desain Karakter</h3>
                        <p>Ciptakan karakter unik untuk proyek game, komik, atau identitas pribadi Anda.</p>
                    </div>
                </div>
                <div class="text-center">
                    <a href="{{ url('/layanan') }}" class="btn btn-outline-primary">Pelajari Lebih Lanjut</a>
                </div>
            </div>
        </section>

        <section id="produk" class="services-overview">
            <div class="container">
                <h2>Pilihan Artstyle</h2>
                <p>Pilih gaya ilustrasi yang paling sesuai dengan karakter atau proyekmu. Semua dikerjakan oleh ilustrator profesional dengan ciri khas masing-masing.</p>

                <div class="service-cards">
                    <div class="service-card">
                        <img src="/img/artstyle-realistic.jpg" alt="Realistic Style" style="width:100%; border-radius:10px; margin-bottom:15px;">
                        <h3>🎨 Realistic Style</h3>
                        <p>Ilustrasi dengan detail halus dan pencahayaan realistis, cocok untuk potret digital profesional.</p>
                        <a href="#" class="btn btn-outline-primary">Pesan Gaya Ini</a>
                    </div>

                    <div class="service-card">
                        <img src="/img/artstyle-semirealistic.jpg" alt="Anime Style" style="width:100%; border-radius:10px; margin-bottom:15px;">
                        <h3>🌸 Semi Realistic Style</h3>
                        <p>Perpaduan antara realisme dan gaya ilustrasi halus, memberikan hasil yang natural namun tetap artistik dan lembut.</p>
                        <a href="#" class="btn btn-outline-primary">Pesan Gaya Ini</a>
                    </div>

                    <div class="service-card">
                        <img src="/img/artstyle-anime.jpg" alt="Anime Style" style="width:100%; border-radius:10px; margin-bottom:15px;">
                        <h3>🌈 Anime Style</h3>
                        <p>Gaya Jepang populer dengan ekspresi dinamis dan warna cerah, ideal untuk fanart atau karakter orisinal.</p>
                        <a href="#" class="btn btn-outline-primary">Pesan Gaya Ini</a>
                    </div>

                    <div class="service-card">
                        <img src="/img/artstyle-chibi.jpg" alt="Chibi Style" style="width:100%; border-radius:10px; margin-bottom:15px;">
                        <h3>💖 Chibi Style</h3>
                        <p>Karakter mini imut dengan proporsi kepala besar, cocok untuk hadiah atau koleksi lucu.</p>
                        <a href="#" class="btn btn-outline-primary">Pesan Gaya Ini</a>
                    </div>

                    <div class="service-card">
                        <img src="/img/artstyle-fantasy.jpg" alt="Fantasy Style" style="width:100%; border-radius:10px; margin-bottom:15px;">
                        <h3>🪄 Fantasy Style</h3>
                        <p>Ilustrasi bergaya magis dan penuh imajinasi, dengan tema dunia fantasi, elf, atau makhluk mistis.</p>
                        <a href="#" class="btn btn-outline-primary">Pesan Gaya Ini</a>
                    </div>
                </div>

        </section>

        <section id="tentang-kami" class="about-section">
            <div class="container">
                <div class="about-text">
                    <h2>Tentang IllustrArt Studio</h2>
                    <h3><span class="highlight">IllustrArt Studio</span> adalah ruang bagi para ilustrator dan pecinta seni digital untuk berkreasi tanpa batas.</h3>
                    <p>
                        Kami adalah komunitas kreatif yang berfokus pada ilustrasi digital, desain karakter, dan komisi seni (commission art). 
                        Dengan tim seniman berbakat dari berbagai latar belakang, kami menghadirkan karya yang tidak hanya indah secara visual, 
                        tetapi juga memiliki makna dan emosi di setiap goresannya.
                    </p>
                    <p>
                        Misi kami adalah membantu klien mewujudkan imajinasi mereka melalui karya ilustrasi profesional — mulai dari 
                        fanart, potret digital, desain karakter, hingga ilustrasi untuk proyek komersial.
                    </p>
                </div>
        </section>

        <section id="kontak" class="call-to-action">
            <div class="container">
                <h2>Wujudkan Imajinasi Anda Menjadi Karya Nyata</h2>
                <p>Hubungi kami hari ini untuk memesan ilustrasi atau lukisan impian Anda.</p>
                <a href="{{ url('/kontak') }}" class="btn btn-primary btn-large">Hubungi Kami Sekarang</a>
            </div>
        </section>
    </main>

    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>IllustrArt Studio</h4>
                    <p>Tempat terbaik untuk memesan karya seni digital dan tradisional yang dibuat dengan penuh dedikasi.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Link Cepat</h4>
                    <ul>
                        <li><a href="{{ url('/') }}">Beranda</a></li>
                        <li><a href="{{ url('#layanan') }}">Layanan</a></li>
                        <li><a href="{{ url('#artstyle') }}">ArtStyle</a></li>
                        <li><a href="{{ url('#tentang-kami') }}">Tentang Kami</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Hubungi Kami</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Kreativitas No.34, Pekanbaru</p>
                    <p><i class="fas fa-phone"></i> +62 812-3456-7890</p>
                    <p><i class="fas fa-envelope"></i> hello@IllustrArtStudio.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} IllustrArt Studio. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
            const navLinks = document.querySelector('.nav-links');

            if (mobileMenuToggle && navLinks) {
                mobileMenuToggle.addEventListener('click', function () {
                    navLinks.classList.toggle('active');
                });
            }

            // Untuk dropdown menu di desktop
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('mouseenter', () => {
                    const dropdownMenu = dropdown.querySelector('.dropdown-menu');
                    if (dropdownMenu) {
                        dropdownMenu.style.display = 'block';
                    }
                });
                dropdown.addEventListener('mouseleave', () => {
                    const dropdownMenu = dropdown.querySelector('.dropdown-menu');
                    if (dropdownMenu) {
                        dropdownMenu.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>
