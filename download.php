<?php
require_once "config.php";
check_login();

$type = $_GET['type'] ?? '';

if ($type == 'bookings' || $type == 'transactions') {
    $filename = "data_{$type}_syfix_" . date('Y-m-d') . ".csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');
    $result = $mysqli->query("SELECT * FROM {$type}");
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        fputcsv($output, array_keys($row)); // Tulis header
        
        // Tulis semua baris data
        mysqli_data_seek($result, 0); 
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, $row);
        }
    }
    fclose($output);
    exit;
}
?>