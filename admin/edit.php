<?php
require_once 'auth_check.php';
require_once '../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM kegiatan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) { header('Location: index.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? '');
    $gambar_nama = $data['gambar'];

    if (empty($judul) || empty($deskripsi) || empty($tanggal)) {
        $error = 'Semua field wajib diisi.';
    } else {
        if (!empty($_FILES['gambar']['name'])) {
            $allowed = ['jpg','jpeg','png','gif','webp'];
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $error = 'Format gambar tidak didukung.';
            } elseif ($_FILES['gambar']['size'] > 5 * 1024 * 1024) {
                $error = 'Ukuran gambar maksimal 5MB.';
            } else {
                if (!empty($gambar_nama) && file_exists('../uploads/' . $gambar_nama)) {
                    unlink('../uploads/' . $gambar_nama);
                }
                if (!is_dir('../uploads')) mkdir('../uploads', 0755, true);
                $gambar_nama = uniqid('img_') . '.' . $ext;
                move_uploaded_file($_FILES['gambar']['tmp_name'], '../uploads/' . $gambar_nama);
            }
        }

        if (!$error) {
            $stmt = $conn->prepare("UPDATE kegiatan SET judul=?, deskripsi=?, tanggal=?, gambar=? WHERE id=?");
            $stmt->bind_param("ssssi", $judul, $deskripsi, $tanggal, $gambar_nama, $id);
            if ($stmt->execute()) {
                header('Location: index.php?msg=updated');
                exit;
            } else {
                $error = 'Gagal memperbarui data.';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: sans-serif; background: #f4f4f4; color: #222; }
        .topbar { background: #1a3a6b; color: #fff; padding: 10px 20px; display: flex; align-items: center; justify-content: space-between; }
        .topbar .title { font-weight: bold; font-size: 15px; }
        .topbar .btn-logout { background: rgba(255,255,255,0.15); color: #fff; border: none; border-radius: 5px; padding: 4px 12px; font-size: 13px; text-decoration: none; }
        .sidebar { width: 200px; background: #fff; border-right: 1px solid #ddd; min-height: calc(100vh - 42px); padding: 16px 0; flex-shrink: 0; }
        .sidebar a { display: block; padding: 9px 20px; font-size: 14px; color: #333; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: #eef2f8; color: #1a3a6b; font-weight: bold; }
        .sidebar .divider { border-top: 1px solid #eee; margin: 8px 0; }
        .main { flex: 1; padding: 24px; }
        .form-box { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 24px; max-width: 600px; }
        .form-box h5 { font-size: 15px; font-weight: bold; color: #1a3a6b; border-bottom: 2px solid #f0b429; padding-bottom: 8px; margin-bottom: 20px; }
        .form-label { font-size: 13px; font-weight: 600; color: #333; }
        .form-control { font-size: 14px; border-radius: 5px; }
        .btn-save { background: #1a3a6b; color: #fff; border: none; border-radius: 5px; padding: 9px 20px; font-size: 14px; font-weight: bold; }
        .btn-save:hover { background: #163060; color: #fff; }
        .alert-err { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; border-radius: 5px; padding: 10px 14px; font-size: 13px; margin-bottom: 16px; }
        .img-preview { max-width: 200px; border-radius: 5px; border: 1px solid #ddd; margin-top: 8px; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="title"><i class="bi bi-grid-fill me-2"></i>Admin &mdash; SMKN 1 Dlanggu</div>
    <a href="../logout.php" class="btn-logout"><i class="bi bi-box-arrow-left me-1"></i>Logout</a>
</div>

<div class="d-flex">
    <div class="sidebar">
        <a href="index.php"><i class="bi bi-grid me-2"></i>Dashboard</a>
        <a href="tambah.php"><i class="bi bi-plus-circle me-2"></i>Tambah Kegiatan</a>
        <div class="divider"></div>
        <a href="../index.php" target="_blank"><i class="bi bi-house me-2"></i>Lihat Website</a>
    </div>

    <div class="main">
        <div class="form-box">
            <h5><i class="bi bi-pencil me-1"></i>Edit Kegiatan</h5>

            <?php if ($error): ?>
            <div class="alert-err"><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="edit.php?id=<?= $id ?>" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Judul Kegiatan <span style="color:red">*</span></label>
                    <input type="text" class="form-control" name="judul"
                        value="<?= htmlspecialchars($_POST['judul'] ?? $data['judul']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal <span style="color:red">*</span></label>
                    <input type="date" class="form-control" name="tanggal"
                        value="<?= htmlspecialchars($_POST['tanggal'] ?? $data['tanggal']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi <span style="color:red">*</span></label>
                    <textarea class="form-control" name="deskripsi" rows="4" required><?= htmlspecialchars($_POST['deskripsi'] ?? $data['deskripsi']) ?></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label">Gambar (kosongkan jika tidak diganti)</label>
                    <?php if (!empty($data['gambar']) && file_exists('../uploads/' . $data['gambar'])): ?>
                        <div><img src="../uploads/<?= htmlspecialchars($data['gambar']) ?>" class="img-preview" alt="Gambar saat ini"></div>
                        <div style="font-size:12px; color:#888; margin-bottom:6px;">Gambar saat ini</div>
                    <?php endif; ?>
                    <input type="file" class="form-control" name="gambar" accept="image/*">
                    <div style="font-size:12px; color:#888; margin-top:4px;">Format: JPG, PNG, GIF. Maks 5MB.</div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-save"><i class="bi bi-save me-1"></i>Update</button>
                    <a href="index.php" style="background:#e5e7eb;color:#333;border-radius:5px;padding:9px 16px;font-size:14px;text-decoration:none;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
