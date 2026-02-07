-- ============================================
-- Stored Procedures untuk Sistem PMB
-- Database: pmb
-- ============================================

-- Drop existing procedures if exists
DROP PROCEDURE IF EXISTS sp_laporan_pendaftaran;
DROP PROCEDURE IF EXISTS sp_laporan_pembayaran;
DROP PROCEDURE IF EXISTS sp_statistik_pendaftaran;
DROP PROCEDURE IF EXISTS sp_statistik_pembayaran;

-- ============================================
-- 1. Stored Procedure: Laporan Pendaftaran
-- ============================================
DELIMITER $$

CREATE PROCEDURE sp_laporan_pendaftaran(
    IN p_status VARCHAR(20),
    IN p_fakultas_id INT,
    IN p_program_studi_id INT,
    IN p_tanggal_dari DATE,
    IN p_tanggal_sampai DATE
)
BEGIN
    SELECT 
        cm.id,
        cm.kode_pendaftaran,
        cm.nik,
        cm.nama_lengkap,
        cm.email,
        cm.no_hp,
        cm.tempat_lahir,
        cm.tanggal_lahir,
        cm.jenis_kelamin,
        cm.agama,
        cm.alamat,
        cm.nama_sekolah,
        cm.lulusan_tahun,
        cm.status,
        cm.created_at AS tanggal_daftar,
        ps.id AS program_studi_id,
        ps.nama_program_studi,
        ps.kode_program_studi,
        f.id AS fakultas_id,
        f.nama_fakultas,
        f.kode_fakultas
    FROM 
        calon_mahasiswas cm
    INNER JOIN 
        program_studis ps ON cm.program_studi_id = ps.id
    INNER JOIN 
        fakultas f ON ps.fakultas_id = f.id
    WHERE 
        (p_status IS NULL OR p_status = '' OR cm.status COLLATE utf8mb4_unicode_ci = p_status COLLATE utf8mb4_unicode_ci)
        AND (p_fakultas_id IS NULL OR p_fakultas_id = 0 OR ps.fakultas_id = p_fakultas_id)
        AND (p_program_studi_id IS NULL OR p_program_studi_id = 0 OR cm.program_studi_id = p_program_studi_id)
        AND (p_tanggal_dari IS NULL OR DATE(cm.created_at) >= p_tanggal_dari)
        AND (p_tanggal_sampai IS NULL OR DATE(cm.created_at) <= p_tanggal_sampai)
    ORDER BY 
        cm.created_at DESC;
END$$

DELIMITER ;

-- ============================================
-- 2. Stored Procedure: Statistik Pendaftaran
-- ============================================
DELIMITER $$

CREATE PROCEDURE sp_statistik_pendaftaran(
    IN p_status VARCHAR(20),
    IN p_fakultas_id INT,
    IN p_program_studi_id INT,
    IN p_tanggal_dari DATE,
    IN p_tanggal_sampai DATE
)
BEGIN
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN cm.status COLLATE utf8mb4_unicode_ci = 'pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN cm.status COLLATE utf8mb4_unicode_ci = 'diterima' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN cm.status COLLATE utf8mb4_unicode_ci = 'ditolak' THEN 1 ELSE 0 END) AS ditolak,
        SUM(CASE WHEN cm.jenis_kelamin COLLATE utf8mb4_unicode_ci = 'L' THEN 1 ELSE 0 END) AS laki_laki,
        SUM(CASE WHEN cm.jenis_kelamin COLLATE utf8mb4_unicode_ci = 'P' THEN 1 ELSE 0 END) AS perempuan
    FROM 
        calon_mahasiswas cm
    INNER JOIN 
        program_studis ps ON cm.program_studi_id = ps.id
    WHERE 
        (p_status IS NULL OR p_status = '' OR cm.status COLLATE utf8mb4_unicode_ci = p_status COLLATE utf8mb4_unicode_ci)
        AND (p_fakultas_id IS NULL OR p_fakultas_id = 0 OR ps.fakultas_id = p_fakultas_id)
        AND (p_program_studi_id IS NULL OR p_program_studi_id = 0 OR cm.program_studi_id = p_program_studi_id)
        AND (p_tanggal_dari IS NULL OR DATE(cm.created_at) >= p_tanggal_dari)
        AND (p_tanggal_sampai IS NULL OR DATE(cm.created_at) <= p_tanggal_sampai);
