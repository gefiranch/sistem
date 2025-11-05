<?php

class Menu
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Get semua menu
    public function getAllMenu()
    {
        $this->db->query("
            SELECT 
                ID_menu,
                nama_menu,
                harga,
                kategori,
                status_menu,
                gambar
            FROM menu
            ORDER BY kategori, nama_menu ASC
        ");
        return $this->db->resultSet();
    }

    // Get menu yang tersedia (untuk kasir)
    public function getMenuTersedia()
    {
        $this->db->query("
            SELECT 
                ID_menu,
                nama_menu,
                harga,
                kategori,
                status_menu,
                gambar
            FROM menu
            WHERE status_menu = 'tersedia'
            ORDER BY kategori, nama_menu ASC
        ");
        return $this->db->resultSet();
    }

    // Get menu by kategori
    public function getMenuByKategori($kategori)
    {
        $this->db->query("
            SELECT 
                ID_menu,
                nama_menu,
                harga,
                kategori,
                status_menu,
                gambar
            FROM menu
            WHERE kategori = :kategori AND status_menu = 'tersedia'
            ORDER BY nama_menu ASC
        ");
        $this->db->bind(':kategori', $kategori);
        return $this->db->resultSet();
    }

    // Get menu by ID
    public function getMenuById($id)
    {
        $this->db->query("
            SELECT 
                ID_menu,
                nama_menu,
                harga,
                kategori,
                status_menu,
                gambar
            FROM menu
            WHERE ID_menu = :id
        ");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Tambah menu
    public function addMenu($data)
    {
        $this->db->query("
            INSERT INTO menu 
            (nama_menu, harga, kategori, status_menu, gambar) 
            VALUES 
            (:nama_menu, :harga, :kategori, :status_menu, :gambar)
        ");
        
        $this->db->bind(':nama_menu', $data['nama_menu']);
        $this->db->bind(':harga', $data['harga']);
        $this->db->bind(':kategori', $data['kategori']);
        $this->db->bind(':status_menu', $data['status_menu']);
        $this->db->bind(':gambar', $data['gambar'] ?? null);
        
        return $this->db->execute();
    }

    // Update menu
    public function updateMenu($data)
    {
        $this->db->query("
            UPDATE menu 
            SET 
                nama_menu = :nama_menu,
                harga = :harga,
                kategori = :kategori,
                status_menu = :status_menu,
                gambar = :gambar
            WHERE ID_menu = :id
        ");
        
        $this->db->bind(':id', $data['ID_menu']);
        $this->db->bind(':nama_menu', $data['nama_menu']);
        $this->db->bind(':harga', $data['harga']);
        $this->db->bind(':kategori', $data['kategori']);
        $this->db->bind(':status_menu', $data['status_menu']);
        $this->db->bind(':gambar', $data['gambar'] ?? null);
        
        return $this->db->execute();
    }

    // Hapus menu
    public function deleteMenu($id)
    {
        $this->db->query("DELETE FROM menu WHERE ID_menu = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Update status menu (tersedia/habis)
    public function updateStatusMenu($id, $status)
    {
        $this->db->query("
            UPDATE menu 
            SET status_menu = :status 
            WHERE ID_menu = :id
        ");
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }
}
