-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 21, 2026 at 04:20 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `desa_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `isi`, `gambar`, `tanggal_dibuat`) VALUES
(15, 'Mahasiswa KKN UAD Bangkitkan KWT Kebonjero untuk Dukung Gaya Hidup Sehat', 'Mahasiswa Kuliah Kerja Nyata (KKN) Universitas Ahmad Dahlan periode ke – 155 kembali mengaktifkan KWT (Kelompok Wisata Tani) di Padukuhan Kebonjero. Sebelumnya kegiatan KWT ini sudah ada namun tidak aktif karena kesibukan masing masing anggota. Program ini dilaksanakan sebagai bentuk pemberdayaan masyarakat sekaligus upaya meningkatkan kesadaran akan pentingnya pemanfaatan tanaman obat di lingkungan sekitar.\r\n	Program kerja ini telah terlaksana pada tanggal 17 Februari 2026. Kegiatan ini diawali dengan melakukan sosialiasi mengenai jenis jenis dan manfaat tanaman obat keluarga. Selanjutnya, dilakukan praktik langsung penanaman tanaman obat keluarga Bersama dengan para anggota KWT Dewi Sri. Tanaman obat yang ditanam diantaranya yaitu jahe emprit, jahe merah, kunyit, lengkuas dan kencur. \r\n	Titania Claudia Felicia, selaku salah satu anggota kelompok KKN mengatakan bahwa kegiatan sosialisasi dan penanaman ini bertujuan untuk meningkatkan pengetahuan masyarakat mengenai pemanfaatan TOGA. “Sudah banyak masyarakat yang mengetahui tentang jenis jenis tanaman obat keluarga, namun masih jarang yang mengetahui manfaat dari setiap tanaman obat kerluarga tersebut” ujarnya. \r\nKetua KWT Dewi Sri turut menyambut baik program tersebut. Ia mengungkapkan rasa senang atas pendampingan yang dilakukan mahasiswa KKN dalam menghidupkan kembali kegiatan kelompok. Menurutnya, program penanaman TOGA ini diharapkan dapat memberikan manfaat jangka panjang bagi masyarakat, khususnya dalam mendukung pola hidup sehat. \r\n	“Kami berharap dengan pengaktifan kembali kegiatan KWT ini dapat terus berlanjut dan tidak lagi berhenti di Tengah jalan seperti sebelumnya. Selain itu, dengan adanya tanaman obat keluarga dapat bermanfaat bagi Masyarakat sekitar dari segi Kesehatan” ujar Reynaldo. \r\n	Melalui program ini, mahasiswa KKN Universitas Ahmad Dahlan berharap KWT Dewi Sri dapat semakin aktif dan mandiri dalam mengembangkan potensi pertanian serta pemanfaatan tanaman obat keluarga di Padukuhan Kebonjero.', 'IMG_2157.jpg', '2026-02-17 08:54:13');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `nama_file`, `keterangan`, `tanggal_upload`) VALUES
(9, 'IMG_2157.jpg', NULL, '2026-02-17 16:53:02');

-- --------------------------------------------------------

--
-- Table structure for table `info_desa`
--

CREATE TABLE `info_desa` (
  `id` int(11) NOT NULL DEFAULT 1,
  `jumlah_penduduk` varchar(50) NOT NULL,
  `luas_wilayah` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info_desa`
--

INSERT INTO `info_desa` (`id`, `jumlah_penduduk`, `luas_wilayah`) VALUES
(1, 'Data Belum Diinput', '231');

-- --------------------------------------------------------

--
-- Table structure for table `info_rt`
--

