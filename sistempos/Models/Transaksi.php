<?php

class Transaksi
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Get semua transaksi (untuk laporan admin)
    public function getAllTransaksi()
    {
        $this->db->query("
            SELECT 
                tp.ID_transaksi,
                tp.tanggal_transaksi,
                p.nama_pegawai,
                SUM(m.harga * dt.jumlah_pesanan) as total_harga
            FROM transaksi_penjualan tp
            JOIN detail_transaksi dt ON tp.ID_transaksi = dt.ID_transaksi
            JOIN menu m ON dt.ID_menu = m.ID_menu
            JOIN pegawai p ON tp.ID_pegawai = p.ID_pegawai
            GROUP BY tp.ID_transaksi
            ORDER BY tp.tanggal_transaksi DESC
        ");
        return $this->db->resultSet();
    }

    // Get detail transaksi untuk laporan (format tabel admin)
    public function getDetailTransaksiForReport()
    {
        $this->db->query("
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
        return $this->db->resultSet();
    }

    // Get transaksi by ID
    public function getTransaksiById($id)
    {
        $this->db->query("
            SELECT 
                tp.ID_transaksi,
                tp.tanggal_transaksi,
                tp.ID_pegawai,
                p.nama_pegawai
            FROM transaksi_penjualan tp
            JOIN pegawai p ON tp.ID_pegawai = p.ID_pegawai
            WHERE tp.ID_transaksi = :id
        ");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get detail item transaksi
    public function getDetailTransaksi($id_transaksi)
    {
        $this->db->query("
            SELECT 
                dt.ID_detail,
                dt.ID_menu,
                m.nama_menu,
                m.harga,
                dt.jumlah_pesanan,
                (m.harga * dt.jumlah_pesanan) as subtotal
            FROM detail_transaksi dt
            JOIN menu m ON dt.ID_menu = m.ID_menu
            WHERE dt.ID_transaksi = :id_transaksi
        ");
        $this->db->bind(':id_transaksi', $id_transaksi);
        return $this->db->resultSet();
    }

    // Simpan transaksi baru (dari kasir)
    public function simpanTransaksi($id_pegawai, $cart)
    {
        try {
            // Begin transaction
            $this->db->query("START TRANSACTION");
            $this->db->execute();
            
            // 1. Insert ke transaksi_penjualan
            $this->db->query("
                INSERT INTO transaksi_penjualan 
                (ID_pegawai, tanggal_transaksi) 
                VALUES 
                (:id_pegawai, NOW())
            ");
            $this->db->bind(':id_pegawai', $id_pegawai);
            $this->db->execute();
            
            // 2. Get last insert ID
            $this->db->query("SELECT LAST_INSERT_ID() as id");
            $result = $this->db->single();
            $id_transaksi = $result['id'];
            
            // 3. Insert detail untuk setiap item di cart
            foreach ($cart as $item) {
                $this->db->query("
                    INSERT INTO detail_transaksi 
                    (ID_transaksi, ID_menu, jumlah_pesanan) 
                    VALUES 
                    (:id_transaksi, :id_menu, :jumlah)
                ");
                $this->db->bind(':id_transaksi', $id_transaksi);
                $this->db->bind(':id_menu', $item['ID_menu']);
                $this->db->bind(':jumlah', $item['jumlah']);
                $this->db->execute();
                
                // 4. Kurangi stok bahan baku (opsional, sesuai komposisi menu)
                $this->kurangiStokBahan($item['ID_menu'], $item['jumlah']);
            }
            
            // Commit transaction
            $this->db->query("COMMIT");
            $this->db->execute();
            
            return $id_transaksi;
            
        } catch (Exception $e) {
            // Rollback jika error
            $this->db->query("ROLLBACK");
            $this->db->execute();
            return false;
        }
    }

    // Kurangi stok bahan baku berdasarkan komposisi menu
    private function kurangiStokBahan($id_menu, $jumlah_pesanan)
    {
        // Get komposisi bahan untuk menu ini
        $this->db->query("
            SELECT 
                ID_bahan,
                jumlah_bahan
            FROM komposisi_menu
            WHERE ID_menu = :id_menu
        ");
        $this->db->bind(':id_menu', $id_menu);
        $komposisi = $this->db->resultSet();
        
        // Kurangi stok untuk setiap bahan
        foreach ($komposisi as $bahan) {
            $jumlah_digunakan = $bahan['jumlah_bahan'] * $jumlah_pesanan;
            
            $this->db->query("
                UPDATE bahan_baku 
                SET jumlah_stok = jumlah_stok - :jumlah 
                WHERE ID_bahan = :id_bahan
            ");
            $this->db->bind(':jumlah', $jumlah_digunakan);
            $this->db->bind(':id_bahan', $bahan['ID_bahan']);
            $this->db->execute();
        }
    }

    // Get transaksi berdasarkan tanggal
    public function getTransaksiByDate($start_date, $end_date)
    {
        $this->db->query("
            SELECT 
                tp.ID_transaksi,
                tp.tanggal_transaksi,
                p.nama_pegawai,
                SUM(m.harga * dt.jumlah_pesanan) as total_harga
            FROM transaksi_penjualan tp
            JOIN detail_transaksi dt ON tp.ID_transaksi = dt.ID_transaksi
            JOIN menu m ON dt.ID_menu = m.ID_menu
            JOIN pegawai p ON tp.ID_pegawai = p.ID_pegawai
            WHERE DATE(tp.tanggal_transaksi) BETWEEN :start_date AND :end_date
            GROUP BY tp.ID_transaksi
            ORDER BY tp.tanggal_transaksi DESC
        ");
        $this->db->bind(':start_date', $start_date);
        $this->db->bind(':end_date', $end_date);
        return $this->db->resultSet();
    }

    // Get total pendapatan
    public function getTotalPendapatan($start_date = null, $end_date = null)
    {
        if ($start_date && $end_date) {
            $this->db->query("
                SELECT SUM(m.harga * dt.jumlah_pesanan) as total
                FROM detail_transaksi dt
                JOIN menu m ON dt.ID_menu = m.ID_menu
                JOIN transaksi_penjualan tp ON dt.ID_transaksi = tp.ID_transaksi
                WHERE DATE(tp.tanggal_transaksi) BETWEEN :start_date AND :end_date
            ");
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
        } else {
            $this->db->query("
                SELECT SUM(m.harga * dt.jumlah_pesanan) as total
                FROM detail_transaksi dt
                JOIN menu m ON dt.ID_menu = m.ID_menu
            ");
        }
        
        $result = $this->db->single();
        return $result['total'] ?? 0;
    }

    // Get menu terjual (untuk ringkasan admin)
    public function getMenuTerjual($limit = 4)
    {
        $this->db->query("
            SELECT 
                m.nama_menu,
                SUM(dt.jumlah_pesanan) as total
            FROM detail_transaksi dt
            JOIN menu m ON dt.ID_menu = m.ID_menu
            GROUP BY m.ID_menu
            ORDER BY total DESC
            LIMIT :limit
        ");
        $this->db->bind(':limit', $limit);
        return $this->db->resultSet();
    }

    // Get bahan baku terpakai (untuk ringkasan admin)
    public function getBahanTerpakai($limit = 4)
    {
        $this->db->query("
            SELECT 
                bb.nama_bahan,
                ROUND(SUM(km.jumlah_bahan * dt.jumlah_pesanan), 2) as total_jumlah,
                bb.satuan
            FROM komposisi_menu km
            JOIN bahan_baku bb ON km.ID_bahan = bb.ID_bahan
            JOIN detail_transaksi dt ON km.ID_menu = dt.ID_menu
            GROUP BY bb.ID_bahan
            ORDER BY total_jumlah DESC
            LIMIT :limit
        ");
        $this->db->bind(':limit', $limit);
        return $this->db->resultSet();
    }
}
