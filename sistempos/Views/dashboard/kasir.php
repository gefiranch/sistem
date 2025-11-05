<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi: kalau belum login, balik ke login
if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Kalau role-nya bukan kasir, arahkan ke admin
if ($_SESSION['user']['role'] !== 'kasir') {
    header('Location: admin.php');
    exit;
}

// Ambil data menu dari database
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../Core/Database.php';
$db = new Database();

// Query untuk mengambil data menu
$db->query("
    SELECT 
        ID_menu,
        nama_menu,
        harga,
        kategori,
        status_menu
    FROM menu
    WHERE status_menu = 'tersedia'
    ORDER BY kategori, nama_menu
");
$menus = $db->resultSet();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Kasir - Sistem POS</title>
    <link rel="stylesheet" href="../../assets/css/kasir.css">
</head>
<body>
    <div class="container">
        <!-- Left Sidebar -->
        <div class="sidebar">
            <div class="sidebar-title">Sistem POS</div>
            
            <a href="#" class="nav-item active" data-category="Makanan">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                    </svg>
                </div>
                <span>Makanan</span>
                <span class="nav-arrow">→</span>
            </a>
            
            <a href="#" class="nav-item" data-category="Minuman">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24">
                        ircle cx="12" cy="8"8" r="4"></circle>
                        <path d="M 6 14 Q 8 14 8 16 L 8 20 Q 8 22 10 22 L 14 22 Q 16 22 16 20 L 16 16 Q 16 14 18 14"></path>
                        <line x1="9" y1="9" x2="15" y2="9"></line>
                    </svg>
                </div>
                <span>Minuman</span>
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
                <!-- Search Bar -->
                <div class="search-bar">
                    <div class="search-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <input type="text" id="searchInput" placeholder="Cari">
                </div>

                <!-- Menu Grid (akan diisi oleh JavaScript) -->
                <div class="menu-grid" id="menuGrid">
                    <?php if (empty($menus)): ?>
                        <div class="no-data">Belum ada menu tersedia</div>
                    <?php else: ?>
                        <?php foreach ($menus as $menu): ?>
                            <div class="menu-card" 
                                 data-id="<?= $menu['ID_menu'] ?>" 
                                 data-name="<?= htmlspecialchars($menu['nama_menu']) ?>" 
                                 data-price="<?= $menu['harga'] ?>" 
                                 data-category="<?= htmlspecialchars($menu['kategori']) ?>"
                                 style="display: none;">
                                <div class="menu-image">
                                    <div class="menu-placeholder">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                            ircle cx="8.8.5" cy="8.5" r="1.5"></circle>
                                            <path d="M21 15l-5-5L5 21"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="menu-info">
                                    <h3 class="menu-name"><?= htmlspecialchars($menu['nama_menu']) ?></h3>
                                    <p class="menu-price">Rp <?= number_format($menu['harga'], 0, ',', '.') ?></p>
                                </div>
                                <div class="menu-actions">
                                    <button class="btn-minus" onclick="decreaseQuantity(<?= $menu['ID_menu'] ?>)">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                        </svg>
                                    </button>
                                    <span class="quantity" id="qty-<?= $menu['ID_menu'] ?>">0</span>
                                    <button class="btn-plus" onclick="increaseQuantity(<?= $menu['ID_menu'] ?>)">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="12" y1="5" x2="12" y2="19"></line>
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <button class="pagination-btn" id="prevPage">←</button>
                    <span class="pagination-info" id="pageInfo">1 / 2</span>
                    <button class="pagination-btn active" id="nextPage">→</button>
                </div>
            </div>

            <!-- Right Sidebar - Order Details -->
            <div class="order-sidebar">
                <h2 class="order-title">Detail pesanan</h2>

                <div class="order-section">
                    <h3 class="section-title">
                        <svg class="section-icon" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                        </svg>
                        Makanan
                    </h3>
                    <div id="foodItems" class="order-items">
                        <div class="empty-state">Belum ada pesanan</div>
                    </div>
                </div>

                <div class="order-section">
                    <h3 class="section-title">
                        <svg class="section-icon" viewBox="0 0 24 24">
                            ircle cx="12" cy="8"8" r="4"></circle>
                            <path d="M 6 14 Q 8 14 8 16 L 8 20 Q 8 22 10 22 L 14 22 Q 16 22 16 20 L 16 16 Q 16 14 18 14"></path>
                            <line x1="9" y1="9" x2="15" y2="9"></line>
                        </svg>
                        Minuman
                    </h3>
                    <div id="drinkItems" class="order-items">
                        <div class="empty-state">Belum ada pesanan</div>
                    </div>
                </div>

                <div class="order-summary">
                    <h3 class="section-title">
                        <svg class="section-icon" viewBox="0 0 24 24">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        Sub-Total pesanan
                    </h3>
                    <div class="summary-row">
                        <span>Pesanan</span>
                        <span id="subtotal">Rp 0</span>
                    </div>
                    <div class="summary-row">
                        <span>Pajak 10%</span>
                        <span id="tax">Rp 0</span>
                    </div>
                </div>

                <div class="order-total">
                    <h3 class="section-title">
                        <svg class="section-icon" viewBox="0 0 24 24">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        Total pesanan
                    </h3>
                    <div class="total-row">
                        <span>Keseluruhan</span>
                        <span id="total">Rp 0</span>
                    </div>
                </div>

                <button class="btn-complete-order" id="completeOrder">
                    Selesaikan pesanan
                </button>
            </div>
        </div>
    </div>

    <script src="../../assets/js/kasir.js"></script>
</body>
</html>