END$$

DELIMITER ;

-- ============================================
-- 3. Stored Procedure: Laporan Pembayaran
-- ============================================
DELIMITER $$

CREATE PROCEDURE sp_laporan_pembayaran(
    IN p_status_pembayaran VARCHAR(20),
    IN p_program_studi_id INT,
    IN p_tanggal_dari DATE,
    IN p_tanggal_sampai DATE
)
BEGIN
    SELECT 
        p.id,
        p.kode_pembayaran,
        p.jumlah_pembayaran,
        p.status_pembayaran,
        p.metode_pembayaran,
        p.tanggal_pembayaran,
        p.bukti_pembayaran,
        p.keterangan,
        p.created_at,
        cm.id AS calon_mahasiswa_id,
        cm.kode_pendaftaran,
        cm.nama_lengkap,
        cm.email,
        cm.no_hp,
        ps.id AS program_studi_id,
        ps.nama_program_studi,
        ps.kode_program_studi,
        ps.biaya_pendaftaran,
        f.id AS fakultas_id,
        f.nama_fakultas,
        f.kode_fakultas
    FROM 
        pembayarans p
    INNER JOIN 
        calon_mahasiswas cm ON p.calon_mahasiswa_id = cm.id
    INNER JOIN 
        program_studis ps ON p.program_studi_id = ps.id
    INNER JOIN 
        fakultas f ON ps.fakultas_id = f.id
    WHERE 
        (p_status_pembayaran IS NULL OR p_status_pembayaran = '' OR p.status_pembayaran COLLATE utf8mb4_unicode_ci = p_status_pembayaran COLLATE utf8mb4_unicode_ci)
        AND (p_program_studi_id IS NULL OR p_program_studi_id = 0 OR p.program_studi_id = p_program_studi_id)
        AND (p_tanggal_dari IS NULL OR DATE(p.tanggal_pembayaran) >= p_tanggal_dari)
        AND (p_tanggal_sampai IS NULL OR DATE(p.tanggal_pembayaran) <= p_tanggal_sampai)
    ORDER BY 
        p.tanggal_pembayaran DESC;
END$$

DELIMITER ;

-- ============================================
-- 4. Stored Procedure: Statistik Pembayaran
-- ============================================
DELIMITER $$

CREATE PROCEDURE sp_statistik_pembayaran(
    IN p_status_pembayaran VARCHAR(20),
    IN p_program_studi_id INT,
    IN p_tanggal_dari DATE,
    IN p_tanggal_sampai DATE
)
BEGIN
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'lunas' THEN 1 ELSE 0 END) AS lunas,
        SUM(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'gagal' THEN 1 ELSE 0 END) AS gagal,
        SUM(p.jumlah_pembayaran) AS total_nominal,
        SUM(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'lunas' THEN p.jumlah_pembayaran ELSE 0 END) AS total_lunas,
        SUM(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'pending' THEN p.jumlah_pembayaran ELSE 0 END) AS total_pending,
        AVG(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'lunas' THEN p.jumlah_pembayaran ELSE NULL END) AS rata_rata_pembayaran
    FROM 
        pembayarans p
    INNER JOIN 
        program_studis ps ON p.program_studi_id = ps.id
    WHERE 
        (p_status_pembayaran IS NULL OR p_status_pembayaran = '' OR p.status_pembayaran COLLATE utf8mb4_unicode_ci = p_status_pembayaran COLLATE utf8mb4_unicode_ci)
        AND (p_program_studi_id IS NULL OR p_program_studi_id = 0 OR p.program_studi_id = p_program_studi_id)
        AND (p_tanggal_dari IS NULL OR DATE(p.tanggal_pembayaran) >= p_tanggal_dari)
        AND (p_tanggal_sampai IS NULL OR DATE(p.tanggal_pembayaran) <= p_tanggal_sampai);
