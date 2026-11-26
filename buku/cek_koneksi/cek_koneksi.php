<?php
$host = "127.0.0.1";
$port = "3307";
$db = "db_perpustakaan";
$user = "perpus_app";
$pass = "PerpusLokal123!";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

    echo "KONEKSI DATABASE BERHASIL!";
} catch (PDOException $e) {
    echo "KONEKSI GAGAL: " . $e->getMessage();
}