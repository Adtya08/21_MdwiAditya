<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - SMKN 1 Dlanggu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: sans-serif; background: #f0f2f5; color: #222; margin: 0; }

        /* Navbar */
        .navbar-top { background: #1a3a6b; padding: 10px 0; }
        .navbar-top .brand { color: #fff; font-weight: bold; font-size: 16px; text-decoration: none; }
        .navbar-top .brand span { color: #f0b429; }
        .navbar-top .nav-link { color: rgba(255,255,255,0.85); font-size: 14px; padding: 5px 12px; text-decoration: none; }
        .navbar-top .nav-link:hover { color: #f0b429; }
        .navbar-top .btn-login { background: #f0b429; color: #1a3a6b; font-weight: bold; border-radius: 5px; padding: 5px 14px; font-size: 14px; text-decoration: none; }

        /* Header */
        .page-header { background: #1a3a6b; padding: 28px 0 24px; }
        .page-header .header-inner { display: flex; align-items: center; gap: 16px; }
        .page-header .header-icon { width: 46px; height: 46px; background: rgba(240,180,41,0.15); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .page-header .header-icon i { font-size: 20px; color: #f0b429; }
        .page-header h1 { color: #fff; font-size: 20px; font-weight: 700; margin: 0 0 3px; }
        .page-header p { color: rgba(255,255,255,0.55); font-size: 13px; margin: 0; }

        /* Cards */
        .info-card { background: #fff; border: 1px solid #e4e6ea; border-radius: 12px; padding: 20px; height: 100%; }
        .card-label { font-size: 11px; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: #999; margin-bottom: 16px; }
        .info-row { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; }
        .info-row:last-child { margin-bottom: 0; }
        .info-icon { width: 30px; height: 30px; background: #fff8e8; border-radius: 7px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px; }
        .info-icon i { font-size: 13px; color: #c8922a; }
        .info-main { font-size: 13px; color: #222; line-height: 1.5; }
        .info-main a { color: #1a3a6b; text-decoration: none; }
        .info-sub { font-size: 11px; color: #aaa; margin-top: 1px; }

        /* Developer card */
        .dev-card { background: #1a3a6b; border-radius: 12px; padding: 20px; height: 100%; }
        .dev-label { font-size: 11px; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: rgba(240,180,41,0.65); margin-bottom: 16px; }
        .dev-avatar { width: 42px; height: 42px; background: rgba(240,180,41,0.18); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; color: #f0b429; flex-shrink: 0; }
        .dev-name { font-size: 17px; font-weight: 700; color: #fff; margin: 0 0 2px; }
        .dev-role { font-size: 12px; color: rgba(255,255,255,0.5); margin: 0; }
        .dev-meta { display: flex; gap: 8px; margin-top: 14px; flex-wrap: wrap; }
        .dev-badge { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); border-radius: 6px; padding: 4px 10px; font-size: 11px; color: rgba(255,255,255,0.65); display: flex; align-items: center; gap: 5px; }
        .dev-badge i { font-size: 11px; color: #f0b429; }
        .dev-note { font-size: 11.5px; color: rgba(255,255,255,0.38); border-top: 1px solid rgba(255,255,255,0.08); padding-top: 12px; margin-top: 14px; line-height: 1.6; }

        /* Map */
        .map-wrap { border-radius: 12px; overflow: hidden; border: 1px solid #e4e6ea; }

        /* Footer */
        footer { background: #1a3a6b; color: rgba(255,255,255,0.6); text-align: center; padding: 18px 0; font-size: 13px; margin-top: 40px; }
        footer strong { color: #f0b429; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar-top">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2">
        <a href="index.php" class="brand"><span>SMKN 1</span> Dlanggu</a>
        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="nav-link">Home</a>
            <a href="hubungi.php" class="nav-link">Hubungi Kami</a>
            <a href="login.php" class="btn-login">Login</a>
        </div>
    </div>
</nav>

<!-- Header -->
<div class="page-header">
    <div class="container">
        <div class="header-inner">
            <div class="header-icon"><i class="bi bi-telephone-fill"></i></div>
            <div>
                <h1>Hubungi Kami</h1>
                <p>Informasi kontak dan lokasi SMK Negeri 1 Dlanggu</p>
            </div>
        </div>
    </div>
</div>

<!-- Content -->
<div class="container py-4">
    <div class="row g-3 mb-3">

        <!-- Alamat -->
        <div class="col-12 col-md-4">
            <div class="info-card">
                <div class="card-label">Alamat</div>
                <div class="info-row">
                    <div class="info-icon"><i class="bi bi-pin-map-fill"></i></div>
                    <div>
                        <div class="info-main">Jl. Raya Dlanggu No. 1, Dlanggu</div>
                        <div class="info-sub">Kab. Mojokerto, Jawa Timur 61371</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon"><i class="bi bi-globe"></i></div>
                    <div>
                        <div class="info-main"><a href="https://www.smkn1dlanggu.sch.id" target="_blank">www.smkn1dlanggu.sch.id</a></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon"><i class="bi bi-clock-fill"></i></div>
                    <div>
                        <div class="info-main">Senin &ndash; Jumat</div>
                        <div class="info-sub">07.00 – 15.30 WIB</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kontak -->
        <div class="col-12 col-md-4">
            <div class="info-card">
                <div class="card-label">Kontak</div>
                <div class="info-row">
                    <div class="info-icon"><i class="bi bi-telephone-fill"></i></div>
                    <div>
                        <div class="info-main">(0321) 599199</div>
                        <div class="info-sub">Telepon sekolah</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon"><i class="bi bi-whatsapp"></i></div>
                    <div>
                        <div class="info-main">0812-3456-7890</div>
                        <div class="info-sub">WhatsApp humas</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon"><i class="bi bi-envelope-fill"></i></div>
                    <div>
                        <div class="info-main">smkn1dlanggu@gmail.com</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Developer -->
        <div class="col-12 col-md-4">
            <div class="dev-card">
                <div class="dev-label">Web Programmer</div>
                <div class="d-flex align-items-center gap-3 mb-0">
                    <div class="dev-avatar">MA</div>
                    <div>
                        <div class="dev-name">MdwiAditya</div>
                        <div class="dev-role">Junior Web Programmer</div>
                    </div>
                </div>
                <div class="dev-meta">
                    <div class="dev-badge"><i class="bi bi-person-badge-fill"></i> No. Absen 21</div>
                    <div class="dev-badge"><i class="bi bi-mortarboard-fill"></i> XII RPL 3</div>
                </div>
                <div class="dev-note">
                    Dibuat menggunakan PHP, MySQL, dan Bootstrap 5 sebagai tugas uji kompetensi BNSP tahun 2025.
                </div>
            </div>
        </div>

    </div>

    <!-- Map -->
    <div class="map-wrap">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.2147827965387!2d112.4775489750025!3d-7.5515430924621105!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e78731ce537479f%3A0x350a36480b9ea39f!2sSMK%20Negeri%201%20Dlanggu%20Mojokerto!5e0!3m2!1sid!2sid!4v1776253712277!5m2!1sid!2sid"
            width="100%" height="320" style="border:0; display:block;" allowfullscreen="" loading="lazy">
        </iframe>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <p class="mb-1">&copy; <?= date('Y') ?> <strong>SMK Negeri 1 Dlanggu</strong></p>
        <p class="mb-0" style="font-size:12px;">Jl. Raya Dlanggu, Mojokerto, Jawa Timur</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>