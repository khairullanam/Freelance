-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 16, 2024 at 03:27 PM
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
-- Database: `freelance`
--

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_bayar` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_service` int(11) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `id_project` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_service` int(11) NOT NULL,
  `judul_pesanan` varchar(50) NOT NULL,
  `deskripsi_pesanan` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`id_project`, `id_user`, `id_service`, `judul_pesanan`, `deskripsi_pesanan`) VALUES
(10, 11, 34, 'majalah toko baju', 'buatkan desain majalah mengnai toko baju yang berfokus pada baju muslim dan muslimah');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `id_service` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `deskripsi` longtext NOT NULL,
  `biaya` int(11) NOT NULL,
  `kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id_service`, `id_user`, `judul`, `gambar`, `deskripsi`, `biaya`, `kategori`) VALUES
(33, 14, 'Desain Poster Keren', '670fa4a43ca69.jpg', 'Jasa desain poster kami menawarkan solusi kreatif dan efektif untuk mempromosikan bisnis, acara, atau produk Anda. Kami mengerti bahwa poster adalah media visual yang kuat untuk menyampaikan pesan dengan cepat dan menarik perhatian audiens. Oleh karena itu, tim desain kami akan bekerja sama dengan Anda untuk menciptakan poster yang tidak hanya menarik secara visual, tetapi juga mampu mengkomunikasikan pesan secara jelas dan tepat sasaran.\r\n\r\n### Mengapa Memilih Jasa Desain Poster Kami?\r\n1. **Desain Unik dan Profesional:** Kami berkomitmen untuk menghasilkan desain poster yang orisinal dan sesuai dengan identitas brand Anda. Setiap elemen, mulai dari tipografi, warna, hingga gambar, akan dipilih secara cermat agar poster tampil menonjol dan profesional.\r\n   \r\n2. **Meningkatkan Visibilitas dan Daya Tarik:** Poster yang kami buat dirancang untuk menarik perhatian dalam sekejap, baik di media cetak maupun digital. Dengan perpaduan elemen visual yang kuat, kami memastikan poster Anda mampu bersaing di tengah banyaknya iklan dan promosi di luar sana.\r\n\r\n3. **Pesan Jelas dan Efektif:** Kami memahami bahwa sebuah poster harus mampu menyampaikan pesan dalam waktu singkat. Oleh karena itu, kami akan membantu menyusun konten visual dan teks yang mudah dipahami, serta mengarahkan audiens untuk mengambil tindakan yang diinginkan (seperti menghadiri acara, membeli produk, atau menghubungi Anda).\r\n\r\n4. **Desain yang Dapat Disesuaikan:** Kami menyediakan berbagai jenis desain poster, mulai dari poster promosi produk, acara, poster pendidikan, hingga poster untuk media sosial. Desain poster kami dapat disesuaikan dengan kebutuhan spesifik Anda, baik dari segi ukuran, format, maupun tema.\r\n\r\n5. **Pengalaman dan Kredibilitas:** Dengan pengalaman kami di bidang desain grafis, kami telah membantu berbagai perusahaan dan organisasi untuk mencapai tujuan pemasaran mereka melalui desain poster yang memikat dan efektif.\r\n\r\n### Layanan yang Kami Tawarkan:\r\n- **Desain Poster Promosi** untuk event, produk, dan layanan\r\n- **Desain Poster Sosial Media** dengan format yang sesuai untuk platform digital\r\n- **Desain Poster Edukasi** yang informatif dan menarik\r\n- **Desain Poster Perusahaan** untuk branding dan promosi internal\r\n- **Desain Poster Infografis** untuk penyampaian data dan informasi\r\n\r\nDengan fokus pada kualitas, estetika, dan efektivitas, kami siap membantu Anda menciptakan poster yang tidak hanya sekadar hiasan, tetapi juga alat pemasaran yang kuat. Hubungi kami sekarang untuk mendiskusikan ide Anda, dan biarkan kami mewujudkannya dalam bentuk poster yang menarik dan berdaya jual tinggi.', 50, 'Graphic & Design'),
(34, 14, 'Desain majalah', '670fa900dc5e1.jpg', '**Jasa Desain Majalah Profesional**\r\n\r\nKami menyediakan layanan desain majalah yang kreatif dan profesional, membantu Anda menciptakan tata letak yang menarik, mudah dibaca, dan selaras dengan identitas brand Anda. Mulai dari majalah cetak hingga versi digital, kami memastikan setiap halaman memiliki komposisi visual yang memikat dengan kombinasi tipografi, warna, dan gambar yang harmonis. Dapatkan majalah berkualitas tinggi yang akan meningkatkan daya tarik pembaca dan memperkuat citra bisnis Anda.', 50000, 'Graphic & Design'),
(35, 14, 'Desain ruang galeri', '670fa9894221c.jpg', '**Jasa Desain Ruang Galeri Seni**\r\n\r\nKami menawarkan layanan desain ruang galeri seni yang inovatif dan fungsional, menciptakan lingkungan yang memukau untuk menampilkan karya seni Anda. Tim kami akan bekerja sama dengan Anda untuk merancang tata letak yang optimal, pencahayaan yang sesuai, dan elemen estetis yang meningkatkan pengalaman pengunjung. Dari pemilihan warna dinding hingga penempatan karya seni, setiap detail diperhatikan untuk menciptakan suasana yang inspiratif dan menarik. Biarkan kami membantu Anda mewujudkan ruang galeri yang tidak hanya menampilkan seni, tetapi juga menceritakan kisah di baliknya.', 100000, 'Graphic & Design'),
(36, 10, 'Software Developer', '670fab5fbd988.jpg', 'Kami menyediakan layanan pengembangan perangkat lunak (software development) yang komprehensif dan disesuaikan dengan kebutuhan bisnis Anda. Tim pengembang kami yang berpengalaman siap membantu Anda merancang, mengembangkan, dan mengimplementasikan aplikasi perangkat lunak berkualitas tinggi, baik untuk desktop, web, maupun mobile.\r\n\r\nDengan pendekatan yang fokus pada pengguna, kami memastikan solusi yang kami tawarkan tidak hanya memenuhi kebutuhan teknis tetapi juga memberikan pengalaman pengguna yang optimal. Dari pengembangan aplikasi kustom hingga integrasi sistem, kami berkomitmen untuk membantu Anda mencapai efisiensi operasional dan inovasi melalui teknologi. Bergabunglah dengan kami untuk menciptakan solusi perangkat lunak yang mendukung pertumbuhan dan keberhasilan bisnis Anda.', 1000000, 'Programming'),
(37, 10, 'Web Developer', '670fac5d920d5.jpeg', '**Jasa Web Developer**\r\n\r\nKami menyediakan layanan pengembangan web profesional yang dirancang untuk memenuhi kebutuhan unik bisnis Anda. Tim web developer kami yang ahli dalam berbagai teknologi dan platform siap membantu Anda menciptakan situs web yang menarik, responsif, dan fungsional. \r\n\r\nDengan pendekatan yang berfokus pada pengguna, kami memastikan pengalaman navigasi yang intuitif dan desain yang estetik, sehingga pengunjung merasa nyaman dan terlibat. Layanan kami mencakup pengembangan situs web statis dan dinamis, e-commerce, portal berita, serta integrasi dengan sistem dan API lainnya. Kami juga mengutamakan SEO dan performa, memastikan situs Anda tidak hanya terlihat baik tetapi juga mudah ditemukan di mesin pencari.\r\n\r\nPercayakan kebutuhan pengembangan web Anda kepada kami, dan kami akan membantu Anda mewujudkan kehadiran online yang kuat dan efektif untuk mendukung pertumbuhan bisnis Anda.', 200000, 'Programming'),
(38, 14, 'ui ux desain', '670fbdbdce319.jpg', 'menyediakan layanan service ui ux yang profesional responsif dan lain lain', 70000, 'Graphic & Design');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `username`, `email`, `password`) VALUES
(10, 'suci', 'suci', 'sucidalamdebu@gmali.com', '$2y$10$UXPzoZLsGrzRGlj/oRLvMOfS.t.Pz3eJPga2JCaBdI/D98puSxKqy'),
(11, 'irul', 'irul', 'kh@gmail.com', '$2y$10$Ro6pBqizQG/mUCAVloPnxe4l/45OvVQEpXE5lFzKF8IhE6CUca9MG'),
(14, 'roni', 'roni', 'kh@gmail.com', '$2y$10$.l.GDu7Nq.35NJvypAo5I.1uVWt56kRsnOLm7Kg5u9lBHJq/RPmGi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_bayar`),
  ADD KEY `id_user` (`id_user`,`id_service`),
  ADD KEY `id_service` (`id_service`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`id_project`),
  ADD KEY `id_user` (`id_user`,`id_service`),
  ADD KEY `id_service` (`id_service`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id_service`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_bayar` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project`
--
ALTER TABLE `project`
  MODIFY `id_project` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `id_service` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`id_service`) REFERENCES `service` (`id_service`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `project`
--
ALTER TABLE `project`
  ADD CONSTRAINT `project_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `project_ibfk_2` FOREIGN KEY (`id_service`) REFERENCES `service` (`id_service`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `service_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
