-- ============================================================
--  SIMPANKU — Database Lengkap
--  Copy-paste ke phpMyAdmin > SQL > klik Go
-- ============================================================

CREATE DATABASE IF NOT EXISTS `simpanku_laravel`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `simpanku_laravel`;

-- ============================================================
-- 1. TABEL: users
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id`            BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `username`      VARCHAR(50)       NOT NULL,
  `password`      VARCHAR(255)      NOT NULL,
  `email`         VARCHAR(100)      DEFAULT NULL,
  `no_hp`         VARCHAR(20)       DEFAULT NULL,
  `pekerjaan`     VARCHAR(100)      DEFAULT NULL,
  `umur`          TINYINT UNSIGNED  DEFAULT NULL,
  `sumber_income` VARCHAR(150)      DEFAULT NULL,
  `alamat`        TEXT              DEFAULT NULL,
  `motivasi`      TEXT              DEFAULT NULL,
  `created_at`    TIMESTAMP         NULL DEFAULT NULL,
  `updated_at`    TIMESTAMP         NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 2. TABEL: target_impian
-- ============================================================
CREATE TABLE IF NOT EXISTS `target_impian` (
  `id`            BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `username`      VARCHAR(50)      NOT NULL,
  `nama_target`   VARCHAR(150)     NOT NULL,
  `jumlah_target` DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
  `jangka_waktu`  INT              NOT NULL DEFAULT 0 COMMENT 'Dalam bulan',
  `keterangan`    TEXT             DEFAULT NULL,
  `created_at`    TIMESTAMP        NULL DEFAULT NULL,
  `updated_at`    TIMESTAMP        NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_target_username` (`username`),
  CONSTRAINT `fk_target_user`
    FOREIGN KEY (`username`) REFERENCES `users` (`username`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 3. TABEL: tabungan
-- ============================================================
CREATE TABLE IF NOT EXISTS `tabungan` (
  `id`           BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `username`     VARCHAR(50)       NOT NULL,
  `nama`         VARCHAR(150)      NOT NULL COMMENT 'Deskripsi transaksi',
  `jumlah`       DECIMAL(15,2)     NOT NULL DEFAULT 0.00 COMMENT 'Positif=masuk, Negatif=tarik',
  `kategori`     ENUM('Gaji','Tabungan','Bonus','Lainnya','Penarikan')
                                   NOT NULL DEFAULT 'Lainnya',
  `tanggal`      DATE              NOT NULL,
  `id_target`    BIGINT UNSIGNED   DEFAULT NULL,
  `alokasi_bank` ENUM('Cash','BCA','Mandiri','BRI','BNI','BSI','E-Wallet','Lainnya')
                                   NOT NULL DEFAULT 'Cash',
  `created_at`   TIMESTAMP         NULL DEFAULT NULL,
  `updated_at`   TIMESTAMP         NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tabungan_username` (`username`),
  KEY `idx_tabungan_target`   (`id_target`),
  KEY `idx_tabungan_tanggal`  (`tanggal`),
  CONSTRAINT `fk_tabungan_user`
    FOREIGN KEY (`username`) REFERENCES `users` (`username`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tabungan_target`
    FOREIGN KEY (`id_target`) REFERENCES `target_impian` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. DATA DEMO — Users
--    password semua akun: password123
-- ============================================================
INSERT INTO `users`
  (`username`, `password`, `email`, `no_hp`, `pekerjaan`, `umur`, `sumber_income`, `alamat`, `motivasi`, `created_at`, `updated_at`)
VALUES
  (
    'demo',
    '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm',
    'demo@simpanku.id', '08123456789', 'Mahasiswa', 21,
    'Uang jajan + freelance desain',
    'Surabaya, Jawa Timur',
    'Beli laptop baru buat ngoding dan freelance!',
    NOW(), NOW()
  ),
  (
    'budi',
    '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm',
    'budi@email.com', '08198765432', 'Karyawan Swasta', 27,
    'Gaji bulanan',
    'Sidoarjo, Jawa Timur',
    'Pengen beli motor baru dan dana darurat 6 bulan gaji.',
    NOW(), NOW()
  );

-- ============================================================
-- 5. DATA DEMO — Target Impian
-- ============================================================
INSERT INTO `target_impian`
  (`username`, `nama_target`, `jumlah_target`, `jangka_waktu`, `keterangan`, `created_at`, `updated_at`)
VALUES
  -- target milik: demo
  ('demo', 'Beli Laptop',      12000000, 10, 'MacBook Air M2 untuk kerja & coding',          NOW(), NOW()),
  ('demo', 'Liburan Bali',      5000000,  6, 'Liburan akhir tahun bareng teman-teman',        NOW(), NOW()),
  ('demo', 'Dana Darurat',     10000000, 12, 'Tabungan emergency minimal 3 bulan pengeluaran',NOW(), NOW()),

  -- target milik: budi
  ('budi', 'Motor Baru',       25000000, 18, 'Honda Vario 160 warna putih',                  NOW(), NOW()),
  ('budi', 'Dana Darurat',     18000000, 12, '6 bulan gaji sebagai dana cadangan',            NOW(), NOW());

-- ============================================================
-- 6. DATA DEMO — Tabungan (Transaksi)
--    Catatan: id_target mengacu ke urutan INSERT di atas
--    target id 1=Laptop, 2=Bali, 3=DaruratDemo, 4=Motor, 5=DaruratBudi
-- ============================================================
INSERT INTO `tabungan`
  (`username`, `nama`, `jumlah`, `kategori`, `tanggal`, `id_target`, `alokasi_bank`, `created_at`, `updated_at`)
VALUES
  -- ---- DEMO ----
  ('demo', 'Gaji Januari',           3500000, 'Gaji',     '2025-01-05', NULL, 'BCA',      NOW(), NOW()),
  ('demo', 'Sisa uang jajan',          200000, 'Tabungan', '2025-01-10', 1,    'Cash',     NOW(), NOW()),
  ('demo', 'Bonus desain logo',        800000, 'Bonus',    '2025-01-18', 1,    'E-Wallet', NOW(), NOW()),
  ('demo', 'Nabung dana darurat',      300000, 'Tabungan', '2025-01-25', 3,    'BCA',      NOW(), NOW()),

  ('demo', 'Gaji Februari',          3500000, 'Gaji',     '2025-02-05', NULL, 'BCA',      NOW(), NOW()),
  ('demo', 'Nabung buat liburan',      500000, 'Tabungan', '2025-02-10', 2,    'Mandiri',  NOW(), NOW()),
  ('demo', 'Bayar bensin',            -80000, 'Penarikan','2025-02-20', NULL, 'Cash',     NOW(), NOW()),
  ('demo', 'Nabung laptop Feb',        600000, 'Tabungan', '2025-02-22', 1,    'BCA',      NOW(), NOW()),

  ('demo', 'Gaji Maret',             3500000, 'Gaji',     '2025-03-05', NULL, 'BCA',      NOW(), NOW()),
  ('demo', 'Nabung laptop Maret',    1000000, 'Tabungan', '2025-03-08', 1,    'BCA',      NOW(), NOW()),
  ('demo', 'Nabung liburan Maret',    400000, 'Tabungan', '2025-03-15', 2,    'Mandiri',  NOW(), NOW()),
  ('demo', 'Nabung darurat Maret',    300000, 'Tabungan', '2025-03-20', 3,    'BCA',      NOW(), NOW()),
  ('demo', 'Tarik buat buku',        -120000, 'Penarikan','2025-03-28', NULL, 'Cash',     NOW(), NOW()),

  ('demo', 'Gaji April',             3500000, 'Gaji',     '2025-04-05', NULL, 'BCA',      NOW(), NOW()),
  ('demo', 'Bonus proyek website',   1200000, 'Bonus',    '2025-04-12', 1,    'E-Wallet', NOW(), NOW()),
  ('demo', 'Nabung liburan April',    500000, 'Tabungan', '2025-04-18', 2,    'Mandiri',  NOW(), NOW()),

  ('demo', 'Gaji Mei',               3500000, 'Gaji',     '2025-05-05', NULL, 'BCA',      NOW(), NOW()),
  ('demo', 'Nabung laptop Mei',       700000, 'Tabungan', '2025-05-10', 1,    'BCA',      NOW(), NOW()),
  ('demo', 'Nabung darurat Mei',      300000, 'Tabungan', '2025-05-18', 3,    'BCA',      NOW(), NOW()),
  ('demo', 'Tarik kebutuhan kost',   -250000, 'Penarikan','2025-05-25', NULL, 'Cash',     NOW(), NOW()),

  -- ---- BUDI ----
  ('budi', 'Gaji Januari',           5000000, 'Gaji',     '2025-01-03', NULL, 'Mandiri',  NOW(), NOW()),
  ('budi', 'Nabung motor Januari',   1000000, 'Tabungan', '2025-01-10', 4,    'Mandiri',  NOW(), NOW()),
  ('budi', 'Nabung darurat Jan',      500000, 'Tabungan', '2025-01-20', 5,    'BNI',      NOW(), NOW()),

  ('budi', 'Gaji Februari',          5000000, 'Gaji',     '2025-02-03', NULL, 'Mandiri',  NOW(), NOW()),
  ('budi', 'Bonus tahunan',          2000000, 'Bonus',    '2025-02-14', 4,    'Mandiri',  NOW(), NOW()),
  ('budi', 'Nabung darurat Feb',      500000, 'Tabungan', '2025-02-20', 5,    'BNI',      NOW(), NOW()),
  ('budi', 'Tarik bayar listrik',    -350000, 'Penarikan','2025-02-28', NULL, 'Mandiri',  NOW(), NOW()),

  ('budi', 'Gaji Maret',             5000000, 'Gaji',     '2025-03-03', NULL, 'Mandiri',  NOW(), NOW()),
  ('budi', 'Nabung motor Maret',     1500000, 'Tabungan', '2025-03-10', 4,    'Mandiri',  NOW(), NOW()),
  ('budi', 'Nabung darurat Maret',    500000, 'Tabungan', '2025-03-20', 5,    'BNI',      NOW(), NOW());