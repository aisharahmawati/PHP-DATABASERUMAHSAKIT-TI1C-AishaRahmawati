-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 08, 2026 at 08:02 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rumahsakit`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `spesialisasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama`, `spesialisasi`) VALUES
('DKT-001', 'dr. Hendra Wijaya, Sp.PD', 'Penyakit Dalam'),
('DKT-002', 'dr. Rina Lestari, Sp.A', 'Anak'),
('DKT-003', 'dr. Budi Setiawan, Sp.B', 'Bedah'),
('DKT-004', 'dr. Sinta Permata, Sp.OG', 'Kandungan & Kebidanan'),
('DKT-005', 'dr. Andi Nugroho, Sp.M', 'Mata'),
('DKT-006', 'dr. Citra Dewi, Sp.THT', 'THT'),
('DKT-007', 'dr. fajar Utama, Sp.KJ', 'Psikiatri / Jiwa'),
('DKT-008', 'dr. indah Rahmawati, Sp.KK', 'Kulit & Kelamin'),
('DKT-009', 'dr. gilang Perkasa, Sp.OT', 'Bedah Tulang (Ortopedi)'),
('DKT-010', 'dr. amalia Sari', 'Dokter Umum');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `no_rm` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text,
  `nohp` varchar(15) DEFAULT NULL,
  `jeniskel` enum('L','P') NOT NULL,
  `jenis_layanan` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`no_rm`, `nama`, `alamat`, `nohp`, `jeniskel`, `jenis_layanan`, `tgl_lahir`) VALUES
('RM-001', 'Ahmad Subarkah', 'Jl. Merdeka No. 12, Jakarta', '081234567890', 'L', 'BPJS', '1985-04-12'),
('RM-002', 'Siti Aminah', 'Jl. Mawar No. 5, Bandung', '081398765432', 'P', 'Umum', '1990-11-23'),
('RM-003', 'Budi Santoso', 'Jl. Melati No. 8, Surabaya', '085612345678', 'L', 'Asuransi Swasta', '1978-08-05'),
('RM-004', 'Dewi Lestari', 'Jl. Anggrek No. 15, Semarang', '081909876543', 'P', 'BPJS', '1995-01-30'),
('RM-005', 'Eko Prasetyo', 'Jl. Kenanga No. 3, Yogyakarta', '082134567891', 'L', 'Umum', '1988-06-17'),
('RM-006', 'Farida Utami', 'Jl. Cempaka No. 22, Medan', '087812345672', 'P', 'BPJS', '2000-05-14'),
('RM-007', 'Gilang Ramadhan', 'Jl. Flamboyan No. 9, Makassar', '081312345673', 'L', 'Umum', '1993-09-09'),
('RM-008', 'Heny Purwanti', 'Jl. Dahlia No. 11, Palembang', '085298765434', 'P', 'Asuransi Swasta', '1982-12-01'),
('RM-009', 'Irfan Hakim', 'Jl. Kamboja No. 4, Denpasar', '081298765435', 'L', 'BPJS', '1975-03-25'),
('RM-010', 'Joko Widodo', 'Jl. Solo No. 88, Surakarta', '081123456789', 'L', 'Umum', '1961-06-21'),
('RM-011', 'Kartika Sari', 'Jl. Pemuda No. 7, Malang', '081345678901', 'P', 'BPJS', '1997-07-19'),
('RM-012', 'Lukman Hakim', 'Jl. Gajah Mada No. 45, Pontianak', '085754321098', 'L', 'Umum', '1989-10-10'),
('RM-013', 'Megaawati Putri', 'Jl. Teuku Umar No. 10, Jakarta', '081288889999', 'P', 'Asuransi Swasta', '1973-01-23'),
('RM-014', 'Naufal Rizqi', 'Jl. Diponegoro No. 14, Samarinda', '081977776666', 'L', 'BPJS', '2005-02-28'),
('RM-015', 'Oki Setiana', 'Jl. Jenderal Sudirman No. 3, Batam', '082233445566', 'P', 'Umum', '1991-08-15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`no_rm`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
