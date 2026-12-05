<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake('vi_VN')->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => User::ROLE_STUDENT,
            'status' => 'active',
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }

    public function student(): static
    {
        return $this->state(fn () => ['role' => User::ROLE_STUDENT]);
    }

    public function instructor(): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_INSTRUCTOR,
            'headline' => fake()->randomElement(['Senior Developer', 'Chuyên gia dữ liệu', 'Designer 10 năm kinh nghiệm', 'Giảng viên đại học']),
            'bio' => fake('vi_VN')->paragraph(3),
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => User::ROLE_ADMIN]);
    }

    public function locked(): static
    {
        return $this->state(fn () => ['status' => 'locked']);
    }
}
