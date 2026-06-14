<?php
// Menyertakan file database.php yang berisi koneksi basis data
require_once 'database.php';

// Menggunakan pewarisan (Inheritance): Kelas Dokter mewarisi Kelas Database
class Dokter extends Database {
    
    // Constructor kelas Dokter
    public function __construct() {
        // Memanggil constructor milik parent class (Database)
        // agar koneksi database ($this->conn) otomatis terinisialisasi
        parent::__construct();
    }

    // Metode untuk mengambil semua data dari tabel dokter
    public function tampilkanSemua() {
        $sql = "SELECT * FROM dokter";
        $result = $this->conn->query($sql);

        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
}

// Instansiasi objek dari kelas Dokter
$dokterObj = new Dokter();
$daftarDokter = $dokterObj->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Dokter Rumah Sakit</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f6f9;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #28a745; /* Menggunakan warna hijau untuk membedakan dengan pasien */
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .spesialisasi {
            font-style: italic;
            color: #555;
        }
    </style>
</head>
<body>

    <h2>Daftar Dokter Aktif</h2>

    <table>
        <thead>
            <tr>
                <th>ID Dokter</th>
                <th>Nama Dokter</th>
                <th>Spesialisasi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($daftarDoctor) || !empty($daftarDokter)): ?>
                <?php foreach ($daftarDokter as $d): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($d['id_dokter']); ?></strong></td>
                        <td><?= htmlspecialchars($d['nama']); ?></td>
                        <td class="spesialisasi"><?= htmlspecialchars($d['spesialisasi']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align: center;">Tidak ada data dokter ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>