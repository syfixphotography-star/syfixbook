<?php
require_once "config.php";

// Set header ke JSON
header('Content-Type: application/json');

// Ambil semua data booking
$result = $mysqli->query("SELECT * FROM bookings");

$events = [];
while($row = $result->fetch_assoc()) {
    // Tentukan judul event
    $title = $row['nama_klien'];
    
    // Tentukan waktu mulai dan selesai
    $start = $row['tanggal'] . ($row['jam_mulai'] ? 'T' . $row['jam_mulai'] : '');
    $end = $row['tanggal'] . ($row['jam_selesai'] ? 'T' . $row['jam_selesai'] : '');
    
    $events[] = [
        'title' => $title,
        'start' => $start,
        'end' => $end,
        'allDay' => $row['jam_mulai'] ? false : true,
        'extendedProps' => [
            'paket' => $row['paket_custom'] ?? 'N/A'
        ]
    ];
}

// Kembalikan data sebagai JSON
echo json_encode($events);
?>

