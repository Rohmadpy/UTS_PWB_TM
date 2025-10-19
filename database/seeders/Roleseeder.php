<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role; // <-- tambahkan ini

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'id' => 1,
            'name' => 'Admin',
        ]);

        Role::create([
            'id' => 2,
            'name' => 'User', // diganti jadi "User"
        ]);
    }
}
