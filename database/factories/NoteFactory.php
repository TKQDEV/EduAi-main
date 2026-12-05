<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Note>
 */
class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'lesson_id' => Lesson::factory(),
            'timestamp' => fake()->numberBetween(0, 600),
            'content' => fake('vi_VN')->sentence(10),
        ];
    }
}
