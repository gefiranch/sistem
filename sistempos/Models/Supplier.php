<?php

class Supplier
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAllSupplier()
    {
        $this->db->query("SELECT ID_supplier, nama_supplier, kontak_supplier, alamat_supplier FROM supplier ORDER BY nama_supplier ASC");
        return $this->db->resultSet();
    }

    public function getSupplierById($id)
    {
        $this->db->query("SELECT ID_supplier, nama_supplier, kontak_supplier, alamat_supplier FROM supplier WHERE ID_supplier = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addSupplier($data)
    {
        $this->db->query("INSERT INTO supplier (nama_supplier, kontak_supplier, alamat_supplier) VALUES (:nama_supplier, :kontak_supplier, :alamat_supplier)");
        $this->db->bind(':nama_supplier', $data['nama_supplier']);
        $this->db->bind(':kontak_supplier', $data['kontak_supplier']);
        $this->db->bind(':alamat_supplier', $data['alamat_supplier']);
        return $this->db->execute();
    }

    public function updateSupplier($data)
    {
        $this->db->query("UPDATE supplier SET nama_supplier = :nama_supplier, kontak_supplier = :kontak_supplier, alamat_supplier = :alamat_supplier WHERE ID_supplier = :id");
        $this->db->bind(':id', $data['ID_supplier']);
        $this->db->bind(':nama_supplier', $data['nama_supplier']);
        $this->db->bind(':kontak_supplier', $data['kontak_supplier']);
        $this->db->bind(':alamat_supplier', $data['alamat_supplier']);
        return $this->db->execute();
    }

    public function deleteSupplier($id)
    {
        $this->db->query("DELETE FROM supplier WHERE ID_supplier = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function getBahanBySupplier($id_supplier)
    {
        $this->db->query("SELECT ID_bahan, nama_bahan, jumlah_stok, satuan FROM bahan_baku WHERE ID_supplier = :id_supplier ORDER BY nama_bahan ASC");
        $this->db->bind(':id_supplier', $id_supplier);
        return $this->db->resultSet();
    }
}
