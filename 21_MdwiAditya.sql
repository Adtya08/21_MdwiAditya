-- Database: 21_MdwiAditya
-- Junior Web Programmer - SMKN 1 Dlanggu

CREATE DATABASE IF NOT EXISTS `21_MdwiAditya` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `21_MdwiAditya`;

-- Table: admin
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO `admin` (`username`, `password`) VALUES ('admin', 'Dlanggu');

-- Table: kegiatan
CREATE TABLE IF NOT EXISTS `kegiatan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `tanggal` DATE NOT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `kegiatan` (`judul`, `deskripsi`, `tanggal`) VALUES
('Pelaksanaan Ujian Akhir Semester Genap', 'SMKN 1 Dlanggu melaksanakan Ujian Akhir Semester (UAS) Genap Tahun Pelajaran 2024/2025. Seluruh siswa dari kelas X, XI, dan XII mengikuti ujian secara tertib dan lancar sesuai jadwal yang telah ditentukan oleh pihak sekolah.', '2025-06-10'),
('Peringatan Hari Pendidikan Nasional', 'SMKN 1 Dlanggu memperingati Hari Pendidikan Nasional (Hardiknas) dengan menggelar upacara bendera yang khidmat. Kepala sekolah menyampaikan amanat tentang pentingnya pendidikan karakter bagi generasi penerus bangsa.', '2025-05-02'),
('Kegiatan Praktik Kerja Lapangan (PKL) Siswa', 'Sebanyak 120 siswa kelas XI SMKN 1 Dlanggu mulai melaksanakan Praktik Kerja Lapangan (PKL) di berbagai perusahaan dan instansi mitra di wilayah Mojokerto dan sekitarnya selama 3 bulan ke depan.', '2025-04-15'),
('Lomba Kompetensi Siswa (LKS) Tingkat Kabupaten', 'Tim SMKN 1 Dlanggu berhasil meraih juara dalam Lomba Kompetensi Siswa (LKS) Tingkat Kabupaten Mojokerto. Prestasi membanggakan ini diraih oleh siswa jurusan Teknik Komputer dan Jaringan serta Akuntansi.', '2025-03-20'),
('Workshop Kewirausahaan dan Digital Marketing', 'SMKN 1 Dlanggu mengadakan workshop kewirausahaan bertema Digital Marketing untuk siswa kelas XII. Acara ini menghadirkan narasumber berpengalaman dari dunia usaha untuk membekali siswa dengan keterampilan bisnis digital.', '2025-02-28');
