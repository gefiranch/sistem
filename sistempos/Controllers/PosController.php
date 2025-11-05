<?php
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Models/Transaksi.php';
require_once __DIR__ . '/../Models/DetailTransaksi.php';

class PosController extends Controller
{
    public function createTransaction()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is logged in
        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        // Get JSON data
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || empty($data['items'])) {
            echo json_encode(['success' => false, 'message' => 'No items in cart']);
            exit;
        }

        $db = new Database();
        
        try {
            // Start transaction
            $db->query("START TRANSACTION");
            $db->execute();

            // Insert into transaksi_penjualan
            $db->query("INSERT INTO transaksi_penjualan (ID_pegawai, total_harga) VALUES (:id_pegawai, :total_harga)");
            $db->bind(':id_pegawai', $_SESSION['user']['ID_pegawai']);
            $db->bind(':total_harga', $data['total']);
            $db->execute();

            // Get last insert ID
            $db->query("SELECT LAST_INSERT_ID() as id");
            $result = $db->single();
            $transaksiId = $result['id'];

            // Insert detail transaksi
            foreach ($data['items'] as $item) {
                $db->query("INSERT INTO detail_transaksi (ID_transaksi, ID_menu, jumlah_pesanan, subtotal) 
                           VALUES (:id_transaksi, :id_menu, :jumlah, :subtotal)");
                $db->bind(':id_transaksi', $transaksiId);
                $db->bind(':id_menu', $item['id']);
                $db->bind(':jumlah', $item['quantity']);
                $db->bind(':subtotal', $item['price'] * $item['quantity']);
                $db->execute();

                // Update stok bahan baku (optional - sesuaikan dengan kebutuhan)
                // Bisa ditambahkan logika pengurangan stok di sini
            }

            // Commit transaction
            $db->query("COMMIT");
            $db->execute();

            echo json_encode([
                'success' => true, 
                'message' => 'Transaction created successfully',
                'transaction_id' => $transaksiId
            ]);

        } catch (Exception $e) {
            // Rollback on error
            $db->query("ROLLBACK");
            $db->execute();
            
            echo json_encode([
                'success' => false, 
                'message' => 'Failed to create transaction: ' . $e->getMessage()
            ]);
        }
        exit;
    }
}
?>
