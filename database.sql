-- =====================================================
-- Website Company Profile - VERSI DEMO (FREE) by SUKIDEV
-- Contoh perusahaan: PT. Nusantara Karya Solusi
-- Import file ini lewat phpMyAdmin
-- =====================================================

CREATE DATABASE IF NOT EXISTS company_profile_demo;
USE company_profile_demo;

DROP TABLE IF EXISTS pesan;
DROP TABLE IF EXISTS artikel;
DROP TABLE IF EXISTS layanan;
DROP TABLE IF EXISTS company;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL
);

CREATE TABLE company (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  tagline VARCHAR(200) NOT NULL,
  tentang TEXT NOT NULL,
  visi TEXT,
  misi TEXT,
  alamat VARCHAR(255),
  telepon VARCHAR(50),
  email VARCHAR(100),
  jam VARCHAR(100)
);

CREATE TABLE layanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(120) NOT NULL,
  deskripsi TEXT NOT NULL,
  ikon VARCHAR(30) NOT NULL DEFAULT 'grid'
);

CREATE TABLE artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(180) NOT NULL,
  ringkasan VARCHAR(300) NOT NULL,
  isi TEXT NOT NULL,
  tanggal DATE NOT NULL
);

CREATE TABLE pesan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  subjek VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  dibaca TINYINT(1) NOT NULL DEFAULT 0,
  dibuat DATETIME NOT NULL
);

-- Login admin: admin / admin
INSERT INTO users (username, password, nama) VALUES
('admin', '$2y$10$cHk6vOB1R/Xp2K/Y3E2NEujFZcjJLxJyTub9MXz4PPtaUMxQ3vkLS', 'Administrator');

INSERT INTO company (nama, tagline, tentang, visi, misi, alamat, telepon, email, jam) VALUES
('PT. Nusantara Karya Solusi',
 'Mitra Terpercaya untuk Solusi Bisnis dan Teknologi',
 'PT. Nusantara Karya Solusi adalah perusahaan yang bergerak di bidang konsultasi bisnis dan pengembangan teknologi. Sejak berdiri, kami berkomitmen membantu perusahaan dari berbagai skala untuk tumbuh melalui perencanaan yang matang, implementasi yang rapi, dan dukungan jangka panjang.',
 'Menjadi mitra solusi bisnis dan teknologi yang paling dipercaya di Indonesia.',
 'Memberikan layanan berkualitas, membangun hubungan jangka panjang, dan menghadirkan solusi yang tepat guna bagi setiap klien.',
 'Jl. Jenderal Sudirman No. 123, Medan, Sumatera Utara',
 '(061) 123-4567',
 'info@nusantarakarya.co.id',
 'Senin - Jumat, 08.00 - 17.00 WIB');

INSERT INTO layanan (judul, deskripsi, ikon) VALUES
('Konsultasi Strategi', 'Analisis kebutuhan bisnis dan penyusunan strategi pertumbuhan yang terukur dan realistis.', 'strategy'),
('Pengembangan Sistem', 'Perancangan dan pembuatan aplikasi serta sistem informasi sesuai proses bisnis perusahaan.', 'code'),
('Desain & Branding', 'Identitas visual yang konsisten dan profesional untuk memperkuat citra perusahaan.', 'design'),
('Dukungan & Pemeliharaan', 'Layanan pemeliharaan berkala dan dukungan teknis untuk menjaga operasional tetap optimal.', 'support');

INSERT INTO artikel (judul, ringkasan, isi, tanggal) VALUES
('Transformasi Digital untuk UKM', 'Langkah praktis bagi usaha kecil dan menengah untuk memulai transformasi digital secara bertahap.', 'Transformasi digital bukan sekadar membeli perangkat lunak baru, melainkan menyelaraskan proses bisnis dengan teknologi yang tepat. Artikel ini membahas tahapan yang dapat diterapkan UKM, mulai dari pemetaan proses, pemilihan alat, hingga pelatihan tim. Dengan pendekatan bertahap, risiko dapat ditekan dan hasil terlihat lebih cepat.', '2026-11-20'),
('Pentingnya Perencanaan Sebelum Membangun Sistem', 'Mengapa tahap perencanaan menentukan keberhasilan sebuah proyek pengembangan sistem.', 'Banyak proyek sistem gagal bukan karena teknologi, tetapi karena perencanaan yang kurang matang. Dokumen kebutuhan yang jelas, ruang lingkup yang disepakati, serta komunikasi yang baik antara tim dan klien adalah fondasi utama. Tulisan ini menguraikan komponen perencanaan yang sebaiknya tidak dilewati.', '2026-11-10'),
('Menjaga Keamanan Data Perusahaan', 'Praktik dasar keamanan data yang wajib diterapkan setiap perusahaan modern.', 'Keamanan data adalah tanggung jawab bersama. Mulai dari kebijakan kata sandi, pencadangan berkala, hingga pembatasan akses, langkah-langkah sederhana dapat mengurangi risiko secara signifikan. Artikel ini merangkum praktik dasar yang mudah diterapkan tanpa biaya besar.', '2026-10-28');

INSERT INTO pesan (nama, email, subjek, isi, dibaca, dibuat) VALUES
('Budi Hartono', 'budi@example.com', 'Permintaan Penawaran', 'Selamat siang, kami tertarik dengan layanan pengembangan sistem. Mohon informasi lebih lanjut.', 0, '2026-11-25 10:15:00'),
('Sari Melati', 'sari@example.com', 'Kerja Sama', 'Apakah memungkinkan untuk menjadwalkan pertemuan membahas konsultasi strategi?', 1, '2026-11-22 14:30:00');
