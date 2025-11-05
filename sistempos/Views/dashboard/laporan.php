<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// Ambil data dari database
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../Core/Database.php';
$db = new Database();

// Query untuk mengambil data transaksi
$db->query("
    SELECT 
        tp.ID_transaksi,
        m.nama_menu,
        dt.jumlah_pesanan,
        DATE_FORMAT(tp.tanggal_transaksi, '%m/%d/%Y') as tanggal,
        p.nama_pegawai
    FROM detail_transaksi dt
    JOIN transaksi_penjualan tp ON dt.ID_transaksi = tp.ID_transaksi
    JOIN menu m ON dt.ID_menu = m.ID_menu
    JOIN pegawai p ON tp.ID_pegawai = p.ID_pegawai
    ORDER BY tp.tanggal_transaksi DESC
");
$transaksi = $db->resultSet();

// Set header untuk download Excel
$filename = "Laporan_Transaksi_" . date('Y-m-d_His') . ".xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Output Excel
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th {
            background-color: #0066ff;
            color: white;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            border: 1px solid #000;
        }
        td {
            padding: 8px;
            border: 1px solid #000;
        }
        .header {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN TRANSAKSI PENJUALAN</h2>
        <p>Tanggal Export: <?= date('d/m/Y H:i:s') ?></p>
    </div>
    
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Nama Kasir</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transaksi)): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data transaksi</td>
                </tr>
            <?php else: ?>
                <?php foreach ($transaksi as $t): ?>
                    <tr>
                        <td>P<?= str_pad($t['ID_transaksi'], 2, '0', STR_PAD_LEFT) ?></td>
                        <td><?= htmlspecialchars($t['nama_menu']) ?></td>
                        <td style="text-align: center;"><?= $t['jumlah_pesanan'] ?></td>
                        <td style="text-align: center;"><?= $t['tanggal'] ?></td>
                        <td><?= htmlspecialchars($t['nama_pegawai']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
