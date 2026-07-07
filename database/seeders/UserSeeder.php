<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\InternProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    // seed 1 Team Lead + 2 Interns (with intern_profiles) per spec §3.1
    public function run(): void
    {
        $teamLeadRoleId = Role::teamLead()->value('id');
        $internRoleId = Role::intern()->value('id');

        DB::transaction(function () use ($teamLeadRoleId, $internRoleId): void {
            User::firstOrCreate(
                ['email' => 'teamlead@internship.test'],
                [
                    'name' => 'Amit Verma',
                    'password' => Hash::make('password'),
                    'role_id' => $teamLeadRoleId,
                    'email_verified_at' => now(),
                ]
            );

            $interns = [
                [
                    'name' => 'Rahul Sharma',
                    'email' => 'intern1@internship.test',
                    'phone' => '9876500001',
                    'joining_date' => now()->subMonths(2)->toDateString(),
                    'status' => 'active',
                ],
                [
                    'name' => 'Priya Singh',
                    'email' => 'intern2@internship.test',
                    'phone' => '9876500002',
                    'joining_date' => now()->subMonth()->toDateString(),
                    'status' => 'active',
                ],
            ];

            foreach ($interns as $intern) {
                $user = User::firstOrCreate(
                    ['email' => $intern['email']],
                    [
                        'name' => $intern['name'],
                        'password' => Hash::make('password'),
                        'role_id' => $internRoleId,
                        'email_verified_at' => now(),
                    ]
                );

                InternProfile::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'phone' => $intern['phone'],
                        'joining_date' => $intern['joining_date'],
                        'status' => $intern['status'],
                    ]
                );
            }
        });
    }
}