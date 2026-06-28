<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Jalankan dengan: php artisan db:seed
     */
    public function run(): void
    {
        // ============ DEMO USER ============
        DB::table('users')->insertOrIgnore([
            'username'      => 'demo',
            'password'      => Hash::make('password123'),
            'email'         => 'demo@simpanku.id',
            'no_hp'         => '08123456789',
            'pekerjaan'     => 'Mahasiswa',
            'umur'          => 21,
            'sumber_income' => 'Uang jajan + freelance',
            'alamat'        => 'Surabaya, Jawa Timur',
            'motivasi'      => 'Beli laptop baru untuk coding dan freelance!',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        // ============ DEMO TARGET ============
        $targetId1 = DB::table('target_impian')->insertGetId([
            'username'      => 'demo',
            'nama_target'   => 'Beli Laptop',
            'jumlah_target' => 12000000,
            'jangka_waktu'  => 10,
            'keterangan'    => 'MacBook Air M2 untuk kerja dan coding',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $targetId2 = DB::table('target_impian')->insertGetId([
            'username'      => 'demo',
            'nama_target'   => 'Liburan Bali',
            'jumlah_target' => 5000000,
            'jangka_waktu'  => 6,
            'keterangan'    => 'Liburan akhir tahun bareng keluarga',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        // ============ DEMO TABUNGAN ============
        $now = now();
        $transaksi = [
            ['nama' => 'Gaji Januari',      'jumlah' => 3500000, 'kategori' => 'Gaji',     'tanggal' => '2025-01-05', 'id_target' => null,      'alokasi_bank' => 'BCA'],
            ['nama' => 'Sisa uang jajan',   'jumlah' => 200000,  'kategori' => 'Tabungan', 'tanggal' => '2025-01-10', 'id_target' => $targetId1, 'alokasi_bank' => 'Cash'],
            ['nama' => 'Bonus proyek',       'jumlah' => 800000,  'kategori' => 'Bonus',    'tanggal' => '2025-01-15', 'id_target' => $targetId1, 'alokasi_bank' => 'BCA'],
            ['nama' => 'Gaji Februari',     'jumlah' => 3500000, 'kategori' => 'Gaji',     'tanggal' => '2025-02-05', 'id_target' => null,      'alokasi_bank' => 'BCA'],
            ['nama' => 'Nabung rutin',      'jumlah' => 500000,  'kategori' => 'Tabungan', 'tanggal' => '2025-02-12', 'id_target' => $targetId2, 'alokasi_bank' => 'Mandiri'],
            ['nama' => 'Bayar bensin',      'jumlah' => -80000,  'kategori' => 'Penarikan','tanggal' => '2025-02-20', 'id_target' => null,      'alokasi_bank' => 'Cash'],
            ['nama' => 'Gaji Maret',        'jumlah' => 3500000, 'kategori' => 'Gaji',     'tanggal' => '2025-03-05', 'id_target' => null,      'alokasi_bank' => 'BCA'],
            ['nama' => 'Nabung laptop',     'jumlah' => 1000000, 'kategori' => 'Tabungan', 'tanggal' => '2025-03-10', 'id_target' => $targetId1, 'alokasi_bank' => 'BCA'],
            ['nama' => 'Nabung liburan',    'jumlah' => 400000,  'kategori' => 'Tabungan', 'tanggal' => '2025-03-18', 'id_target' => $targetId2, 'alokasi_bank' => 'Mandiri'],
            ['nama' => 'Penarikan jajan',   'jumlah' => -150000, 'kategori' => 'Penarikan','tanggal' => '2025-03-25', 'id_target' => null,      'alokasi_bank' => 'Cash'],
            ['nama' => 'Gaji April',        'jumlah' => 3500000, 'kategori' => 'Gaji',     'tanggal' => '2025-04-05', 'id_target' => null,      'alokasi_bank' => 'BCA'],
            ['nama' => 'Bonus freelance',   'jumlah' => 1200000, 'kategori' => 'Bonus',    'tanggal' => '2025-04-14', 'id_target' => $targetId1, 'alokasi_bank' => 'E-Wallet'],
            ['nama' => 'Gaji Mei',          'jumlah' => 3500000, 'kategori' => 'Gaji',     'tanggal' => '2025-05-05', 'id_target' => null,      'alokasi_bank' => 'BCA'],
            ['nama' => 'Nabung rutin Mei',  'jumlah' => 700000,  'kategori' => 'Tabungan', 'tanggal' => '2025-05-15', 'id_target' => $targetId2, 'alokasi_bank' => 'Mandiri'],
        ];

        foreach ($transaksi as $t) {
            DB::table('tabungan')->insert(array_merge($t, [
                'username'   => 'demo',
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }
}
