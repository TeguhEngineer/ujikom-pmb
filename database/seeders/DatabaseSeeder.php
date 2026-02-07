<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Users
        DB::table('users')->insert([
            [
                'name' => 'Administrator',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('password'),
                'telepon'  => '08123456789',
                'role' => 'administrator',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'password' => bcrypt('password'),
                'telepon'  => '08111111111',
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@gmail.com',
                'password' => bcrypt('password'),
                'telepon'  => '08222222222',
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad@gmail.com',
                'password' => bcrypt('password'),
                'telepon'  => '08333333333',
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@gmail.com',
                'password' => bcrypt('password'),
                'telepon'  => '08444444444',
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Create Fakultas
        DB::table('fakultas')->insert([
            [
                'kode_fakultas' => 'FT',
                'nama_fakultas' => 'Fakultas Teknik',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_fakultas' => 'FE',
                'nama_fakultas' => 'Fakultas Ekonomi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_fakultas' => 'FKIP',
                'nama_fakultas' => 'Fakultas Keguruan dan Ilmu Pendidikan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 3. Create Program Studi
        DB::table('program_studis')->insert([
            [
                'kode_program_studi' => 'TI',
                'nama_program_studi' => 'Teknik Informatika',
                'biaya_pendaftaran' => 600000,
                'kuota_mahasiswa' => 100,
                'fakultas_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_program_studi' => 'SI',
                'nama_program_studi' => 'Sistem Informasi',
                'biaya_pendaftaran' => 550000,
                'kuota_mahasiswa' => 80,
                'fakultas_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_program_studi' => 'AK',
                'nama_program_studi' => 'Akuntansi',
                'biaya_pendaftaran' => 500000,
                'kuota_mahasiswa' => 120,
                'fakultas_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_program_studi' => 'MN',
                'nama_program_studi' => 'Manajemen',
                'biaya_pendaftaran' => 500000,
                'kuota_mahasiswa' => 100,
                'fakultas_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_program_studi' => 'PGSD',
                'nama_program_studi' => 'Pendidikan Guru Sekolah Dasar',
                'biaya_pendaftaran' => 450000,
                'kuota_mahasiswa' => 150,
                'fakultas_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 4. Create Calon Mahasiswa with different statuses
        DB::table('calon_mahasiswas')->insert([
            // User 2 - Budi (Status: diterima)
            [
                'user_id' => 2,
                'kode_pendaftaran' => 'PMB20260001',
                'nik' => '3201012000010001',
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2000-01-15',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta Pusat',
                'no_hp' => '08111111111',
                'lulusan_tahun' => 2018,
                'program_studi_id' => 1,
                'status' => 'diterima',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // User 3 - Siti (Status: pending)
            [
                'user_id' => 3,
                'kode_pendaftaran' => 'PMB20260002',
                'nik' => '3201012000020002',
                'nama_lengkap' => 'Siti Nurhaliza',
                'email' => 'siti@gmail.com',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2000-05-20',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'alamat' => 'Jl. Asia Afrika No. 25, Bandung',
                'no_hp' => '08222222222',
                'lulusan_tahun' => 2018,
                'program_studi_id' => 2,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // User 4 - Ahmad (Status: diterima)
            [
                'user_id' => 4,
                'kode_pendaftaran' => 'PMB20260003',
                'nik' => '3201012000030003',
                'nama_lengkap' => 'Ahmad Fauzi',
                'email' => 'ahmad@gmail.com',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2000-08-10',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'alamat' => 'Jl. Pemuda No. 15, Surabaya',
                'no_hp' => '08333333333',
                'lulusan_tahun' => 2018,
                'program_studi_id' => 3,
                'status' => 'diterima',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // User 5 - Dewi (Status: pending)
            [
                'user_id' => 5,
                'kode_pendaftaran' => 'PMB20260004',
                'nik' => '3201012000040004',
                'nama_lengkap' => 'Dewi Lestari',
                'email' => 'dewi@gmail.com',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '2000-12-25',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'alamat' => 'Jl. Malioboro No. 50, Yogyakarta',
                'no_hp' => '08444444444',
                'lulusan_tahun' => 2018,
                'program_studi_id' => 4,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 5. Create sample Pembayaran for user yang sudah diterima
        DB::table('pembayarans')->insert([
            // Budi - sudah bayar (pending verifikasi)
            [
                'kode_pembayaran' => 'PAY20260001',
                'calon_mahasiswa_id' => 1,
                'program_studi_id' => 1,
                'jumlah_pembayaran' => 600000,
                'status_pembayaran' => 'pending',
                'metode_pembayaran' => 'Transfer Bank',
                'tanggal_pembayaran' => now(),
                'bukti_pembayaran' => 'bukti_pembayaran/sample.jpg',
                'keterangan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
