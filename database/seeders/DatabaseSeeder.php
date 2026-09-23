<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DeviceCategory;
use App\Models\Brand;
use App\Models\Device;
use App\Models\Problem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Fixlo',
            'email' => 'admin@fixlo.test',
            'role' => 'admin',
        ]);

        $categories = DeviceCategory::factory(6)->create();
        $brands = Brand::factory(10)->create();

        Device::factory(30)->recycle($categories)->recycle($brands)->create();
        Problem::factory(40)->recycle($categories)->create();
    }
}
