<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Akun dan harga di bawah adalah data contoh untuk pengembangan.
     * Ganti kredensial dan tarif sebelum digunakan pada data operasional.
     *
     * @return void
     */
    public function run()
    {
        $now = now();

        $users = [
            [
                'username' => 'owner',
                'nama_lengkap' => 'Novi Fahriza',
                'email' => 'owner@notasteam.local',
                'peran' => 'owner',
                'password' => 'owner123',
            ],
            [
                'username' => 'kasir',
                'nama_lengkap' => 'Ibu Ernawati',
                'email' => 'kasir@notasteam.local',
                'peran' => 'kasir',
                'password' => 'kasir123',
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['username' => $user['username']],
                [
                    'name' => $user['nama_lengkap'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'email' => $user['email'],
                    'email_verified_at' => $now,
                    'password' => Hash::make($user['password']),
                    'peran' => $user['peran'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $motors = [
            ['nama_jenis' => 'Motor Matic', 'deskripsi' => 'Motor matic 110-125cc'],
            ['nama_jenis' => 'Motor Bebek', 'deskripsi' => 'Motor bebek 100-125cc'],
            ['nama_jenis' => 'Motor Sport', 'deskripsi' => 'Motor sport 150cc ke atas'],
            ['nama_jenis' => 'Matic Besar', 'deskripsi' => 'Motor matic 150cc ke atas'],
        ];

        foreach ($motors as $motor) {
            DB::table('jenis_motor')->updateOrInsert(
                ['nama_jenis' => $motor['nama_jenis']],
                [
                    'deskripsi' => $motor['deskripsi'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $jenisMotorId = DB::table('jenis_motor')
                ->where('nama_jenis', $motor['nama_jenis'])
                ->value('id');

            DB::table('layanan')->updateOrInsert(
                ['jenis_motor_id' => $jenisMotorId],
                [
                    'nama_layanan' => 'Cuci Bersih',
                    'harga' => 15000,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
