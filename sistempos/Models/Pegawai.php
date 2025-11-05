<?php
// models/Pegawai.php

class Pegawai {
    private $db;
    private $table = 'pegawai';
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    // Ambil semua pegawai
    public function getAll() {
        $this->db->query("
            SELECT 
                ID_pegawai,
                nama_pegawai,
                username,
                role,
                password
            FROM {$this->table}
            ORDER BY nama_pegawai ASC
        ");
        return $this->db->resultSet();
    }
    
    // Ambil pegawai berdasarkan ID
    public function getById($id) {
        $this->db->query("SELECT * FROM {$this->table} WHERE ID_pegawai = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    // Ambil pegawai berdasarkan role
    public function getByRole($role) {
        $this->db->query("
            SELECT * FROM {$this->table} 
            WHERE role = :role 
            ORDER BY nama_pegawai ASC
        ");
        $this->db->bind(':role', $role);
        return $this->db->resultSet();
    }
    
    // Tambah pegawai baru
    public function create($data) {
        $this->db->query("
            INSERT INTO {$this->table} 
            (nama_pegawai, username, password, role) 
            VALUES (:nama_pegawai, :username, :password, :role)
        ");
        
        $this->db->bind(':nama_pegawai', $data['nama_pegawai']);
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind(':role', $data['role']);
        
        return $this->db->execute();
    }
    
    // Update pegawai
    public function update($id, $data) {
        // Jika password diubah
        if (!empty($data['password'])) {
            $this->db->query("
                UPDATE {$this->table} 
                SET nama_pegawai = :nama_pegawai,
                    username = :username,
                    password = :password,
                    role = :role
                WHERE ID_pegawai = :id
            ");
            $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        } else {
            $this->db->query("
                UPDATE {$this->table} 
                SET nama_pegawai = :nama_pegawai,
                    username = :username,
                    role = :role
                WHERE ID_pegawai = :id
            ");
        }
        
        $this->db->bind(':nama_pegawai', $data['nama_pegawai']);
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':role', $data['role']);
        $this->db->bind(':id', $id);
        
        return $this->db->execute();
    }
    
    // Hapus pegawai
    public function delete($id) {
        $this->db->query("DELETE FROM {$this->table} WHERE ID_pegawai = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    // Cek username sudah ada
    public function usernameExists($username, $excludeId = null) {
        if ($excludeId) {
            $this->db->query("
                SELECT COUNT(*) as count 
                FROM {$this->table} 
                WHERE username = :username AND ID_pegawai != :id
            ");
            $this->db->bind(':id', $excludeId);
        } else {
            $this->db->query("
                SELECT COUNT(*) as count 
                FROM {$this->table} 
                WHERE username = :username
            ");
        }
        
        $this->db->bind(':username', $username);
        $result = $this->db->single();
        return $result['count'] > 0;
    }
    
    // Hitung total pegawai
    public function countAll() {
        $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        $result = $this->db->single();
        return $result['total'];
    }
}
?>
