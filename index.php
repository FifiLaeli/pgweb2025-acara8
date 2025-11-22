<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penduduk</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            display: flex;
            height: 100vh;
        }
        .left {
            width: 55%;
            padding: 20px;
            overflow-y: auto;
        }
        .right {
            width: 45%;
            position: relative;
        }
        #map {
            width: 100%;
            height: 100%;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
            text-align: center;
        }
        th {
            background: #f2f2f2;
        }
        a.btn {
            display: inline-block;
            background-color: #242b32ff;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            margin-bottom: 10px;
        }
        a.btn:hover {
            background-color: #3b4754ff;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="left">
        <?php
            // LATIHAN07/index.php
            require 'koneksi.php'; // Perbaikan: Menggunakan koneksi terpusat
            
            // $conn sudah tersedia

            $sql = "SELECT * FROM penduduk";
            $result = $conn->query($sql);

            echo "<div style='display:flex; justify-content:space-between; align-items:center;'>
                    <h2>Data Penduduk</h2>
                    <div>
                        <a href='input/index.html' class='btn'>+ Input Data</a>
                        <a href='map.php' class='btn'>Peta</a>
                    </div>
                  </div>";

            if ($result->num_rows > 0) {
                echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Kecamatan</th>
                    <th>Longitude</th>
                    <th>Latitude</th>
                    <th>Luas</th>
                    <th>Jumlah Penduduk</th>
                    <th colspan='2'>Aksi</th>
                </tr>";

                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>".$row["id"]."</td>
                        <td>".$row["kecamatan"]."</td>
                        <td>".$row["longitude"]."</td>
                        <td>".$row["latitude"]."</td>
                        <td>".$row["luas"]."</td>
                        <td>".$row["jumlah_penduduk"]."</td>
                        <td><a href='delete.php?id=".$row["id"]."' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">hapus</a></td>
                        <td><a href='edit/index.php?id=".$row["id"]."'>edit</a></td>
                    </tr>";
                }

                echo "</table>";
            } else {
                echo "Tidak ada data.";
            }

            $data = [];
            $query = $conn->query("SELECT * FROM penduduk");
            while ($row = $query->fetch_assoc()) {
                $data[] = $row;
            }
            echo "<script>let dataKecamatan = " . json_encode($data) . ";</script>";
            $conn->close();
        ?>
    </div>

    <div class="right">
        <div id="map"></div>
    </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
// Inisialisasi peta kecil di kanan
let map = L.map('map').setView([-7.75, 110.37], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Tambahkan titik lokasi dari database
dataKecamatan.forEach(item => {
    let lat = parseFloat(item.latitude);
    let lon = parseFloat(item.longitude);
    if (!isNaN(lat) && !isNaN(lon)) {
        let marker = L.marker([lat, lon]).addTo(map);
        marker.bindPopup(
            `<b>${item.kecamatan}</b><br>
             Luas: ${item.luas} km²<br>
             Penduduk: ${item.jumlah_penduduk}`
        );
    }
});
</script>
</body>
</html>