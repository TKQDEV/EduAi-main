<?php

namespace App\Services\Auth;

use App\Exceptions\SocialLoginException;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * Đăng nhập / đăng ký bằng Google (Laravel Socialite): tìm hoặc tạo tài khoản tương ứng.
 */
class GoogleAuthService
{
    public function __construct(private readonly UserRepositoryInterface $users) {}

    /**
     * Chuyển sang trang đồng ý của Google.
     *
     * @throws SocialLoginException chưa cấu hình GOOGLE_CLIENT_ID
     */
    public function redirect(): RedirectResponse
    {
        if (! config('services.google.client_id')) {
            throw new SocialLoginException('Đăng nhập Google chưa được cấu hình (thiếu GOOGLE_CLIENT_ID trong .env).');
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Lấy thông tin từ Google sau callback và trả về tài khoản tương ứng (liên kết hoặc tạo mới).
     *
     * @throws SocialLoginException Google trả lỗi hoặc tài khoản bị khoá
     */
    public function resolveUser(): User
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            throw new SocialLoginException('Không thể đăng nhập bằng Google. Vui lòng thử lại.');
        }

        $user = $this->findOrCreate($googleUser);

        // Email từ Google đã được Google xác thực
        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return $user;
    }

    /**
     * @throws SocialLoginException tài khoản đã liên kết đang bị khoá
     */
    private function findOrCreate(SocialiteUser $googleUser): User
    {
        // Tìm theo google_id trước, sau đó theo email (liên kết với tài khoản đã đăng ký bằng email)
        $user = $this->users->findByGoogleId((string) $googleUser->getId())
            ?? $this->users->findByEmail((string) $googleUser->getEmail());

        if ($user?->isLocked()) {
            throw new SocialLoginException(__('auth.locked'));
        }

        if ($user) {
            return $this->users->forceUpdate($user, [
                'google_id' => $user->google_id ?? $googleUser->getId(),
                'avatar' => $user->avatar ?? $googleUser->getAvatar(),
            ]);
        }

        /** @var User */
        return $this->users->create([
            'name' => $googleUser->getName() ?: $googleUser->getEmail(),
            'email' => $googleUser->getEmail(),
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
        ]);
    }
}
