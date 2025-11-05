<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php');
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {
    header('Location: kasir.php');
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

// Query untuk menu terjual (top 4)
$db->query("
    SELECT 
        m.nama_menu,
        SUM(dt.jumlah_pesanan) as total
    FROM detail_transaksi dt
    JOIN menu m ON dt.ID_menu = m.ID_menu
    GROUP BY m.ID_menu
    ORDER BY total DESC
    LIMIT 4
");
$menuTerjual = $db->resultSet();

// Query untuk bahan baku terpakai (top 4)
$db->query("
    SELECT 
        bb.nama_bahan,
        ROUND(SUM(km.jumlah_bahan * dt.jumlah_pesanan), 2) as total_jumlah,
        bb.satuan
    FROM komposisi_menu km
    JOIN bahan_baku bb ON km.ID_bahan = bb.ID_bahan
    JOIN detail_transaksi dt ON km.ID_menu = dt.ID_menu
    GROUP BY bb.ID_bahan
    ORDER BY total_jumlah DESC
    LIMIT 4
");
$bahanTerpakai = $db->resultSet();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <div class="container">
        <!-- Left Sidebar -->
        <div class="sidebar">
            <div class="sidebar-title">Dashboard</div>
            
            <a href="admin.php" class="nav-item active">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                    </svg>
                </div>
                <span>Laporan</span>
                <span class="nav-arrow">→</span>
            </a>
            
            <a href="pegawai.php" class="nav-item">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M 6 20 Q 6 14 12 14 Q 18 14 18 20"></path>
                    </svg>
                </div>
                <span>Pegawai</span>
                <span class="nav-arrow">→</span>
            </a>
            
            <a href="menu.php" class="nav-item">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M 3 9 L 12 3 L 21 9 L 21 21 Q 21 21 3 21 Q 3 21 3 9"></path>
                        <line x1="9" y1="12" x2="9" y2="21"></line>
                        <line x1="15" y1="12" x2="15" y2="21"></line>
                    </svg>
                </div>
                <span>Menu</span>
                <span class="nav-arrow">→</span>
            </a>
            
            <a href="bahan_baku.php" class="nav-item">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                </div>
                <span>Bahan baku</span>
                <span class="nav-arrow">→</span>
            </a>
            
            <a href="supplier.php" class="nav-item">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M 3 6 L 3 18 Q 3 20 5 20 L 19 20 Q 21 20 21 18 L 21 6"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="6" x2="8" y2="3"></line>
                        <line x1="16" y1="6" x2="16" y2="3"></line>
                    </svg>
                </div>
                <span>Supplier</span>
                <span class="nav-arrow">→</span>
            </a>
            
            <div class="sidebar-spacer"></div>
            
            <a href="../../index.php?url=auth/logout" class="logout-btn" onclick="return confirm('Yakin ingin logout?')">
    <svg class="logout-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M 17 7 L 21 11 L 17 15"></path>
        <path d="M 21 11 L 9 11"></path>
        <path d="M 9 5 L 5 5 Q 3 5 3 7 L 3 15 Q 3 17 5 17 L 9 17"></path>
    </svg>
    Logout
</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="content-area">
                <div class="search-bar">
                    <div class="search-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <input type="text" placeholder="Search" id="searchInput">
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Menu</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Nama Kasir</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php if (empty($transaksi)): ?>
                                <tr>
                                    <td colspan="5" class="no-data">Belum ada data transaksi</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($transaksi as $t): ?>
                                    <tr>
                                        <td>P<?= str_pad($t['ID_transaksi'], 2, '0', STR_PAD_LEFT) ?></td>
                                        <td><?= htmlspecialchars($t['nama_menu']) ?></td>
                                        <td><?= $t['jumlah_pesanan'] ?></td>
                                        <td><?= $t['tanggal'] ?></td>
                                        <td><?= htmlspecialchars($t['nama_pegawai']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div style="display: flex; justify-content: flex-end; margin-bottom: 0px;">
                    <div class="pagination">
                        <button class="pagination-btn">←</button>
                        <span class="pagination-info">1 / 2</span>
                        <button class="pagination-btn active">→</button>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <a href="laporan.php" class="export-btn" target="_blank">
                        <svg class="export-icon" viewBox="0 0 32 32" style="width: 20px; height: 20px;">
                            <rect x="2" y="2" width="28" height="28" rx="3" fill="#217346"/>
                            <text x="16" y="23" font-family="Arial, sans-serif" font-size="18" font-weight="bold" text-anchor="middle" fill="white">X</text>
                        </svg>
                        Export Excel
                    </a>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="right-sidebar">
                <div class="right-sidebar-title">
                    <div class="bell-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M 18 8 Q 18 5 15 5 L 9 5 Q 6 5 6 8 L 6 13 Q 6 15 4 17 L 20 17 Q 18 15 18 13 Z"></path>
                            <line x1="9" y1="20" x2="15" y2="20"></line>
                            <line x1="10" y1="23" x2="14" y2="23"></line>
                        </svg>
                    </div>
                    Ringkasan
                </div>

                <div class="summary-section">
                    <div class="summary-section-title">
                        <div class="section-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                            </svg>
                        </div>
                        Menu Terjual
                    </div>
                    <?php if (empty($menuTerjual)): ?>
                        <div class="summary-item">
                            <span style="color: #999;">Belum ada data</span>
                        </div>
                    <?php else: ?>
                        <?php foreach ($menuTerjual as $menu): ?>
                            <div class="summary-item">
                                <span><?= htmlspecialchars($menu['nama_menu']) ?></span>
                                <span class="summary-value"><?= $menu['total'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="summary-section">
                    <div class="summary-section-title">
                        <div class="section-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        </div>
                        Bahan baku terpakai
                    </div>
                    <?php if (empty($bahanTerpakai)): ?>
                        <div class="summary-item">
                            <span style="color: #999;">Belum ada data</span>
                        </div>
                    <?php else: ?>
                        <?php foreach ($bahanTerpakai as $bahan): ?>
                            <div class="summary-item">
                                <span><?= htmlspecialchars($bahan['nama_bahan']) ?></span>
                                <span class="summary-value"><?= $bahan['total_jumlah'] ?> <?= $bahan['satuan'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/admin.js"></script>
</body>
</html>
