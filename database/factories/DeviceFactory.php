<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\DeviceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DeviceFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);
        return [
            'device_category_id' => DeviceCategory::factory(),
            'brand_id' => Brand::factory(),
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'model_number' => strtoupper($this->faker->bothify('??-####')),
            'release_year' => $this->faker->year(),
            'description' => $this->faker->paragraph(),
            'is_active' => true,
        ];
    }
}
