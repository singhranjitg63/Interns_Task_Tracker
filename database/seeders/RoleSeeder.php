<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    // seed the two roles the whole app depends on (idempotent — safe to re-run)
    public function run(): void
    {
        Role::firstOrCreate(['role_name' => Role::TEAM_LEAD]);
        Role::firstOrCreate(['role_name' => Role::INTERN]);
    }
}