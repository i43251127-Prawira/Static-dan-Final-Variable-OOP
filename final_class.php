<?php
final class Database {
    public function koneksi() {
        echo "Koneksi database berhasil";
    }
}

// Tidak bisa diwariskan
$db = new Database();
$db->koneksi();
?>