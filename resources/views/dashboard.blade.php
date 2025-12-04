<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeep Adventure - Petualangan Offroad Terbaik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #ffc107;
            --primary-dark: #ff9800;
            --dark: #212529;
            --light: #f8f9fa;
            --success: #198754;
        }

        body {
            padding-top: 76px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        /* Navbar styling */
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: #fff !important;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--dark) !important;
        }

        .nav-link {
            font-weight: 500;
            color: var(--dark) !important;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: var(--primary) !important;
        }

        /* Hero section */
        .hero {
            height: 70vh;
            background:
                linear-gradient(to right, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.4) 50%, rgba(0, 0, 0, 0.1) 100%),
                url('{{ asset("assets/upload/konfigurasi/" . $konfigurasi->foto) }}') center/cover no-repeat;
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
            color: white;
            position: relative;
        }

        .hero-content {
            max-width: 600px;
            padding: 80px 40px;
            text-align: left;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.35rem;
            margin-bottom: 30px;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
            font-weight: 300;
            line-height: 1.6;
        }

        .hero-cta {
            background: linear-gradient(45deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 30px;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
            transition: all 0.3s ease;
            color: #000;
        }

        .hero-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 193, 7, 0.6);
            color: #000;
        }

        /* Section styling */
        .section-title {
            font-weight: 800;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--dark);
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 70px;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }

        .section-title.text-center:after {
            left: 50%;
            transform: translateX(-50%);
        }

        /* Card styling */
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .card img {
            height: 220px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }

        .card-title {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .card-text {
            margin-bottom: 20px;
        }

        .card-feature {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .card-feature i {
            color: var(--primary);
            margin-right: 10px;
            width: 20px;
        }

        /* Button styling */
        .btn-warning-custom {
            background: linear-gradient(45deg, var(--primary), var(--primary-dark));
            border: none;
            color: #000;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .btn-warning-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(255, 193, 7, 0.3);
            color: #000;
        }

        .btn-dark-custom {
            background: var(--dark);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .btn-dark-custom:hover {
            background: #000;
            color: white;
        }

        /* Carousel styling */
        .carousel-inner img {
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 5%;
        }

        /* Testimonial styling */
        .testimonial-card {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            height: 100%;
            transition: transform 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 15px;
            position: relative;
            padding-left: 20px;
        }

        .testimonial-text:before {
            content: "";
            font-size: 3rem;
            color: var(--primary);
            position: absolute;
            left: 0;
            top: -15px;
            opacity: 0.3;
        }

        .testimonial-author {
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
        }

        .testimonial-author:before {
            content: "";
            display: inline-block;
            width: 30px;
            height: 2px;
            background-color: var(--primary);
            margin-right: 10px;
        }

        .rating {
            color: var(--primary);
            margin-bottom: 10px;
        }

        /* FAQ styling */
        .accordion-button:not(.collapsed) {
            background-color: rgba(255, 193, 7, 0.1);
            color: #000;
            font-weight: 600;
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(0, 0, 0, .125);
        }

        .accordion-body {
            background-color: #f8f9fa;
        }

        /* Contact form styling */
        .contact-form {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
        }

        /* Footer styling */
        footer {
            background: var(--dark);
            color: #bbb;
            padding: 40px 0 20px;
        }

        .social-links {
            font-size: 1.5rem;
        }

        .social-links a {
            color: #bbb;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .social-links a:hover {
            color: var(--primary);
        }

        /* Divider styling */
        .section-divider {
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(0, 0, 0, 0.1), transparent);
            margin: 60px 0;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.8rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 768px) {
            body {
                padding-top: 68px;
            }

            .hero-content {
                padding: 40px 20px;
            }

            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fa-solid fa-jeep me-2"></i>{{ $konfigurasi->judul }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navmenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="#home" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="#services" class="nav-link">Paket</a></li>
                    <li class="nav-item"><a href="#gallery" class="nav-link">Galeri</a></li>
                    <li class="nav-item"><a href="#testimoni" class="nav-link">Testimoni</a></li>
                    <li class="nav-item"><a href="#contact" class="nav-link">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">{{ $konfigurasi->slogan }}</h1>
            <p class="hero-subtitle">{{ $konfigurasi->deskripsi }}</p>
            <a href="#services" class="btn hero-cta">Lihat Paket</a>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="py-5">
        <div class="container">
            <h2 class="section-title text-center">Paket Populer</h2>
            <div class="row g-4">

                <!-- Paket Gunung -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <img src="https://images.pexels.com/photos/12973562/pexels-photo-12973562.jpeg?auto=compress&cs=tinysrgb&w=1600"
                            class="card-img-top" alt="Paket Gunung">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fa-solid fa-mountain me-2"></i>Jeep Gunung</h5>
                            <h6 class="fw-bold text-success my-3">Rp 550.000 / Trip</h6>
                            <a href="https://wa.me/6281234567890" class="btn btn-dark-custom w-100">Booking</a>
                        </div>
                    </div>
                </div>

                <!-- Paket Hutan -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <img src="https://images.pexels.com/photos/10190771/pexels-photo-10190771.jpeg?auto=compress&cs=tinysrgb&w=1600"
                            class="card-img-top" alt="Paket Hutan">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fa-solid fa-tree me-2"></i>Jeep Hutan</h5>
                            <h6 class="fw-bold text-success my-3">Rp 750.000 / Trip</h6>
                            <a href="https://wa.me/6281234567890" class="btn btn-dark-custom w-100">Booking</a>
                        </div>
                    </div>
                </div>

                <!-- Paket Sungai -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <img src="https://images.pexels.com/photos/28144831/pexels-photo-28144831.jpeg?auto=compress&cs=tinysrgb&w=1600"
                            class="card-img-top" alt="Paket Sungai">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fa-solid fa-water me-2"></i>Jeep Sungai</h5>
                            <h6 class="fw-bold text-success my-3">Rp 650.000 / Trip</h6>
                            <a href="{{ $konfigurasi->whatsapp }}" class="btn btn-dark-custom w-100">Booking</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Gallery with Carousel -->
    <section id="gallery" class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center">Galeri</h2>
            <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach ($galery as $g)
                        <div class="carousel-item active">
                            <img src="{{ $g->foto }}" class="d-block w-100" alt="Trip 1">
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Divider between sections -->
    <div class="section-divider"></div>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center">Kontak Kami</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="contact-form">

                        <div class="text-center mt-4">
                            <p>Hubungi kami melalui:</p>
                            <a href="{{ $konfigurasi->whatsapp }}" class="btn btn-success mb-2 w-100">
                                <i class="fa-brands fa-whatsapp me-2"></i>Chat via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <div class="social-links mb-3">
                <a href="{{ $konfigurasi->instagram }}"><i class="fa-brands fa-instagram"></i></a>
                <a href="{{ $konfigurasi->tiktok }}"><i class="fa-brands fa-tiktok"></i></a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>