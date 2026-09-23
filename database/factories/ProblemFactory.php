<?php

namespace Database\Factories;

use App\Models\DeviceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProblemFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);
        return [
            'device_category_id' => DeviceCategory::factory(),
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'short_description' => $this->faker->sentence(),
            'severity_default' => $this->faker->randomElement(['low', 'medium', 'high']),
            'is_active' => true,
        ];
    }
}
