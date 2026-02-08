CREATE DATABASE catering_csp;

USE catering_csp;

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `peran` enum('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `berat_badan` decimal(5,2) DEFAULT NULL, -- kg
  `tinggi_badan` decimal(5,2) DEFAULT NULL, -- cm
  `tingkat_aktivitas` enum('sedentary','ringan','sedang','berat','atlet') DEFAULT 'ringan',
  `kondisi_medis` enum('tidak_ada','diabetes','hipertensi','diet_ketat') DEFAULT 'tidak_ada',
  `alergi` varchar(255) DEFAULT NULL, -- Comma separated values
  `tanggal_daftar` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`nama_lengkap`, `email`, `kata_sandi`, `peran`, `kondisi_medis`) VALUES
('Admin Catering', 'admin@catering.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'tidak_ada'), -- password: password
('Budi Santoso', 'budi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pelanggan', 'diabetes'); -- password: password

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int(11) NOT NULL AUTO_INCREMENT,
  `nama_menu` varchar(100) NOT NULL,
  `kategori_menu` enum('sarapan','makan_siang','makan_malam') NOT NULL,
  `kalori` decimal(6,2) NOT NULL, -- kcal
  `protein` decimal(5,2) NOT NULL, -- gram
  `lemak` decimal(5,2) NOT NULL, -- gram
  `karbohidrat` decimal(5,2) NOT NULL, -- gram
  `gula` decimal(5,2) NOT NULL DEFAULT 0.00, -- gram
  `garam` decimal(5,2) NOT NULL DEFAULT 0.00, -- mg (converted to gram logic might need adjustment, keeping standard mg usually but user asked for gram in usage implied, stick to generic unit decimal)
  `alergen` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT 'default_food.jpg',
  PRIMARY KEY (`id_menu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `menu` (Seed Data suitable for conditions)
--

INSERT INTO `menu` (`nama_menu`, `kategori_menu`, `kalori`, `protein`, `lemak`, `karbohidrat`, `gula`, `garam`, `alergen`) VALUES
-- Sarapan
('Bubur Ayam Polos', 'sarapan', 250, 10, 5, 40, 1, 0.5, 'telur'),
('Oatmeal Buah', 'sarapan', 300, 8, 4, 50, 5, 0.1, NULL),
('Roti Gandum Telur', 'sarapan', 350, 15, 10, 30, 2, 0.8, 'telur,gluten'),
('Nasi Uduk Komplit', 'sarapan', 550, 12, 20, 60, 3, 1.5, 'kacang'),

-- Makan Siang
('Gado-gado', 'makan_siang', 400, 15, 12, 50, 10, 1.0, 'kacang'),
('Ayam Bakar Dada', 'makan_siang', 500, 40, 10, 10, 2, 1.2, NULL),
('Ikan Pesmol', 'makan_siang', 450, 30, 15, 10, 1, 1.5, 'seafood'),
('Sop Daging Sapi', 'makan_siang', 600, 35, 25, 15, 2, 2.0, NULL),
('Tumis Tahu Tauge', 'makan_siang', 200, 10, 8, 15, 1, 0.8, 'kedelai'),

-- Makan Malam
('Pepes Ikan', 'makan_malam', 300, 25, 5, 5, 0, 0.8, 'seafood'),
('Salad Sayur', 'makan_malam', 150, 5, 0, 10, 2, 0.2, NULL),
('Capcay Kuah', 'makan_malam', 250, 8, 5, 20, 2, 1.0, 'seafood,telur'),
('Sate Ayam (Tanpa Lemak)', 'makan_malam', 400, 30, 15, 10, 5, 1.2, 'kacang');

-- --------------------------------------------------------

--
-- Table structure for table `aturan_gizi`
--

CREATE TABLE `aturan_gizi` (
  `id_aturan` int(11) NOT NULL AUTO_INCREMENT,
  `kondisi_medis` varchar(50) NOT NULL,
  `batas_kalori_harian_max` int(11) DEFAULT NULL, -- Jika ada hard limit
  `batas_gula_per_menu` decimal(5,2) DEFAULT NULL, -- gram
  `batas_garam_per_menu` decimal(5,2) DEFAULT NULL, -- gram
  PRIMARY KEY (`id_aturan`),
  UNIQUE KEY `kondisi_medis` (`kondisi_medis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `aturan_gizi`
--

INSERT INTO `aturan_gizi` (`kondisi_medis`, `batas_gula_per_menu`, `batas_garam_per_menu`) VALUES
('diabetes', 3.00, 10.00), -- Gula sangat rendah
('hipertensi', 50.00, 1.00), -- Garam rendah (misal 1g)
('diet_ketat', 10.00, 5.00),
('tidak_ada', 100.00, 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` int(11) NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(11) NOT NULL,
  `tanggal_pesan` date NOT NULL,
  `jenis_layanan` enum('harian','mingguan','bulanan') NOT NULL,
  `total_kalori` decimal(8,2) NOT NULL,
  `status_pemesanan` enum('menunggu','diproses','selesai','dibatalkan') DEFAULT 'menunggu',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pemesanan`),
  KEY `id_pengguna` (`id_pengguna`),
  CONSTRAINT `fk_pemesanan_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `detail_pemesanan`
--

CREATE TABLE `detail_pemesanan` (
  `id_detail` int(11) NOT NULL AUTO_INCREMENT,
  `id_pemesanan` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL,
  `waktu_makan` enum('sarapan','makan_siang','makan_malam') NOT NULL,
  `tanggal_sajian` date NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `id_pemesanan` (`id_pemesanan`),
  KEY `id_menu` (`id_menu`),
  CONSTRAINT `fk_detail_pemesanan` FOREIGN KEY (`id_pemesanan`) REFERENCES `pemesanan` (`id_pemesanan`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_menu` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;

