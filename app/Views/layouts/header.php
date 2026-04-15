<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">

    <?php
    // Canonical URL üretimi
    $canonicalPath = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $canonicalUrl  = 'https://www.ventudi.com' . ($canonicalPath ? '/' . $canonicalPath : '');
    ?>

    <title>Endüstriyel Fan İmalatı | Ventudi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SEO Meta Tags -->
    <meta name="description" content="Endüstriyel Fan İmalatı | Ventudi - Radyal fan, endüstriyel fan imalatı ve satışı. Yüksek kaliteli, dayanıklı ve enerji verimli fan çözümleri.">
    <meta name="keywords" content="Endüstriyel Fan, Radyal Fan, Fan İmalatı, Sanayi Fanları, Havalandırma Sistemleri">
    <meta name="author" content="Ventudi">
    <meta name="robots" content="index, follow">

    <!-- Canonical -->
    <link rel="canonical" href="<?= $canonicalUrl ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="Endüstriyel Fan İmalatı | Ventudi">
    <meta property="og:description" content="Radyal fan ve endüstriyel fan çözümleri.">
    <meta property="og:image" content="https://www.ventudi.com/images/home/ventudi_logo.png">
    <meta property="og:url" content="<?= $canonicalUrl ?>">
    <meta property="og:type" content="website">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="48x48" href="/favicon.png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<header>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark sticky-top shadow-sm px-3">

        <!-- BRAND -->
        <a class="navbar-brand d-flex align-items-center gap-2 text-white text-decoration-none" href="/">

            <!-- LOGO -->
            <img src="/images/home/ventudi_logo.jpeg"
                 alt="Ventudi Logo"
                 width="48"
                 height="48"
                 class="rounded-circle"
                 style="object-fit: cover;">

            <!-- FAN ICON -->
            <i class="bi bi-wind fs-4 text-success"></i>

            <!-- BRAND TEXT -->
            <span class="fw-bold fs-5">Ventudi</span>
        </a>

        <!-- MOBILE TOGGLE -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- NAV LINKS -->
        <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
            <ul class="navbar-nav mb-2 mb-md-0">
                <li class="nav-item"><a class="nav-link" href="/">Ana Sayfa</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">Hakkında</a></li>
                <li class="nav-item"><a class="nav-link" href="/treatments">Ürünler</a></li>
                <li class="nav-item"><a class="nav-link" href="/contact">İletişim</a></li>
                <li class="nav-item"><a class="nav-link" href="/blog">Blog</a></li>
            </ul>

            <!-- INSTAGRAM (MOBILE) -->
            <div class="d-md-none mt-3">
                <a href="https://www.instagram.com/udigroup_canakkale/"
                   target="_blank"
                   class="text-white text-decoration-none d-flex align-items-center">
                    <i class="bi bi-instagram fs-5 me-2"></i>
                    <span>Instagram</span>
                </a>
            </div>
        </div>
    </nav>
</header>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
