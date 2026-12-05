<?php

namespace Database\Factories;

use App\Models\InstructorRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstructorRequest>
 */
class InstructorRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'expertise' => fake()->randomElement(['Lập trình Web', 'Thiết kế đồ hoạ', 'Marketing số', 'Tiếng Anh giao tiếp']),
            'experience' => fake('vi_VN')->paragraph(),
            'status' => 'pending',
        ];
    }
}
