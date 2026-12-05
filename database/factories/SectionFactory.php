<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Section>
 */
class SectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => 'Chương '.fake()->numberBetween(1, 9).': '.fake('vi_VN')->words(3, true),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
