<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        $title = 'Khoá học '.fake('vi_VN')->unique()->words(4, true);
        $price = fake()->randomElement([299000, 499000, 699000, 999000, 1299000]);

        return [
            'instructor_id' => User::factory()->instructor(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'short_description' => fake('vi_VN')->sentence(15),
            'description' => '<p>'.implode('</p><p>', fake('vi_VN')->paragraphs(3)).'</p>',
            'what_you_learn' => fake('vi_VN')->sentences(4),
            'requirements' => fake('vi_VN')->sentences(2),
            'level' => fake()->randomElement(['beginner', 'intermediate', 'advanced', 'all']),
            'price' => $price,
            'sale_price' => fake()->boolean(60) ? (int) ($price * 0.5) : null,
            'status' => Course::STATUS_PUBLISHED,
            'published_at' => now()->subDays(fake()->numberBetween(1, 300)),
        ];
    }

    public function free(): static
    {
        return $this->state(fn () => ['price' => 0, 'sale_price' => null]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => Course::STATUS_DRAFT, 'published_at' => null]);
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => Course::STATUS_PENDING, 'published_at' => null]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
