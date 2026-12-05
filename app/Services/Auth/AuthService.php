<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Nghiệp vụ tài khoản: đăng ký, mật khẩu (đổi / quên / đặt lại / xác nhận), xác thực email.
 * Đăng nhập / đăng xuất và session vẫn do controller Breeze xử lý.
 */
class AuthService
{
    public function __construct(private readonly UserRepositoryInterface $users) {}

    /**
     * Đăng ký tài khoản học viên. Sự kiện Registered sẽ gửi email xác thực.
     *
     * @param  array{name: string, email: string, password: string}  $data
     */
    public function register(array $data): User
    {
        /** @var User $user */
        $user = $this->users->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'], // cast 'hashed' tự mã hoá bcrypt
        ]);

        event(new Registered($user));

        return $user;
    }

    public function updatePassword(User $user, string $password): void
    {
        $this->users->update($user, ['password' => Hash::make($password)]);
    }

    /**
     * Gửi link đặt lại mật khẩu.
     *
     * @return string thông báo thành công
     *
     * @throws ValidationException không gửi được (email không tồn tại, gửi quá nhanh...)
     */
    public function sendResetLink(string $email): string
    {
        $status = Password::sendResetLink(['email' => $email]);

        if ($status !== Password::RESET_LINK_SENT) {
            throw ValidationException::withMessages(['email' => __($status)]);
        }

        return __($status);
    }

    /**
     * Đặt lại mật khẩu bằng token.
     *
     * @param  array<string, mixed>  $credentials  email, password, password_confirmation, token
     * @return string thông báo thành công
     *
     * @throws ValidationException token / email không hợp lệ
     */
    public function resetPassword(array $credentials): string
    {
        $status = Password::reset($credentials, function (User $user) use ($credentials) {
            $this->users->forceUpdate($user, [
                'password' => Hash::make($credentials['password']),
                'remember_token' => Str::random(60),
            ]);

            event(new PasswordReset($user));
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['email' => __($status)]);
        }

        return __($status);
    }

    /**
     * @throws ValidationException mật khẩu không đúng
     */
    public function confirmPassword(User $user, string $password): void
    {
        if (! Auth::guard('web')->validate(['email' => $user->email, 'password' => $password])) {
            throw ValidationException::withMessages(['password' => __('auth.password')]);
        }
    }

    /** Đánh dấu email đã xác thực (bỏ qua nếu đã xác thực trước đó) */
    public function verifyEmail(User $user): void
    {
        if (! $user->hasVerifiedEmail() && $user->markEmailAsVerified()) {
            event(new Verified($user));
        }
    }

    /** Gửi lại email xác thực nếu chưa xác thực */
    public function resendVerification(User $user): void
    {
        if (! $user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();
        }
    }
}
