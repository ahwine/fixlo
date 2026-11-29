<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fixlo.test'],
            [
                'name' => 'Admin Fixlo',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@fixlo.test'],
            [
                'name' => 'Pengguna Demo',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            DeviceCategorySeeder::class,
            BrandSeeder::class,
            DeviceSeeder::class,
            ProblemSeeder::class,
            ToolSeeder::class,
            PartSeeder::class,
            RepairabilityScoreSeeder::class,
            RepairGuideSeeder::class,
            TroubleshootingFlowSeeder::class,
            ServiceCenterSeeder::class,
        ]);
    }
}
