<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    public function definition(): array
    {
        return [
            'section_id' => Section::factory(),
            'title' => fake('vi_VN')->sentence(4),
            'type' => 'video',
            'video_source' => 'youtube',
            'video_url' => 'aqz-KE-bpKQ',
            'duration' => fake()->numberBetween(180, 1200),
            'content' => '<p>'.fake('vi_VN')->paragraph().'</p>',
            'is_preview' => false,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }

    public function preview(): static
    {
        return $this->state(fn () => ['is_preview' => true]);
    }

    public function document(): static
    {
        return $this->state(fn () => ['type' => 'document', 'video_source' => null, 'video_url' => null, 'duration' => 300]);
    }

    public function quiz(): static
    {
        return $this->state(fn () => ['type' => 'quiz', 'video_source' => null, 'video_url' => null, 'duration' => 0]);
    }
}