CREATE TABLE `info_rt` (
  `id` int(11) NOT NULL,
  `nama_rt` varchar(50) NOT NULL,
  `jumlah_kk` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info_rt`
--

INSERT INTO `info_rt` (`id`, `nama_rt`, `jumlah_kk`) VALUES
(1, 'KK RT 09', '25 KK'),
(2, 'KK RT 10', '30 KK'),
(3, 'KK RT 11', '28 KK'),
(4, 'KK RT 12', '22 KK'),
(7, '80', '2311331');

-- --------------------------------------------------------

--
-- Table structure for table `mdi_data`
--

CREATE TABLE `mdi_data` (
  `id` int(11) NOT NULL,
  `id_wilayah` int(11) NOT NULL,
  `jumlah_rumah` int(11) DEFAULT 0,
  `jamaah_pria` int(11) DEFAULT 0,
  `jamaah_wanita` int(11) DEFAULT 0,
  `jamaah_lansia` int(11) DEFAULT 0,
  `jamaah_anak` int(11) DEFAULT 0,
  `jamaah_remaja` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mdi_wilayah`
--

CREATE TABLE `mdi_wilayah` (
  `id` int(11) NOT NULL,
  `nama_wilayah` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profil_desa`
--

CREATE TABLE `profil_desa` (
  `id` int(11) NOT NULL DEFAULT 1,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `telepon` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `sejarah` text DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil_desa`
--

INSERT INTO `profil_desa` (`id`, `deskripsi`, `foto`, `lokasi`, `telepon`, `email`, `sejarah`, `visi`, `misi`) VALUES
(1, 'Kebonjero adalah salah satu desa yang berada di kecamatan Nglipar. ', 'LOGO KEBONJERO FIX BGT.png', '4HGW+4R3, Kebonjero, Pengkol, Kec. Nglipar, Kabupaten Gunungkidul, Daerah Istimewa Yogyakarta 55852', '+62 878-9127-4584', 'kebonjerogaspol@gmail.com', 'Penduduknya mulai bekembang setiap tahunnya. Asal mula desa kebonjero menurut para kakek dan nenek, dahulunya Desa Kebonjero banyak yang memelihara kerbau (kebo)....Oleh karena itu, desa ini disebut dengan Kebonjero...Ingin tau lebih lanjut tentang daerah kami, Datang saja ke daerah ini untuk melihat lebih lanjut perkembangan selanjutnya. Pemandangan di daerah ini juga sangat menarik perhatian,banyak pepohonan yang berada di sekitar pegunungan. Apabila kita berada di atas bukit maka akan terlihat keindahan daerah yang berada di sekitarnya', 'Mewujudkan Pemerintah yang jujur, terbuka, dipercaya dan bertanggungjawab, serta memberdayakan semua potensi desa untuk meningkatkan kesejahteraan dan kemakmuran.', '1. Terselenggaranya Pemerintah Dusun Yang bersih dari korupsi, Kolusi dan Nepotisme\r\n2. Memberikan pelayanan terhadap masyarakat secara cepat, tepat, tanggap dan profesional\r\n3. Meningkatkan peran lembaga-lembaga Dusun agar efektif sesuai tugas pokok semestinya\r\n4. Meningkatkan peran wanita dalam pembangunan keagamaan, pendidikan, kesehatan dalam keluarga masyarakat\r\n5. Pemberdayaan ekonomi kreatif, usaha mikro dan industri rumah tangga\r\n6. Meningkatkan pembangunan pertanian, peternakan dan perkebunan dengan berbasis potensi masyarakat.\r\n7. Pembangunan insfrastruktur dengan peran aktis masyarakat yang semakin baik dan berkesinambungan.\r\n8. Meningkatkan peran generasi muda untuk berpartisipasi dalam pembangunan\r\n9. Mengembalikan Nilai-nilai tradisi sosial budaya yang positif dengan peran serta semua lapiran masyarakat untuk keistimewaan yogyakarta.\r\n10. Membuat badan usaha milik desa ( BUMDes ) berdasar potensi ekonomi yang ada di dalam masyarakat.\r\n11. Melestarikan lingkungan hidup dan tata ruang dengan baik.\r\n12. Meningkatkan jiwa gotong royong, kerukunan, kedamaian serta ketentraman di dalam masyarakat.\r\n13. Meningkatkan serta memelihara keamanan dan ketertiban masyarakat');

-- --------------------------------------------------------

--
-- Table structure for table `struktur_banksampah`
--

CREATE TABLE `struktur_banksampah` (
  `id` int(11) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `struktur_desa`
--

CREATE TABLE `struktur_desa` (
  `id` int(11) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `struktur_desa`
--

INSERT INTO `struktur_desa` (`id`, `jabatan`, `nama`, `foto`) VALUES
(16, 'Dukuh', 'Wasidi', 'dukuh-removebg-preview.png'),
(17, 'Ketua LPMP', 'Susamta', 'lpmp-removebg-preview.png'),
(18, 'Ketua RW 006', 'Sudarmanto', 'rw6-removebg-preview.png'),
(19, 'Tim Penggerak PKK', 'Mira Indrasanti', 'mira_indra_santi-ketua 1.png'),
(20, 'Ketua RT 001', 'Sukaryanta', 'rt1-removebg-preview.png'),
(21, 'Ketua RT 002', 'Bambang Riyadi', 'rt2-removebg-preview.png'),
(22, 'Ketua RT 003', 'Slamet Riyanta', 'rt3-removebg-preview.png'),
(23, 'Ketua RT 004', 'Angga Setyawan', 'rt4-removebg-preview.png'),
(24, 'Ketua RT 005', 'Edi Windarto', 'rt5-removebg-preview.png'),
(25, 'Ketua RT 006', 'Widodo', 'rt6-removebg-preview.png'),
(26, 'Ketua RT 007', 'Hartinignsih', 'rt7-removebg-preview.png');

-- --------------------------------------------------------

--
-- Table structure for table `struktur_pkk`
--

CREATE TABLE `struktur_pkk` (
  `id` int(11) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `struktur_pkk`
--

INSERT INTO `struktur_pkk` (`id`, `jabatan`, `nama`, `foto`) VALUES
(12, 'Ketua', 'Mira Indrasanti', 'mira_indra_santi-ketua 1.png'),
(13, 'Ketua', 'Juniati', 'juniati-ketua 2.png'),
(14, 'Ketua', 'Iswati', 'iswati-ketua 3.png'),
(15, 'Sekertaris', 'Warsini', 'warsini-sekre.png'),
(16, 'Sekertaris', 'Suharyanti', 'suharyanti-sekre2.png'),
(17, 'Bendahara', 'Setyowati', 'setyowati-bendahara 1.png'),
(18, 'Bendahara', 'Dewi Ernawati', 'dewi_erna_wati-bendahara 2.png'),
(19, 'Ketua PKK RT 1', 'Sudarmi', 'sudarmi-rt1.png'),
(20, 'Ketua PKK RT 2', 'Sumarsih', 'sumarsih-rt2.png'),
(21, 'Ketua PKK RT 3', 'Sunarti', 'sunarti-rt3.png'),
(22, 'Ketua PKK RT 4', 'Monni Krisdayanti', 'monni_krisdayanti-rt4.png'),
(23, 'Ketua PKK RT 5', 'Eni Susanti', 'eni_susanti-rt5.png'),
(24, 'Ketua PKK RT 6', 'Muryanti', 'muryanti-rt 6.png'),
(25, 'Ketua PKK RT 7', 'Hartiningsih', 'hartiningsih-rt 7.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', '$2y$10$z86kBpzz/CzeI4PbcuzZ1eAdP3F2JeksJAEW3YdWXHdfgUaI0WtRW', 'Admin Utama'),
(4, 'adminKKN', '$2y$10$L9tqJVoIoYF28dd0X6Ug9.T5ioD0IX6gSFXJYcMO62AAdR9T5.ucK', 'Admin KKN UAD'),
(5, 'keebonjero', '$2y$10$7NpMvtZhwNHi2TlTLxqtbug5zQKpmYRXIDXy55fZ1mWOYEn7mZ5wi', 'tes'),
(10, 'tes123', '$2y$10$7NpMvtZhwNHi2TlTLxqtbug5zQKpmYRXIDXy55fZ1mWOYEn7mZ5wi', 'tes123'),
(12, 'kebonjero', '$2y$10$bxuNX4JmzKFSEvoGLRJ3T.o.ZLnKcCbWMPBQRsJv3pnTTKXzPdpkO', 'kebonjero');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `info_desa`
--
ALTER TABLE `info_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `info_rt`
--
ALTER TABLE `info_rt`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mdi_data`
--
ALTER TABLE `mdi_data`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_wilayah` (`id_wilayah`);

--
-- Indexes for table `mdi_wilayah`
--
ALTER TABLE `mdi_wilayah`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profil_desa`
--
ALTER TABLE `profil_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `struktur_banksampah`
--
ALTER TABLE `struktur_banksampah`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `struktur_desa`
--
ALTER TABLE `struktur_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `struktur_pkk`
--
ALTER TABLE `struktur_pkk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `info_rt`
--
ALTER TABLE `info_rt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `mdi_data`
--
ALTER TABLE `mdi_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mdi_wilayah`
--
ALTER TABLE `mdi_wilayah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `struktur_banksampah`
--
ALTER TABLE `struktur_banksampah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `struktur_desa`
--
ALTER TABLE `struktur_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `struktur_pkk`
--
ALTER TABLE `struktur_pkk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mdi_data`
--
ALTER TABLE `mdi_data`
  ADD CONSTRAINT `mdi_data_ibfk_1` FOREIGN KEY (`id_wilayah`) REFERENCES `mdi_wilayah` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
