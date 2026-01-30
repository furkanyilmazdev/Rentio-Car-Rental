<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Rentio - Smart Car Rental</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/dt.css">
    <link rel="stylesheet" href="assets/css/fotorama.css"> 
    <link rel="stylesheet" href="assets/css/dt.css"> 
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;700&display=swap" rel="stylesheet">

    <style>
    :root {
        --rentio-primary: #4338CA;   /* Dijital İndigo */
        --rentio-accent: #F59E0B;    /* Amber Turuncu */
        --rentio-dark: #0F172A;      /* Derin Gece Mavisi */
        --rentio-slate: #1E293B;     /* Kartlar ve Alt Metinler */
        --rentio-white: #FFFFFF;
    }

    /* 1. GENEL RENK DÖNÜŞÜMLERİ */
    .text-success, .navbar-light .navbar-nav .nav-link:hover, .h1.text-success { 
        color: var(--rentio-primary) !important; 
    }
    
    .bg-success { 
        background-color: var(--rentio-primary) !important; 
    }

    /* Fotoğraf etrafındaki yeşil halkaları İndigo yapar */
    .border-success { 
        border-color: var(--rentio-primary) !important; 
        border-width: 3px !important;
    }

    /* 2. BUTON TASARIMLARI */
    /* Dolu Butonlar */
    .btn-success, .shop-item .btn, .product-item .btn {
        background-color: var(--rentio-primary) !important;
        border-color: var(--rentio-primary) !important;
        border-radius: 6px !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
    }

    .btn-success:hover, .shop-item .btn:hover {
        background-color: var(--rentio-dark) !important;
        border-color: var(--rentio-dark) !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(67, 56, 202, 0.3);
    }

    /* "İncele & Kirala" Çerçeveli Butonlar */
    .btn-outline-success {
        color: var(--rentio-primary) !important;
        border-color: var(--rentio-primary) !important;
        border-width: 2px !important;
        font-weight: 600 !important;
    }

    .btn-outline-success:hover {
        background-color: var(--rentio-primary) !important;
        color: #fff !important;
    }

    /* 3. VİTRİN VE DETAY SAYFASI DOKUNUŞLARI */
    .card.product-wap:hover .card-img-overlay {
        background: rgba(15, 23, 42, 0.5) !important;
    }

    /* Fiyat ve Müsaitlik Rozetleri (Amber/Turuncu) */
    .badge-success, .list-inline-item span.bg-secondary {
        background-color: var(--rentio-accent) !important;
        color: var(--rentio-dark) !important;
        border: none !important;
    }

    .text-warning {
        color: var(--rentio-accent) !important;
    }

    /* 4. LOGO TASARIMI (ESTETİK & MODERN) */
    .brand-logo {
        font-family: 'Kanit', sans-serif;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-size: 1.8rem !important;
        display: flex;
        align-items: center;
        transition: transform 0.3s ease;
        text-decoration: none !important;
    }

    .brand-logo:hover {
        transform: scale(1.05);
    }

    .brand-rent {
        font-weight: 400; 
        color: var(--rentio-primary) !important; /* Yeşilden İndigo'ya çekildi */
    }

    .brand-io {
        font-weight: 700; 
        color: var(--rentio-dark) !important; 
    }

    .brand-icon {
        color: var(--rentio-accent) !important; /* İkon Amber/Turuncu yapıldı */
        margin-right: 8px;
        font-size: 1.4rem;
    }

    /* Form Odaklanma Rengi */
    .form-control:focus {
        border-color: var(--rentio-primary);
        box-shadow: 0 0 0 0.25rem rgba(67, 56, 202, 0.25);
    }
    </style>

</head>
<body>
    <div id="preloader">
        <div class="loader"></div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-success logo h1 align-self-center" href="index.php">
                
            </a>

            <a class="navbar-brand align-self-center brand-logo text-decoration-none" href="index.php">
                <i class="fas fa-location-arrow brand-icon"></i>
                <span class="brand-rent">RENT</span><span class="brand-io">IO</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                <div class="flex-fill">
                    <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Anasayfa</a></li>
                        <li class="nav-item"><a class="nav-link" href="araclar.php">Araçlar</a></li>
                        <li class="nav-item"><a class="nav-link" href="stok-listesi.php">Fiyat Listesi</a></li>
                        <li class="nav-item"><a class="nav-link" href="raporlar.php">Raporlar</a></li>
                        <li class="nav-item"><a class="nav-link" href="iletisim.php">İletişim</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>