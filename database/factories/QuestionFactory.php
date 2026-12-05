<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quiz_id' => Quiz::factory(),
            'content' => rtrim(fake('vi_VN')->sentence(8), '.').'?',
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
