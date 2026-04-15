<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', '21_MdwiAditya');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("<div style='padding:20px;background:#fee;color:#c00;font-family:sans-serif;'>
        <strong>Koneksi Database Gagal:</strong> " . $conn->connect_error . "
        <br><small>Pastikan MySQL aktif dan database <b>21_MdwiAditya</b> sudah dibuat dengan mengimport file <b>21_MdwiAditya.sql</b></small>
    </div>");
}

$conn->set_charset("utf8mb4");
?>
