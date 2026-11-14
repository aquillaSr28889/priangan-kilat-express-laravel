<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminManajerSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::where('nama_role', 'Admin')->firstOrFail();
        $manajer = Role::where('nama_role', 'Manajer')->firstOrFail();

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@pke.local',
                'password' => 'AdminPKE123!',
                'role_id' => $admin->id,
            ]
        );

        User::updateOrCreate(
            ['username' => 'manajer'],
            [
                'name' => 'Manajer PKE',
                'email' => 'manajer@pke.local',
                'password' => 'ManajerPKE123!',
                'role_id' => $manajer->id,
            ]
        );
    }
}
