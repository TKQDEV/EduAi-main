<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Giai đoạn 3: RoleMiddleware, chặn tài khoản bị khoá, điều hướng /dashboard.
 */
class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', 'role:admin'])->get('/_test/admin', fn () => 'ok');
        Route::middleware(['web', 'auth', 'role:instructor,admin'])->get('/_test/teach', fn () => 'ok');
    }

    public function test_role_middleware(): void
    {
        $student = User::factory()->create();
        $instructor = User::factory()->instructor()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($student)->get('/_test/admin')->assertForbidden();
        $this->actingAs($student)->get('/_test/teach')->assertForbidden();
        $this->actingAs($instructor)->get('/_test/admin')->assertForbidden();
        $this->actingAs($instructor)->get('/_test/teach')->assertOk();
        $this->actingAs($admin)->get('/_test/admin')->assertOk();
        $this->actingAs($admin)->get('/_test/teach')->assertOk();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/_test/admin')->assertRedirect(route('login'));
    }

    public function test_locked_user_cannot_login(): void
    {
        $user = User::factory()->locked()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_locked_user_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->locked()->create();

        $this->actingAs($user)->get('/profile')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_register_validation_messages_are_vietnamese(): void
    {
        $this->post('/register', ['name' => '', 'email' => 'sai', 'password' => 'abc', 'password_confirmation' => 'xyz'])
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertSame('Vui lòng nhập họ tên.', session('errors')->first('name'));
    }

    public function test_google_redirect_without_config_returns_to_login(): void
    {
        config(['services.google.client_id' => null]);

        $this->get(route('auth.google'))->assertRedirect(route('login'))->assertSessionHas('error');
    }
}
