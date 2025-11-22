<?php
// LATIHAN07/input/input.php
require '../koneksi.php'; // <- naik satu level ke folder utama

// --- Bagian Penanganan POST Request (Saat Form Dikirim) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kecamatan = $_POST['kecamatan'] ?? '';
    $longitude = $_POST['longitude'] ?? '';
    $latitude = $_POST['latitude'] ?? '';
    $luas = $_POST['luas'] ?? '';
    $jumlah_penduduk = $_POST['jumlah_penduduk'] ?? '';

    // 1. Validasi Pengisian Form (Menampilkan pesan "Silakan isi form terlebih dahulu.")
    if ($kecamatan == "" || $longitude == "" || $latitude == "" || $luas == "" || $jumlah_penduduk == "") {
        // Arahkan kembali ke halaman input.php dengan parameter 'status=error_empty'
        // agar bagian 'else' di bawah menangkapnya dan menampilkan pesan error form.
        header("Location: input.php?status=error_empty"); 
        exit();
    }

    // 2. Proses Penyimpanan Data
    $stmt = $conn->prepare("
        INSERT INTO penduduk (kecamatan, longitude, latitude, luas, jumlah_penduduk)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sdddi", $kecamatan, $longitude, $latitude, $luas, $jumlah_penduduk);

    if ($stmt->execute()) {
        // Arahkan kembali ke halaman input.php dengan parameter 'status=success'
        // untuk menampilkan alert box "Data berhasil disimpan!"
        header("Location: input.php?status=success");
        exit();
    } else {
        // Jika ada error database
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

// --- Bagian Penanganan GET Request (Saat Halaman Dibuka atau Setelah Redirect) ---
} else {
    
    $status = $_GET['status'] ?? '';

    if ($status === 'success') {
        // 1. Menampilkan Alert "Data berhasil disimpan!" (Seperti pada gambar kedua)
        echo "
            <script>
                alert('Data berhasil disimpan!');
                // Setelah alert, arahkan ke halaman utama atau form input lagi
                window.location.href = 'index.html'; // Sesuaikan index.html jika nama filenya berbeda
            </script>
        ";
    } elseif ($status === 'error_empty') {
        // 2. Menampilkan pesan "Silakan isi form terlebih dahulu."
        echo "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <title>Error</title>
            </head>
            <body>
                <h1>Silakan isi form terlebih dahulu.</h1>
                <a href='index.html'>Kembali ke form</a>
            </body>
            </html>
        ";
    } else {
        // Jika diakses tanpa POST atau parameter status, arahkan ke form
        header("Location: index.html");
        exit();
    }
}
?>