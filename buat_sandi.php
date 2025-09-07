<?php
// File ini hanya untuk membuat hash password. Hapus setelah digunakan!

$password_anda = 'syfix12345';

// Membuat hash yang aman
$hash_hasil = password_hash($password_anda, PASSWORD_DEFAULT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pembuat Hash Sandi</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; line-height: 1.6; }
        textarea { width: 100%; height: 80px; font-family: monospace; font-size: 1rem; padding: 0.5rem; }
        h1 { color: #333; }
        strong { color: #d9534f; }
    </style>
</head>
<body>
    <h1>Pembuat Hash Sandi untuk Aplikasi Anda</h1>
    <p>Password yang akan di-hash: <strong><?= htmlspecialchars($password_anda) ?></strong></p>
    <p>Salin SELURUH teks di bawah ini dan tempel ke database Anda:</p>
    <textarea readonly onclick="this.select();"><?= htmlspecialchars($hash_hasil) ?></textarea>
    <p><strong>PENTING:</strong> Setelah selesai, hapus file <strong>buat_sandi.php</strong> ini dari server Anda demi keamanan.</p>
</body>
</html>