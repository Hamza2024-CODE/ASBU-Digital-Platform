<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            AsbuInstitutionalSeeder::class,
            EnterpriseCmsSeeder::class,
            ChatbotSeeder::class,
        ]);
    }
}
