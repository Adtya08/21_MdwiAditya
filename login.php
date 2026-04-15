<?php
session_start();

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin/index.php');
    exit;
}

require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Username dan password tidak boleh kosong.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: admin/index.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - SMKN 1 Dlanggu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #1a3a6b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-box {
            background: #fff;
            border-radius: 8px;
            padding: 32px;
            width: 100%;
            max-width: 380px;
        }
        .login-box h2 {
            font-size: 18px;
            font-weight: bold;
            color: #1a3a6b;
            margin-bottom: 4px;
        }
        .login-box .sub {
            font-size: 13px;
            color: #888;
            margin-bottom: 24px;
        }
        .form-label { font-size: 13px; font-weight: 600; color: #333; }
        .form-control { font-size: 14px; border-radius: 5px; }
        .btn-submit {
            background: #1a3a6b;
            color: #fff;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
        }
        .btn-submit:hover { background: #163060; color: #fff; }
        .back-link {
            text-align: center;
            margin-top: 16px;
        }
        .back-link a { font-size: 13px; color: rgba(255,255,255,0.7); text-decoration: none; }
        .back-link a:hover { color: #f0b429; }
        .alert-err {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 5px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
<div>
    <div class="login-box">
        <h2>Login Administrator</h2>
        <p class="sub">SMKN 1 Dlanggu &mdash; Panel Admin</p>

        <?php if ($error): ?>
        <div class="alert-err"><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                    placeholder="Masukkan username" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" name="password"
                        id="passInput" placeholder="Masukkan password" required>
                    <button class="btn btn-outline-secondary" type="button"
                        onclick="var i=document.getElementById('passInput'); i.type=i.type==='password'?'text':'password'">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-submit">Masuk</button>
        </form>
    </div>
    <div class="back-link">
        <a href="index.php"><i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Utama</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
