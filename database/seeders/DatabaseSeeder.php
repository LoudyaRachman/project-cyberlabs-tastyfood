<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Memanggil AdminSeeder
        $this->call(AdminSeeder::class);
    }
}
