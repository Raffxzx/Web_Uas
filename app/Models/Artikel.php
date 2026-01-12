<?php
require_once 'Database.php';

class Artikel extends Database {
    
    public function getAll($keyword = null) {
        if ($keyword) {
            $stmt = $this->db->prepare("SELECT * FROM artikel WHERE judul LIKE ? ORDER BY id DESC");
            $stmt->execute(["%$keyword%"]);
        } else {
            $stmt = $this->db->query("SELECT * FROM artikel ORDER BY id DESC");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM artikel WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah($data, $file) {
        $namaFile = time() . '_' . $file['name'];
        move_uploaded_file($file['tmp_name'], 'uploads/' . $namaFile);
        
        $stmt = $this->db->prepare("INSERT INTO artikel (judul, isi, gambar) VALUES (?, ?, ?)");
        return $stmt->execute([$data['judul'], $data['isi'], $namaFile]);
    }

    public function hapus($id) {
        $stmt = $this->db->prepare("DELETE FROM artikel WHERE id = ?");
        return $stmt->execute([$id]);
    }
} // Tutup class harus di paling bawah