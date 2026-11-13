<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'nama_role' => 'Admin',
                'deskripsi' => 'Mengelola operasional pengiriman dan data sistem.',
            ],
            [
                'nama_role' => 'Manajer',
                'deskripsi' => 'Mengelola tarif dan melihat laporan sistem.',
            ],
            [
                'nama_role' => 'Kurir',
                'deskripsi' => 'Melakukan pengantaran dan pelaporan paket melalui APK.',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['nama_role' => $role['nama_role']],
                [
                    'deskripsi' => $role['deskripsi'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
