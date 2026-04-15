<?php
require_once 'config.php';

$sql = "SELECT * FROM kegiatan ORDER BY tanggal DESC, id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 1 Dlanggu - Informasi Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: sans-serif; background: #f4f4f4; color: #222; }

        .navbar-top { background: #1a3a6b; padding: 10px 0; }
        .navbar-top .brand { color: #fff; font-weight: bold; font-size: 16px; text-decoration: none; }
        .navbar-top .brand span { color: #f0b429; }
        .navbar-top .nav-link { color: rgba(255,255,255,0.85); font-size: 14px; padding: 5px 12px; }
        .navbar-top .nav-link:hover { color: #f0b429; }
        .navbar-top .btn-login { background: #f0b429; color: #1a3a6b; font-weight: bold; border-radius: 5px; padding: 5px 14px; font-size: 14px; text-decoration: none; }
        .navbar-top .btn-login:hover { background: #e0a020; color: #1a3a6b; }

        .page-header { background: #1a3a6b; color: #fff; padding: 36px 0 32px; border-bottom: 4px solid #f0b429; }
        .page-header h1 { font-size: 26px; font-weight: bold; margin-bottom: 6px; }
        .page-header p { font-size: 14px; color: rgba(255,255,255,0.75); margin: 0; }

        .kegiatan-card { background: #fff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; height: 100%; display: flex; flex-direction: column; }
        .card-img-area { height: 180px; background: #dde3ee; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .card-img-area img { width: 100%; height: 100%; object-fit: cover; }
        .card-img-area .icon-placeholder { font-size: 40px; color: #7a92b8; }
        .card-content { padding: 16px; flex: 1; display: flex; flex-direction: column; }
        .card-date { font-size: 12px; color: #666; margin-bottom: 8px; }
        .card-title { font-size: 15px; font-weight: bold; color: #1a3a6b; margin-bottom: 8px; }
        .card-desc { font-size: 13px; color: #555; flex: 1; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; }
        .badge-terbaru { display: inline-block; background: #fff3cd; color: #856404; border: 1px solid #ffc107; font-size: 11px; padding: 2px 8px; border-radius: 4px; margin-top: 10px; }

        .empty-state { text-align: center; padding: 60px 20px; color: #888; }

        footer { background: #1a3a6b; color: rgba(255,255,255,0.7); text-align: center; padding: 20px 0; font-size: 13px; margin-top: 40px; }
        footer strong { color: #f0b429; }
    </style>
</head>
<body>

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

<div class="page-header">
    <div class="container">
        <h1>Portal Informasi Kegiatan Sekolah</h1>
        <p>SMK Negeri 1 Dlanggu &mdash; Kabupaten Mojokerto, Jawa Timur</p>
    </div>
</div>

<div class="container py-4">
    <h5 style="color:#1a3a6b; margin-bottom:20px; border-left:4px solid #f0b429; padding-left:10px;">
        Kegiatan Terbaru
    </h5>

    <?php
    $count = 0;
    if ($result && $result->num_rows > 0):
    ?>
    <div class="row g-3">
        <?php while($row = $result->fetch_assoc()): $count++; ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="kegiatan-card">
                <div class="card-img-area">
                    <?php if (!empty($row['gambar']) && file_exists('uploads/' . $row['gambar'])): ?>
                        <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
                    <?php else: ?>
                        <i class="bi bi-calendar-event icon-placeholder"></i>
                    <?php endif; ?>
                </div>
                <div class="card-content">
                    <div class="card-date"><i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($row['tanggal'])) ?></div>
                    <div class="card-title"><?= htmlspecialchars($row['judul']) ?></div>
                    <div class="card-desc"><?= htmlspecialchars($row['deskripsi']) ?></div>
                    <?php if ($count === 1): ?><span class="badge-terbaru">&#9733; Terbaru</span><?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <i class="bi bi-inbox" style="font-size:48px; display:block; margin-bottom:12px;"></i>
        <p>Belum ada data kegiatan.</p>
    </div>
    <?php endif; ?>
</div>

<footer>
    <div class="container">
        <p class="mb-1">&copy; <?= date('Y') ?> <strong>SMK Negeri 1 Dlanggu</strong></p>
        <p class="mb-0" style="font-size:12px;">Jl. Raya Dlanggu, Mojokerto, Jawa Timur</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
