<?php
//buat dan uji endpoint pertama
require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !=='GET') {
    kirimJson(405,false,'Method tidak diizinkan');
}

$stmt =$pdo->query('SELECT id, nama_kategori FROM categories ORDER BY id ASC');
$hasil = $stmt->fetchAll();

kirimJson(200,true,'Berhasil mengambil data',$hasil);