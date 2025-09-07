<?php
require_once "config.php";
check_login(); // Memastikan pengguna sudah login

// Mengambil semua data dari database
$bookings_result = $mysqli->query("SELECT * FROM bookings ORDER BY tanggal DESC, created_at DESC");
$transactions_result = $mysqli->query("SELECT * FROM transactions ORDER BY tanggal DESC, id DESC");

$bookings = [];
while($row = $bookings_result->fetch_assoc()) {
    $bookings[] = $row;
}

$transactions = [];
while($row = $transactions_result->fetch_assoc()) {
    $transactions[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Syfix Photography</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar { transition: transform 0.3s ease-in-out; }
        .sidebar-link { transition: background-color 0.2s, color 0.2s; }
        .sidebar-link:hover, .sidebar-link.active { background-color: #4338ca; color: white; }
        .page { display: none; }
        .page.active { display: block; animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(1rem); } to { opacity: 1; transform: translateY(0); } }
        .modal { display: none; }
        .modal.flex { display: flex; }
        @media print {
            body * { visibility: hidden; }
            #invoice-modal, #invoice-modal * { visibility: visible; }
            #invoice-modal { position: absolute; left: 0; top: 0; width: 100%; }
            .invoice-modal-content { box-shadow: none; margin: 0; width: 100%; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100">

    <div class="relative min-h-screen md:flex">
        <!-- Mobile Menu Button -->
        <div class="md:hidden flex justify-between items-center bg-gray-800 text-white p-4 no-print">
            <span class="text-xl font-bold tracking-wider">SYFIX</span>
            <button id="mobile-menu-button" class="text-white focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>

        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-gray-800 text-white flex flex-col no-print absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 sidebar z-30">
            <div class="h-20 flex items-center justify-center bg-gray-900 shadow-lg">
                <i class="fas fa-camera-retro text-2xl text-indigo-400"></i>
                <span class="ml-3 text-xl font-bold tracking-wider">SYFIX</span>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="#" onclick="showPage('booking')" id="nav-booking" class="sidebar-link active flex items-center py-2.5 px-4 rounded-lg">
                    <i class="fas fa-book-bookmark fa-fw mr-3 w-5"></i>Booking
                </a>
                <a href="#" onclick="showPage('finance')" id="nav-finance" class="sidebar-link flex items-center py-2.5 px-4 rounded-lg">
                    <i class="fas fa-chart-pie fa-fw mr-3 w-5"></i>Ringkasan Finansial
                </a>
                 <a href="#" onclick="showPage('reports')" id="nav-reports" class="sidebar-link flex items-center py-2.5 px-4 rounded-lg">
                    <i class="fas fa-file-contract fa-fw mr-3 w-5"></i>Laporan Detail
                </a>
            </nav>
            <div class="p-4 border-t border-gray-700">
                <p class="text-sm text-gray-400">Login sebagai:</p>
                <p class="font-semibold"><?= htmlspecialchars($_SESSION["username"]); ?></p>
                <a href="logout.php" class="flex items-center justify-center w-full mt-3 bg-red-600 hover:bg-red-700 py-2 rounded-lg text-sm font-semibold tracking-wide"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <div class="p-6 md:p-8">
                <!-- ================== -->
                <!-- HALAMAN BOOKING    -->
                <!-- ================== -->
                <div id="booking" class="page active">
                    <h1 class="text-3xl font-bold text-gray-800 mb-6">Manajemen Booking</h1>
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-1">
                             <div class="bg-white p-6 rounded-xl shadow-lg">
                                <h2 class="text-xl font-bold mb-4 text-gray-700">Tambah Booking Baru</h2>
                                <form action="actions.php" method="POST" class="space-y-4">
                                    <input type="hidden" name="action" value="add_booking">
                                    <input type="text" name="nama_klien" placeholder="Nama Klien" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                    <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div><label class="text-sm font-medium text-gray-600">Jam Mulai</label><input type="time" name="jam_mulai" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"></div>
                                        <div><label class="text-sm font-medium text-gray-600">Jam Selesai</label><input type="time" name="jam_selesai" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"></div>
                                    </div>
                                    <input type="text" name="paket" placeholder="Paket (cth: Family)" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <input type="tel" name="nomor_hp" placeholder="Nomor HP" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <input type="text" name="tempat" placeholder="Tempat / Lokasi" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <input type="number" step="1000" name="dp" placeholder="DP (Rp)" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <input type="number" step="1000" name="total" placeholder="Total (Rp)" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-indigo-700 transition shadow-md"><i class="fas fa-plus-circle mr-2"></i>Simpan Booking</button>
                                </form>
                            </div>
                        </div>
                        <div class="lg:col-span-2">
                             <div class="bg-white p-6 rounded-xl shadow-lg">
                                <div class="flex justify-between items-center mb-4">
                                    <h2 class="text-xl font-bold text-gray-700">Daftar Booking</h2>
                                    <a href="download.php?type=bookings" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-sm font-semibold"><i class="fas fa-download mr-2"></i>CSV</a>
                                </div>
                                <div id="booking-list" class="space-y-4 max-h-[70vh] overflow-y-auto pr-2">
                                    <?php if (!empty($bookings)): ?>
                                        <?php foreach($bookings as $b): ?>
                                        <div class="border rounded-lg p-4 bg-gray-50 hover:shadow-md transition">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <p class="font-bold text-lg text-gray-800"><?= htmlspecialchars($b['nama_klien']) ?></p>
                                                    <p class="text-sm text-gray-500 mt-1"><i class="fas fa-calendar-alt fa-fw mr-2 text-gray-400"></i><?= date('d M Y', strtotime($b['tanggal'])) ?> &nbsp; <i class="fas fa-clock fa-fw mr-2 text-gray-400"></i><?= $b['jam_mulai'] ? date('H:i', strtotime($b['jam_mulai'])) : '-' ?></p>
                                                </div>
                                                <div class="text-right flex-shrink-0">
                                                    <?php if ($b['status'] == 'lunas'): ?>
                                                        <span class="px-3 py-1 text-xs font-bold text-green-800 bg-green-200 rounded-full">Lunas</span>
                                                    <?php else: ?>
                                                        <span class="px-3 py-1 text-xs font-bold text-yellow-800 bg-yellow-200 rounded-full">Pending</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                             <div class="mt-3 flex justify-between items-end">
                                                <div>
                                                    <p class="text-sm text-gray-600"><i class="fas fa-box fa-fw mr-2 text-gray-400"></i>Paket: <span class="font-semibold"><?= htmlspecialchars($b['paket']) ?: 'N/A' ?></span></p>
                                                    <p class="text-sm text-gray-600 mt-1"><i class="fas fa-money-bill-wave fa-fw mr-2 text-gray-400"></i>Total: <span class="font-bold text-indigo-600">Rp <?= number_format($b['total'], 0, ',', '.') ?></span></p>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <?php if ($b['status'] == 'pending'): ?>
                                                        <a href="actions.php?action=mark_as_paid&id=<?= $b['id'] ?>" onclick="return confirm('Yakin tandai LUNAS? Sisa pembayaran akan ditambahkan ke laporan keuangan.')" class="bg-green-500 text-white px-3 py-1 rounded-md hover:bg-green-600 text-sm font-semibold"><i class="fas fa-check"></i> Lunas</a>
                                                    <?php else: ?>
                                                        <a href="actions.php?action=unmark_as_paid&id=<?= $b['id'] ?>" onclick="return confirm('Yakin BATALKAN status lunas? Transaksi pelunasan akan dihapus.')" class="bg-yellow-500 text-white px-3 py-1 rounded-md hover:bg-yellow-600 text-sm font-semibold"><i class="fas fa-times"></i> Batal Lunas</a>
                                                    <?php endif; ?>
                                                    <button onclick='openEditModal(<?= json_encode($b) ?>)' class="text-gray-500 hover:text-blue-600 w-8 h-8 rounded-full hover:bg-blue-100 flex items-center justify-center"><i class="fas fa-edit"></i></button>
                                                    <button onclick='generateInvoice(<?= json_encode($b) ?>)' class="text-gray-500 hover:text-green-600 w-8 h-8 rounded-full hover:bg-green-100 flex items-center justify-center"><i class="fas fa-file-invoice"></i></button>
                                                    <a href="actions.php?action=delete_booking&id=<?= $b['id'] ?>" onclick="return confirm('Yakin ingin menghapus booking ini?')" class="text-gray-500 hover:text-red-600 w-8 h-8 rounded-full hover:bg-red-100 flex items-center justify-center"><i class="fas fa-trash-alt"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-center text-gray-500 py-10">Belum ada data booking.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===================== -->
                <!-- HALAMAN RINGKASAN FINANSIAL -->
                <!-- ===================== -->
                <div id="finance" class="page">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
                         <h1 class="text-3xl font-bold text-gray-800 mb-4 sm:mb-0">Ringkasan Finansial</h1>
                         <div class="flex items-center space-x-2">
                            <i class="fas fa-filter text-gray-400"></i>
                            <select id="finance-month-filter" class="w-full sm:w-auto p-2 border rounded-md bg-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <!-- Opsi diisi oleh JavaScript -->
                            </select>
                        </div>
                    </div>
                    <!-- Ringkasan Keuangan -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white p-5 rounded-xl shadow-lg flex items-center"><div class="p-4 bg-green-100 rounded-full mr-4"><i class="fas fa-arrow-down text-2xl text-green-600"></i></div><div><h3 class="font-semibold text-gray-500">Pemasukan Aktual</h3><p id="total-pemasukan" class="text-2xl font-bold text-gray-800">Rp 0</p></div></div>
                        <div class="bg-white p-5 rounded-xl shadow-lg flex items-center"><div class="p-4 bg-red-100 rounded-full mr-4"><i class="fas fa-arrow-up text-2xl text-red-600"></i></div><div><h3 class="font-semibold text-gray-500">Pengeluaran Aktual</h3><p id="total-pengeluaran" class="text-2xl font-bold text-gray-800">Rp 0</p></div></div>
                        <div class="bg-white p-5 rounded-xl shadow-lg flex items-center"><div class="p-4 bg-indigo-100 rounded-full mr-4"><i class="fas fa-chart-line text-2xl text-indigo-600"></i></div><div><h3 class="font-semibold text-gray-500">Laba Bersih</h3><p id="laba-bersih" class="text-2xl font-bold text-gray-800">Rp 0</p></div></div>
                        <div class="bg-white p-5 rounded-xl shadow-lg flex items-center"><div class="p-4 bg-purple-100 rounded-full mr-4"><i class="fas fa-file-invoice-dollar text-2xl text-purple-600"></i></div><div><h3 class="font-semibold text-gray-500">Potensi Pemasukan</h3><p id="potensi-pemasukan" class="text-2xl font-bold text-gray-800">Rp 0</p></div></div>
                        <div class="bg-white p-5 rounded-xl shadow-lg flex items-center"><div class="p-4 bg-sky-100 rounded-full mr-4"><i class="fas fa-sack-dollar text-2xl text-sky-600"></i></div><div><h3 class="font-semibold text-gray-500">Potensi Laba</h3><p id="potensi-laba-bersih" class="text-2xl font-bold text-gray-800">Rp 0</p></div></div>
                        <div class="bg-white p-5 rounded-xl shadow-lg flex items-center"><div class="p-4 bg-yellow-100 rounded-full mr-4"><i class="fas fa-hand-holding-dollar text-2xl text-yellow-600"></i></div><div><h3 class="font-semibold text-gray-500">Sisa Tagihan</h3><p id="sisa-tagihan" class="text-2xl font-bold text-gray-800">Rp 0</p></div></div>
                    </div>
                </div>

                <!-- ===================== -->
                <!-- HALAMAN LAPORAN DETAIL   -->
                <!-- ===================== -->
                <div id="reports" class="page">
                     <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
                         <h1 class="text-3xl font-bold text-gray-800 mb-4 sm:mb-0">Laporan Detail</h1>
                         <div class="flex items-center space-x-2">
                            <i class="fas fa-filter text-gray-400"></i>
                            <select id="report-month-filter" class="w-full sm:w-auto p-2 border rounded-md bg-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <!-- Opsi diisi oleh JavaScript -->
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
                        <div class="lg:col-span-2">
                             <div class="bg-white p-6 rounded-xl shadow-lg">
                                <h2 class="text-xl font-bold mb-4 text-gray-700">Tambah Transaksi Manual</h2>
                                <form action="actions.php" method="POST" class="space-y-4">
                                    <input type="hidden" name="action" value="add_transaction">
                                    <input type="text" name="deskripsi" placeholder="Deskripsi (cth: Beli Bensin)" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                    <input type="number" step="1000" name="jumlah" placeholder="Jumlah (Rp)" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                    <select name="tipe" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                        <option value="pengeluaran">Pengeluaran</option>
                                        <option value="pemasukan">Pemasukan</option>
                                    </select>
                                    <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-indigo-700 transition shadow-md"><i class="fas fa-plus-circle mr-2"></i>Tambah Transaksi</button>
                                </form>
                            </div>
                        </div>
                        <div class="lg:col-span-3">
                            <div class="bg-white p-6 rounded-xl shadow-lg">
                                <div class="flex justify-between items-center mb-4">
                                    <h2 class="text-xl font-bold text-gray-700">Riwayat Transaksi</h2>
                                    <a href="download.php?type=transactions" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-sm font-semibold"><i class="fas fa-download mr-2"></i>CSV</a>
                                </div>
                                <div id="transaction-list" class="space-y-1 max-h-[60vh] overflow-y-auto pr-2">
                                    <!-- Data diisi oleh JavaScript -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Modals -->
    <div id="invoice-modal" class="modal fixed inset-0 bg-black bg-opacity-50 justify-center items-center p-4 z-50"><div class="invoice-modal-content bg-white rounded-lg shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto"></div></div>
    <div id="edit-booking-modal" class="modal fixed inset-0 bg-black bg-opacity-50 justify-center items-center p-4 z-50">
        <div class="bg-white rounded-lg shadow-2xl p-8 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
             <h2 class="text-2xl font-bold mb-4">Edit Booking</h2>
             <form action="actions.php" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="edit_booking">
                <input type="hidden" name="id" id="edit-id">
                <input type="text" name="nama_klien" id="edit-nama_klien" placeholder="Nama Klien" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                <input type="date" name="tanggal" id="edit-tanggal" class="w-full p-3 bg-gray-50 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="text-sm">Jam Mulai</label><input type="time" name="jam_mulai" id="edit-jam_mulai" class="w-full p-3 bg-gray-50 border rounded-md"></div>
                    <div><label class="text-sm">Jam Selesai</label><input type="time" name="jam_selesai" id="edit-jam_selesai" class="w-full p-3 bg-gray-50 border rounded-md"></div>
                </div>
                <input type="text" name="paket" id="edit-paket" placeholder="Paket" class="w-full p-3 bg-gray-50 border rounded-md">
                <input type="tel" name="nomor_hp" id="edit-nomor_hp" placeholder="Nomor HP" class="w-full p-3 bg-gray-50 border rounded-md">
                <input type="text" name="tempat" id="edit-tempat" placeholder="Tempat" class="w-full p-3 bg-gray-50 border rounded-md">
                <input type="number" step="1000" name="dp" id="edit-dp" placeholder="DP (Rp)" class="w-full p-3 bg-gray-50 border rounded-md">
                <input type="number" step="1000" name="total" id="edit-total" placeholder="Total (Rp)" class="w-full p-3 bg-gray-50 border rounded-md" required>
                <div class="flex justify-end space-x-4 mt-6">
                    <button type="button" onclick="closeEditModal()" class="bg-gray-200 text-gray-700 font-bold py-2 px-6 rounded-lg hover:bg-gray-300">Batal</button>
                    <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-indigo-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const allBookings = <?= json_encode($bookings) ?>;
        const allTransactions = <?= json_encode($transactions) ?>;
        
        function showPage(pageId) {
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
            document.getElementById(pageId).classList.add('active');
            document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
            document.getElementById(`nav-${pageId}`).classList.add('active');
            if (window.innerWidth < 768) {
                document.getElementById('sidebar').classList.add('-translate-x-full');
            }
        }
        
        function formatCurrency(n) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n); }

        function generateInvoice(booking) {
            const sisa = booking.total - booking.dp;
            const waktu = (booking.jam_mulai && booking.jam_selesai) ? `${booking.jam_mulai.substring(0,5)} - ${booking.jam_selesai.substring(0,5)}` : (booking.jam_mulai ? booking.jam_mulai.substring(0,5) : 'N/A');
            const tgl = new Date(booking.tanggal).toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'});
            
            const content = `<div class="p-8"><div class="flex justify-between items-start mb-8 border-b pb-6"><div><h2 class="text-3xl font-bold text-gray-800">INVOICE</h2><p class="text-gray-500">Booking ID: ${booking.id}</p></div><div class="text-right"><h3 class="text-xl font-bold text-gray-800">Syfix Photography</h3><p class="text-gray-600">IG: @syfix_photography</p></div></div><div class="grid grid-cols-2 gap-4 mb-8"><div><h4 class="text-sm font-semibold text-gray-500 uppercase mb-2">Ditagihkan Kepada:</h4><p class="text-lg font-medium text-gray-900">${booking.nama_klien}</p><p class="text-gray-600">${booking.nomor_hp||''}</p></div><div class="text-right"><h4 class="text-sm font-semibold text-gray-500 uppercase mb-2">Jadwal Sesi:</h4><p class="text-lg font-medium text-gray-900">${tgl}</p><p class="text-gray-600">Jam: ${waktu}</p></div></div><table class="w-full text-left mb-8"><thead class="bg-gray-50"><tr><th class="p-4 font-semibold uppercase text-sm text-gray-600">Deskripsi</th><th class="p-4 font-semibold uppercase text-sm text-gray-600 text-right">Jumlah</th></tr></thead><tbody><tr class="border-b"><td class="p-4"><p class="font-medium text-gray-800">Paket ${booking.paket||''}</p><p class="text-sm text-gray-500">${booking.tempat||'Lokasi'}</p></td><td class="p-4 text-right text-gray-800">${formatCurrency(booking.total)}</td></tr></tbody></table><div class="flex justify-end"><div class="w-full max-w-xs space-y-2"><div class="flex justify-between text-gray-600"><span>Subtotal</span><span>${formatCurrency(booking.total)}</span></div><div class="flex justify-between text-gray-600"><span>DP Dibayar</span><span>- ${formatCurrency(booking.dp)}</span></div><div class="flex justify-between font-bold text-xl text-gray-900 border-t pt-2 mt-2"><span>Sisa Bayar</span><span>${formatCurrency(sisa)}</span></div></div></div><div class="text-center mt-8 no-print"><button onclick="printInvoice('${booking.nama_klien}')" class="bg-green-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-700 mr-2 shadow-sm"><i class="fas fa-print mr-2"></i>Cetak</button><button onclick="closeInvoice()" class="bg-gray-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-gray-600 shadow-sm">Tutup</button></div></div>`;
            document.querySelector('#invoice-modal .invoice-modal-content').innerHTML = content;
            document.getElementById('invoice-modal').classList.add('flex');
        }
        function printInvoice(name) { const title=document.title;document.title=`Invoice - ${name}`;window.print();setTimeout(()=>{document.title=title},500); }
        function closeInvoice() { document.getElementById('invoice-modal').classList.remove('flex'); }

        function openEditModal(booking) {
            document.getElementById('edit-id').value = booking.id;
            document.getElementById('edit-nama_klien').value = booking.nama_klien;
            document.getElementById('edit-tanggal').value = booking.tanggal;
            document.getElementById('edit-jam_mulai').value = booking.jam_mulai;
            document.getElementById('edit-jam_selesai').value = booking.jam_selesai;
            document.getElementById('edit-paket').value = booking.paket;
            document.getElementById('edit-nomor_hp').value = booking.nomor_hp;
            document.getElementById('edit-tempat').value = booking.tempat;
            document.getElementById('edit-dp').value = booking.dp;
            document.getElementById('edit-total').value = booking.total;
            document.getElementById('edit-booking-modal').classList.add('flex');
        }
        function closeEditModal() { document.getElementById('edit-booking-modal').classList.remove('flex'); }

        // --- Logic for Finance Pages ---
        function updateFinanceViews(month) {
            const filteredTransactions = month === 'semua' ? allTransactions : allTransactions.filter(t => t.tanggal.startsWith(month));
            const filteredBookings = month === 'semua' ? allBookings : allBookings.filter(b => b.tanggal.startsWith(month));

            const listEl = document.querySelector('#reports #transaction-list');
            listEl.innerHTML = '';
            if (filteredTransactions.length === 0) {
                listEl.innerHTML = '<p class="text-center text-gray-500 py-10">Tidak ada transaksi untuk periode ini.</p>';
            } else {
                filteredTransactions.forEach(t => {
                    const isPemasukan = t.tipe === 'pemasukan';
                    const item = document.createElement('div');
                    item.className = 'border-b last:border-b-0 py-4 flex justify-between items-center';
                    item.innerHTML = `<div class="flex items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center mr-4 ${isPemasukan ? 'bg-green-100' : 'bg-red-100'}">
                            <i class="fas ${isPemasukan ? 'fa-arrow-down' : 'fa-arrow-up'} ${isPemasukan ? 'text-green-600' : 'text-red-600'}"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">${t.deskripsi}</p>
                            <p class="text-sm text-gray-500">${new Date(t.tanggal).toLocaleDateString('id-ID', {day:'numeric',month:'long'})}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-lg ${isPemasukan ? 'text-green-600' : 'text-red-600'}">${isPemasukan ? '+' : '-'} ${formatCurrency(t.jumlah)}</p>
                        ${t.booking_id ? `<span class="text-xs text-indigo-500 font-semibold">AUTO</span>` : `<a href="actions.php?action=delete_transaction&id=${t.id}" onclick="return confirm('Yakin ingin menghapus transaksi ini?')" class="text-xs text-gray-400 hover:text-red-500">Hapus</a>`}
                    </div>`;
                    listEl.appendChild(item);
                });
            }
            
            const pemasukan = filteredTransactions.filter(t => t.tipe === 'pemasukan').reduce((sum, t) => sum + parseFloat(t.jumlah), 0);
            const pengeluaran = filteredTransactions.filter(t => t.tipe === 'pengeluaran').reduce((sum, t) => sum + parseFloat(t.jumlah), 0);
            const potensi = filteredBookings.reduce((sum, b) => sum + parseFloat(b.total), 0);
            const sisaTagihan = filteredBookings.filter(b => b.status === 'pending').reduce((sum, b) => sum + (parseFloat(b.total) - parseFloat(b.dp)), 0);
            const potensiLaba = potensi - pengeluaran;

            document.getElementById('total-pemasukan').textContent = formatCurrency(pemasukan);
            document.getElementById('total-pengeluaran').textContent = formatCurrency(pengeluaran);
            document.getElementById('laba-bersih').textContent = formatCurrency(pemasukan - pengeluaran);
            document.getElementById('potensi-pemasukan').textContent = formatCurrency(potensi);
            document.getElementById('potensi-laba-bersih').textContent = formatCurrency(potensiLaba);
            document.getElementById('sisa-tagihan').textContent = formatCurrency(sisaTagihan);
        }
        
        document.addEventListener('DOMContentLoaded', () => {
            const allDates = [...allTransactions.map(t => t.tanggal.substring(0, 7)), ...allBookings.map(b => b.tanggal.substring(0,7))];
            const uniqueMonths = [...new Set(allDates)];
            uniqueMonths.sort().reverse();
            
            const monthFilters = [document.getElementById('finance-month-filter'), document.getElementById('report-month-filter')];

            monthFilters.forEach(filter => {
                filter.innerHTML = '<option value="semua">Semua Bulan</option>';
                uniqueMonths.forEach(monthStr => {
                    const date = new Date(monthStr + '-02');
                    const monthName = date.toLocaleString('id-ID', { month: 'long', year: 'numeric' });
                    filter.innerHTML += `<option value="${monthStr}">${monthName}</option>`;
                });
                filter.addEventListener('change', (e) => {
                    monthFilters.forEach(f => f.value = e.target.value);
                    updateFinanceViews(e.target.value);
                });
            });
            
            updateFinanceViews('semua');

            // Mobile menu toggle
            const sidebar = document.getElementById('sidebar');
            const menuButton = document.getElementById('mobile-menu-button');
            menuButton.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
            });
        });

    </script>
</body>
</html>

