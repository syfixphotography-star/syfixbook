<?php
/**
 * File actions.php (Versi Final & Stabil)
 * Menangani semua logika Create, Update, Delete untuk booking dan transaksi.
 * Telah diperiksa ulang untuk memastikan semua bind_param sudah benar.
 */

session_start();
require_once "config.php";

// Aktifkan pelaporan error untuk debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Pastikan hanya pengguna yang sudah login yang bisa akses
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Ambil aksi yang diminta
$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {

        case 'add_booking':
            $booking_id  = uniqid('B_');
            $dp          = !empty($_POST['dp']) ? floatval($_POST['dp']) : 0;
            $jam_mulai   = !empty($_POST['jam_mulai']) ? $_POST['jam_mulai'] : null;
            $jam_selesai = !empty($_POST['jam_selesai']) ? $_POST['jam_selesai'] : null;

            $stmt = $mysqli->prepare("INSERT INTO bookings (id, nama_klien, tanggal, jam_mulai, jam_selesai, paket, nomor_hp, tempat, dp, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssdd", $booking_id, $_POST['nama_klien'], $_POST['tanggal'], $jam_mulai, $jam_selesai, $_POST['paket'], $_POST['nomor_hp'], $_POST['tempat'], $dp, $_POST['total']);
            $stmt->execute();

            if ($dp > 0) {
                $trans_id  = uniqid('T_');
                $deskripsi = "DP Booking - " . $_POST['nama_klien'];
                $stmt_trans = $mysqli->prepare("INSERT INTO transactions (id, deskripsi, jumlah, tipe, tanggal, booking_id) VALUES (?, ?, ?, 'pemasukan', ?, ?)");
                $stmt_trans->bind_param("ssdss", $trans_id, $deskripsi, $dp, $_POST['tanggal'], $booking_id);
                $stmt_trans->execute();
            }
            break;

        case 'edit_booking':
            $booking_id  = $_POST['id'];
            $dp          = !empty($_POST['dp']) ? floatval($_POST['dp']) : 0;
            $tanggal     = $_POST['tanggal'];
            $nama_klien  = $_POST['nama_klien'];
            $jam_mulai   = !empty($_POST['jam_mulai']) ? $_POST['jam_mulai'] : null;
            $jam_selesai = !empty($_POST['jam_selesai']) ? $_POST['jam_selesai'] : null;

            $stmt = $mysqli->prepare("UPDATE bookings SET nama_klien=?, tanggal=?, jam_mulai=?, jam_selesai=?, paket=?, nomor_hp=?, tempat=?, dp=?, total=? WHERE id=?");
            $stmt->bind_param("sssssssdds", $nama_klien, $tanggal, $jam_mulai, $jam_selesai, $_POST['paket'], $_POST['nomor_hp'], $_POST['tempat'], $dp, $_POST['total'], $booking_id);
            $stmt->execute();
            
            $stmt_find = $mysqli->prepare("SELECT id FROM transactions WHERE booking_id = ? AND deskripsi LIKE 'DP Booking%'");
            $stmt_find->bind_param("s", $booking_id);
            $stmt_find->execute();
            $existing_trans = $stmt_find->get_result()->fetch_assoc();

            if ($existing_trans) {
                if ($dp > 0) {
                    $deskripsi = "DP Booking - " . $nama_klien;
                    $stmt_update = $mysqli->prepare("UPDATE transactions SET jumlah=?, tanggal=?, deskripsi=? WHERE id=?");
                    // Perbaikan ada di sini: "dsss" (4 tipe untuk 4 variabel)
                    $stmt_update->bind_param("dsss", $dp, $tanggal, $deskripsi, $existing_trans['id']);
                    $stmt_update->execute();
                } else {
                    $stmt_delete = $mysqli->prepare("DELETE FROM transactions WHERE id=?");
                    $stmt_delete->bind_param("s", $existing_trans['id']);
                    $stmt_delete->execute();
                }
            } else if ($dp > 0) {
                $trans_id  = uniqid('T_');
                $deskripsi = "DP Booking - " . $nama_klien;
                $stmt_new = $mysqli->prepare("INSERT INTO transactions (id, deskripsi, jumlah, tipe, tanggal, booking_id) VALUES (?, ?, ?, 'pemasukan', ?, ?)");
                $stmt_new->bind_param("ssdss", $trans_id, $deskripsi, $dp, $tanggal, $booking_id);
                $stmt_new->execute();
            }
            break;

        case 'delete_booking':
            $booking_id = $_GET['id'];
            $stmt_del_trans = $mysqli->prepare("DELETE FROM transactions WHERE booking_id = ?");
            $stmt_del_trans->bind_param("s", $booking_id);
            $stmt_del_trans->execute();

            $stmt = $mysqli->prepare("DELETE FROM bookings WHERE id = ?");
            $stmt->bind_param("s", $booking_id);
            $stmt->execute();
            break;

        case 'mark_as_paid':
            $booking_id = $_GET['id'];
            $stmt_get = $mysqli->prepare("SELECT * FROM bookings WHERE id = ?");
            $stmt_get->bind_param("s", $booking_id);
            $stmt_get->execute();
            $booking = $stmt_get->get_result()->fetch_assoc();

            if ($booking) {
                $sisa_pembayaran = floatval($booking['total']) - floatval($booking['dp']);
                if ($sisa_pembayaran > 0) {
                    $trans_id  = uniqid('T_');
                    $deskripsi = "Pelunasan Booking - " . $booking['nama_klien'];
                    $stmt_trans = $mysqli->prepare("INSERT INTO transactions (id, deskripsi, jumlah, tipe, tanggal, booking_id) VALUES (?, ?, ?, 'pemasukan', ?, ?)");
                    $stmt_trans->bind_param("ssdss", $trans_id, $deskripsi, $sisa_pembayaran, $booking['tanggal'], $booking_id);
                    $stmt_trans->execute();
                }
                $stmt_update = $mysqli->prepare("UPDATE bookings SET status='lunas' WHERE id=?");
                $stmt_update->bind_param("s", $booking_id);
                $stmt_update->execute();
            }
            break;

        case 'unmark_as_paid':
            $booking_id = $_GET['id'];
            $stmt_del = $mysqli->prepare("DELETE FROM transactions WHERE booking_id = ? AND deskripsi LIKE 'Pelunasan Booking%'");
            $stmt_del->bind_param("s", $booking_id);
            $stmt_del->execute();
            
            $stmt_update = $mysqli->prepare("UPDATE bookings SET status='pending' WHERE id=?");
            $stmt_update->bind_param("s", $booking_id);
            $stmt_update->execute();
            break;
            
        case 'add_transaction':
            $trans_id = uniqid('T_');
            $stmt = $mysqli->prepare("INSERT INTO transactions (id, deskripsi, jumlah, tipe, tanggal) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdss", $trans_id, $_POST['deskripsi'], $_POST['jumlah'], $_POST['tipe'], $_POST['tanggal']);
            $stmt->execute();
            break;

        case 'delete_transaction':
            $stmt = $mysqli->prepare("DELETE FROM transactions WHERE id = ? AND booking_id IS NULL");
            $stmt->bind_param("s", $_GET['id']);
            $stmt->execute();
            break;
    }
} catch (mysqli_sql_exception $e) {
    // Jika terjadi error, tampilkan pesan yang detail agar mudah diperbaiki.
    http_response_code(500);
    echo "<h1>Terjadi Error Fatal pada Database</h1>";
    echo "<pre style='background-color:#fdd; border:1px solid #f00; padding:15px; border-radius:5px; font-family:monospace;'>";
    echo "<strong>Pesan Error:</strong> " . htmlspecialchars($e->getMessage()) . "\n\n";
    echo "<strong>Terjadi di File:</strong> " . $e->getFile() . " (Baris: " . $e->getLine() . ")";
    echo "</pre>";
    exit; // Hentikan script agar tidak redirect
}

// Jika semua berhasil, kembali ke halaman utama
header("location: index.php");
exit;