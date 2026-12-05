<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = Str::ucfirst(fake('vi_VN')->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'icon' => fake()->randomElement(['code', 'chart-bar', 'swatch', 'megaphone', 'language', 'briefcase']),
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
