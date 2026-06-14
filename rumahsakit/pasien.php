<?php
// Menyertakan file database.php sebelumnya
require_once 'database.php';

// Menggunakan pewarisan (Inheritance): Kelas Pasien mewarisi Kelas Database
class Pasien extends Database {
    
    // Constructor kelas Pasien
    public function __construct() {
        // Memanggil constructor dari parent class (Database) 
        // agar koneksi database ($this->conn) otomatis terbentuk
        parent::__construct();
    }

    // Metode untuk mengambil semua data pasien
    public function tampilkanSemua() {
        $sql = "SELECT * FROM pasien";
        $result = $this->conn->query($sql);

        // Menampung data ke dalam array
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
}

// Instansiasi objek dari kelas Pasien
$pasienObj = new Pasien();
$daftarPasien = $pasienObj->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pasien Rumah Sakit</title>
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
            background-color: #007bff;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            color: white;
        }
        .bg-laki { background-color: #28a745; }
        .bg-perempuan { background-color: #e83e8c; }
    </style>
</head>
<body>

    <h2>Daftar Pasien Terdaftar</h2>

    <table>
        <thead>
            <tr>
                <th>No. RM</th>
                <th>Nama Pasien</th>
                <th>Jenis Kelamin</th>
                <th>No. HP</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Layanan</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($daftarPasien)): ?>
                <?php foreach ($daftarPasien as $p): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($p['no_rm']); ?></strong></td>
                        <td><?= htmlspecialchars($p['nama']); ?></td>
                        <td>
                            <?php if ($p['jeniskel'] == 'L'): ?>
                                <span class="badge bg-laki">Laki-laki</span>
                            <?php else: ?>
                                <span class="badge bg-perempuan">Perempuan</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['nohp']); ?></td>
                        <td><?= htmlspecialchars($p['tgl_lahir']); ?></td>
                        <td><?= htmlspecialchars($p['jenis_layanan']); ?></td>
                        <td><?= htmlspecialchars($p['alamat']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data pasien ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>