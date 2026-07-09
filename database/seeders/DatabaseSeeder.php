<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // run seeders in dependency order — roles must exist before users reference them
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            TaskSeeder::class,
        ]);
    }
}