END$$

DELIMITER ;

-- ============================================
-- 5. Stored Procedure: Laporan Pendaftaran Per Prodi
-- ============================================
DELIMITER $$

CREATE PROCEDURE sp_laporan_pendaftaran_per_prodi(
    IN p_tanggal_dari DATE,
    IN p_tanggal_sampai DATE
)
BEGIN
    SELECT 
        ps.id AS program_studi_id,
        ps.nama_program_studi,
        ps.kode_program_studi,
        f.nama_fakultas,
        COUNT(cm.id) AS total_pendaftar,
        SUM(CASE WHEN cm.status COLLATE utf8mb4_unicode_ci = 'pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN cm.status COLLATE utf8mb4_unicode_ci = 'diterima' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN cm.status COLLATE utf8mb4_unicode_ci = 'ditolak' THEN 1 ELSE 0 END) AS ditolak,
        SUM(CASE WHEN cm.jenis_kelamin COLLATE utf8mb4_unicode_ci = 'L' THEN 1 ELSE 0 END) AS laki_laki,
        SUM(CASE WHEN cm.jenis_kelamin COLLATE utf8mb4_unicode_ci = 'P' THEN 1 ELSE 0 END) AS perempuan
    FROM 
        program_studis ps
    INNER JOIN 
        fakultas f ON ps.fakultas_id = f.id
    LEFT JOIN 
        calon_mahasiswas cm ON ps.id = cm.program_studi_id
        AND (p_tanggal_dari IS NULL OR DATE(cm.created_at) >= p_tanggal_dari)
        AND (p_tanggal_sampai IS NULL OR DATE(cm.created_at) <= p_tanggal_sampai)
    GROUP BY 
        ps.id, ps.nama_program_studi, ps.kode_program_studi, f.nama_fakultas
    ORDER BY 
        f.nama_fakultas, ps.nama_program_studi;
END$$

DELIMITER ;

-- ============================================
-- 6. Stored Procedure: Laporan Pembayaran Per Prodi
-- ============================================
DELIMITER $$

CREATE PROCEDURE sp_laporan_pembayaran_per_prodi(
    IN p_tanggal_dari DATE,
    IN p_tanggal_sampai DATE
)
BEGIN
    SELECT 
        ps.id AS program_studi_id,
        ps.nama_program_studi,
        ps.kode_program_studi,
        ps.biaya_pendaftaran,
        f.nama_fakultas,
        COUNT(p.id) AS total_transaksi,
        SUM(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'lunas' THEN 1 ELSE 0 END) AS lunas,
        SUM(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'gagal' THEN 1 ELSE 0 END) AS gagal,
        SUM(p.jumlah_pembayaran) AS total_nominal,
        SUM(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'lunas' THEN p.jumlah_pembayaran ELSE 0 END) AS total_lunas,
        AVG(CASE WHEN p.status_pembayaran COLLATE utf8mb4_unicode_ci = 'lunas' THEN p.jumlah_pembayaran ELSE NULL END) AS rata_rata
    FROM 
        program_studis ps
    INNER JOIN 
        fakultas f ON ps.fakultas_id = f.id
    LEFT JOIN 
        pembayarans p ON ps.id = p.program_studi_id
        AND (p_tanggal_dari IS NULL OR DATE(p.tanggal_pembayaran) >= p_tanggal_dari)
        AND (p_tanggal_sampai IS NULL OR DATE(p.tanggal_pembayaran) <= p_tanggal_sampai)
    GROUP BY 
        ps.id, ps.nama_program_studi, ps.kode_program_studi, ps.biaya_pendaftaran, f.nama_fakultas
    ORDER BY 
        f.nama_fakultas, ps.nama_program_studi;
END$$

DELIMITER ;

-- ============================================
-- 7. Stored Procedure: Dashboard Statistics
-- ============================================
DELIMITER $$

CREATE PROCEDURE sp_dashboard_statistics()
BEGIN
    -- Total Pendaftar
    SELECT 
        COUNT(*) AS total_pendaftar,
        SUM(CASE WHEN status COLLATE utf8mb4_unicode_ci = 'pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status COLLATE utf8mb4_unicode_ci = 'diterima' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN status COLLATE utf8mb4_unicode_ci = 'ditolak' THEN 1 ELSE 0 END) AS ditolak
    FROM calon_mahasiswas;
    
    -- Total Pembayaran
    SELECT 
        COUNT(*) AS total_pembayaran,
        SUM(CASE WHEN status_pembayaran COLLATE utf8mb4_unicode_ci = 'pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status_pembayaran COLLATE utf8mb4_unicode_ci = 'lunas' THEN 1 ELSE 0 END) AS lunas,
        SUM(CASE WHEN status_pembayaran COLLATE utf8mb4_unicode_ci = 'gagal' THEN 1 ELSE 0 END) AS gagal,
        SUM(CASE WHEN status_pembayaran COLLATE utf8mb4_unicode_ci = 'lunas' THEN jumlah_pembayaran ELSE 0 END) AS total_pendapatan
    FROM pembayarans;
    
    -- Total Program Studi dan Fakultas
    SELECT 
        (SELECT COUNT(*) FROM program_studis) AS total_prodi,
        (SELECT COUNT(*) FROM fakultas) AS total_fakultas;
END$$

DELIMITER ;

-- ============================================
-- Contoh Penggunaan Stored Procedures
-- ============================================

/*
-- 1. Laporan Pendaftaran (semua data)
CALL sp_laporan_pendaftaran(NULL, NULL, NULL, NULL, NULL);

-- 2. Laporan Pendaftaran dengan filter status 'diterima'
CALL sp_laporan_pendaftaran('diterima', NULL, NULL, NULL, NULL);

-- 3. Laporan Pendaftaran dengan filter tanggal
CALL sp_laporan_pendaftaran(NULL, NULL, NULL, '2026-01-01', '2026-12-31');

-- 4. Laporan Pendaftaran dengan filter fakultas dan prodi
CALL sp_laporan_pendaftaran(NULL, 1, 2, NULL, NULL);

-- 5. Statistik Pendaftaran
CALL sp_statistik_pendaftaran(NULL, NULL, NULL, NULL, NULL);

-- 6. Laporan Pembayaran (semua data)
CALL sp_laporan_pembayaran(NULL, NULL, NULL, NULL);

-- 7. Laporan Pembayaran dengan filter status 'lunas'
CALL sp_laporan_pembayaran('lunas', NULL, NULL, NULL);

-- 8. Laporan Pembayaran dengan filter tanggal
CALL sp_laporan_pembayaran(NULL, NULL, '2026-01-01', '2026-12-31');

-- 9. Statistik Pembayaran
CALL sp_statistik_pembayaran(NULL, NULL, NULL, NULL);

-- 10. Laporan Pendaftaran Per Prodi
CALL sp_laporan_pendaftaran_per_prodi(NULL, NULL);

-- 11. Laporan Pembayaran Per Prodi
CALL sp_laporan_pembayaran_per_prodi(NULL, NULL);

-- 12. Dashboard Statistics
CALL sp_dashboard_statistics();
*/

-- ============================================
-- Cara Import File Ini ke Database
-- ============================================
/*
1. Via MySQL Command Line:
   mysql -u root -p pmb < database/stored_procedures.sql

2. Via phpMyAdmin:
   - Buka phpMyAdmin
   - Pilih database 'pmb'
   - Klik tab 'SQL'
   - Copy paste isi file ini
   - Klik 'Go'

3. Via Laravel Artisan (buat migration):
   php artisan make:migration create_stored_procedures
   
   Kemudian di migration file:
   public function up()
   {
       DB::unprepared(file_get_contents(database_path('stored_procedures.sql')));
   }
   
   public function down()
   {
       DB::unprepared('DROP PROCEDURE IF EXISTS sp_laporan_pendaftaran');
       DB::unprepared('DROP PROCEDURE IF EXISTS sp_laporan_pembayaran');
       // ... dst
   }
*/
