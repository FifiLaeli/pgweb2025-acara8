<?php
require 'koneksi.php'; // Perbaikan: Menggunakan koneksi terpusat
    // Pastikan parameter id dikirim lewat URL
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        die("Error: parameter ID tidak ditemukan di URL.");
    }

    // Ambil nilai id dari URL dan pastikan bentuknya angka
    $id = intval($_GET['id']);

    // Jalankan query hapus
    $sql = "DELETE FROM penduduk WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Data dengan ID $id berhasil dihapus.";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();

    // Setelah selesai, arahkan kembali ke index.php
    header("Location: index.php");
    exit();
?>