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

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../Core/Database.php';
$db = new Database();

$db->query("SELECT ID_menu, nama_menu, kategori, status_menu, harga FROM menu ORDER BY kategori, nama_menu ASC");
$menu = $db->resultSet();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Admin Dashboard</title>
    <!-- Link ke CSS External -->
    <link rel="stylesheet" href="../../assets/css/menu.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="sidebar-title">Dashboard</div>
            <a href="admin.php" class="nav-item">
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
            <a href="menu.php" class="nav-item active">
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
        <div class="main-content">
            <div class="content-area">
                <div class="header-section">
                    <div class="search-bar">
                        <div class="search-icon">
                            <svg viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                        <input type="text" placeholder="Cari menu..." id="searchInput">
                    </div>
                    <button class="edit-btn" onclick="alert('Fitur edit akan segera tersedia!')">
                        <div class="edit-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M 3 17.25 V 21 H 6.75 L 17.81 9.94 L 14.06 6.19 L 3 17.25"></path>
                                <path d="M 20.71 7.04 C 21.1 6.65 21.1 6.02 20.71 5.63 L 18.37 3.29 C 17.98 2.9 17.35 2.9 16.96 3.29 L 15.12 5.13 L 18.87 8.88 L 20.71 7.04"></path>
                            </svg>
                        </div>
                        Edit Menu
                    </button>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Harga</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php if (empty($menu)): ?>
                                <tr>
                                    <td colspan="6" class="empty-state">Belum ada data menu</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($menu as $m): ?>
                                    <tr>
                                        <td>M<?php echo str_pad($m['ID_menu'], 2, '0', STR_PAD_LEFT); ?></td>
                                        <td><?php echo htmlspecialchars($m['nama_menu']); ?></td>
                                        <td><?php echo htmlspecialchars(ucfirst($m['kategori'])); ?></td>
                                        <td><?php echo htmlspecialchars(ucfirst($m['status_menu'])); ?></td>
                                        <td>Rp <?php echo number_format($m['harga'], 0, ',', '.'); ?></td>
                                        <td>Lorem Ipsum</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="footer-section">
                    <button class="add-btn" onclick="alert('Fitur tambah menu akan segera tersedia!')">
                        <div class="add-icon">
                            <svg viewBox="0 0 24 24">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                        </div>
                        Tambah menu
                    </button>
                    <div class="pagination">
                        <button class="pagination-btn" id="prevBtn">←</button>
                        <span class="pagination-info" id="pageInfo">1 / 2</span>
                        <button class="pagination-btn active" id="nextBtn">→</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Link ke JS External -->
    <script src="../../assets/js/menu.js"></script>
</body>
</html>
