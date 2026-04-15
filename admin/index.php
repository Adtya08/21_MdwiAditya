<?php
require_once 'auth_check.php';
require_once '../config.php';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $res = $conn->query("SELECT gambar FROM kegiatan WHERE id = $id");
    if ($res && $row = $res->fetch_assoc()) {
        if (!empty($row['gambar']) && file_exists('../uploads/' . $row['gambar'])) {
            unlink('../uploads/' . $row['gambar']);
        }
    }
    $conn->query("DELETE FROM kegiatan WHERE id = $id");
    header('Location: index.php?msg=deleted');
    exit;
}

$msg = $_GET['msg'] ?? '';
$kegiatan = $conn->query("SELECT * FROM kegiatan ORDER BY tanggal DESC, id DESC");
$total = $conn->query("SELECT COUNT(*) as c FROM kegiatan")->fetch_assoc()['c'];
$bulan = $conn->query("SELECT COUNT(*) as c FROM kegiatan WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SMKN 1 Dlanggu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: sans-serif; background: #f4f4f4; color: #222; }

        .topbar { background: #1a3a6b; color: #fff; padding: 10px 20px; display: flex; align-items: center; justify-content: space-between; }
        .topbar .title { font-weight: bold; font-size: 15px; }
        .topbar .user { font-size: 13px; color: rgba(255,255,255,0.75); }
        .topbar .btn-logout { background: rgba(255,255,255,0.15); color: #fff; border: none; border-radius: 5px; padding: 4px 12px; font-size: 13px; text-decoration: none; }
        .topbar .btn-logout:hover { background: rgba(255,0,0,0.3); color: #fff; }

        .sidebar { width: 200px; background: #fff; border-right: 1px solid #ddd; min-height: calc(100vh - 42px); padding: 16px 0; flex-shrink: 0; }
        .sidebar a { display: block; padding: 9px 20px; font-size: 14px; color: #333; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: #eef2f8; color: #1a3a6b; font-weight: bold; }
        .sidebar .divider { border-top: 1px solid #eee; margin: 8px 0; }

        .main { flex: 1; padding: 20px; }

        .stat-box { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 16px 20px; }
        .stat-box .num { font-size: 28px; font-weight: bold; color: #1a3a6b; }
        .stat-box .label { font-size: 12px; color: #888; margin-top: 2px; }

        .table-box { background: #fff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
        .table-box .tbl-header { padding: 14px 18px; border-bottom: 1px solid #ddd; display: flex; align-items: center; justify-content: space-between; }
        .table-box .tbl-header h5 { font-size: 14px; font-weight: bold; color: #1a3a6b; margin: 0; }
        .btn-add { background: #1a3a6b; color: #fff; border-radius: 5px; padding: 6px 14px; font-size: 13px; font-weight: bold; text-decoration: none; }
        .btn-add:hover { background: #163060; color: #fff; }

        table { width: 100%; font-size: 13px; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 10px 14px; text-align: left; font-size: 12px; color: #666; border-bottom: 1px solid #ddd; }
        td { padding: 10px 14px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafbfc; }

        .alert-msg { border-radius: 6px; padding: 10px 14px; font-size: 13px; margin-bottom: 16px; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="title"><i class="bi bi-grid-fill me-2"></i>Admin &mdash; SMKN 1 Dlanggu</div>
    <div class="d-flex align-items-center gap-3">
        <span class="user"><i class="bi bi-person-fill me-1"></i><?= htmlspecialchars($_SESSION['admin_username']) ?></span>
        <a href="../logout.php" class="btn-logout"><i class="bi bi-box-arrow-left me-1"></i>Logout</a>
    </div>
</div>

<div class="d-flex">
    <div class="sidebar">
        <a href="index.php" class="active"><i class="bi bi-grid me-2"></i>Dashboard</a>
        <a href="tambah.php"><i class="bi bi-plus-circle me-2"></i>Tambah Kegiatan</a>
        <div class="divider"></div>
        <a href="../index.php" target="_blank"><i class="bi bi-house me-2"></i>Lihat Website</a>
        <a href="../hubungi.php" target="_blank"><i class="bi bi-telephone me-2"></i>Hubungi Kami</a>
    </div>

    <div class="main">
        <?php if ($msg === 'deleted'): ?>
        <div class="alert-msg" style="background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;">
            <i class="bi bi-trash me-1"></i>Data kegiatan berhasil dihapus.
        </div>
        <?php elseif ($msg === 'added'): ?>
        <div class="alert-msg" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;">
            <i class="bi bi-check-circle me-1"></i>Data kegiatan berhasil ditambahkan.
        </div>
        <?php elseif ($msg === 'updated'): ?>
        <div class="alert-msg" style="background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af;">
            <i class="bi bi-pencil me-1"></i>Data kegiatan berhasil diperbarui.
        </div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="num"><?= $total ?></div>
                    <div class="label">Total Kegiatan</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="num"><?= $bulan ?></div>
                    <div class="label">Kegiatan Bulan Ini</div>
                </div>
            </div>
        </div>

        <div class="table-box">
            <div class="tbl-header">
                <h5>Daftar Kegiatan</h5>
                <a href="tambah.php" class="btn-add"><i class="bi bi-plus me-1"></i>Tambah</a>
            </div>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    if ($kegiatan && $kegiatan->num_rows > 0):
                        while($row = $kegiatan->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td style="font-weight:600; color:#1a3a6b; max-width:200px;"><?= htmlspecialchars($row['judul']) ?></td>
                        <td style="white-space:nowrap;"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td style="color:#666; max-width:250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= htmlspecialchars($row['deskripsi']) ?></td>
                        <td style="white-space:nowrap;">
                            <a href="edit.php?id=<?= $row['id'] ?>" style="background:#fff8e1;border:1px solid #ffc107;color:#856404;border-radius:4px;padding:4px 10px;font-size:12px;font-weight:600;text-decoration:none;margin-right:4px;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="index.php?delete=<?= $row['id'] ?>"
                               onclick="return confirm('Hapus kegiatan ini?')"
                               style="background:#fff0f0;border:1px solid #fca5a5;color:#dc2626;border-radius:4px;padding:4px 10px;font-size:12px;font-weight:600;text-decoration:none;">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="5" style="text-align:center; color:#888; padding:30px;">Belum ada data kegiatan.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
