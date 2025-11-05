<?php

class BahanBaku
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Get semua bahan baku
    public function getAllBahan()
    {
        $this->db->query("
            SELECT 
                bb.ID_bahan,
                bb.nama_bahan,
                bb.jumlah_stok,
                bb.satuan,
                bb.batas_minimal,
                bb.ID_supplier,
                s.nama_supplier
            FROM bahan_baku bb
            LEFT JOIN supplier s ON bb.ID_supplier = s.ID_supplier
            ORDER BY bb.nama_bahan ASC
        ");
        return $this->db->resultSet();
    }

    // Get bahan baku by ID
    public function getBahanById($id)
    {
        $this->db->query("
            SELECT 
                bb.ID_bahan,
                bb.nama_bahan,
                bb.jumlah_stok,
                bb.satuan,
                bb.batas_minimal,
                bb.ID_supplier,
                s.nama_supplier
            FROM bahan_baku bb
            LEFT JOIN supplier s ON bb.ID_supplier = s.ID_supplier
            WHERE bb.ID_bahan = :id
        ");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Tambah bahan baku
    public function addBahan($data)
    {
        $this->db->query("
            INSERT INTO bahan_baku 
            (nama_bahan, jumlah_stok, satuan, batas_minimal, ID_supplier) 
            VALUES 
            (:nama_bahan, :jumlah_stok, :satuan, :batas_minimal, :id_supplier)
        ");
        
        $this->db->bind(':nama_bahan', $data['nama_bahan']);
        $this->db->bind(':jumlah_stok', $data['jumlah_stok']);
        $this->db->bind(':satuan', $data['satuan']);
        $this->db->bind(':batas_minimal', $data['batas_minimal']);
        $this->db->bind(':id_supplier', $data['ID_supplier']);
        
        return $this->db->execute();
    }

    // Update bahan baku
    public function updateBahan($data)
    {
        $this->db->query("
            UPDATE bahan_baku 
            SET 
                nama_bahan = :nama_bahan,
                jumlah_stok = :jumlah_stok,
                satuan = :satuan,
                batas_minimal = :batas_minimal,
                ID_supplier = :id_supplier
            WHERE ID_bahan = :id
        ");
        
        $this->db->bind(':id', $data['ID_bahan']);
        $this->db->bind(':nama_bahan', $data['nama_bahan']);
        $this->db->bind(':jumlah_stok', $data['jumlah_stok']);
        $this->db->bind(':satuan', $data['satuan']);
        $this->db->bind(':batas_minimal', $data['batas_minimal']);
        $this->db->bind(':id_supplier', $data['ID_supplier']);
        
        return $this->db->execute();
    }

    // Hapus bahan baku
    public function deleteBahan($id)
    {
        $this->db->query("DELETE FROM bahan_baku WHERE ID_bahan = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Get semua supplier (untuk dropdown)
    public function getAllSupplier()
    {
        $this->db->query("SELECT ID_supplier, nama_supplier FROM supplier ORDER BY nama_supplier ASC");
        return $this->db->resultSet();
    }
}
