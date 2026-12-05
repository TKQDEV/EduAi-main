<?php

namespace App\Services\Frontend;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

/**
 * Hồ sơ tài khoản: cập nhật thông tin, xoá tài khoản.
 */
class ProfileService
{
    public function __construct(private readonly UserRepositoryInterface $users) {}

    /**
     * Cập nhật họ tên / email. Đổi email -> phải xác thực lại.
     *
     * @param  array{name: string, email: string}  $data
     */
    public function update(User $user, array $data): User
    {
        if ($data['email'] !== $user->email) {
            $data['email_verified_at'] = null;
        }

        return $this->users->forceUpdate($user, $data);
    }

    /** Xoá (mềm) tài khoản. Controller đăng xuất trước khi gọi. */
    public function delete(User $user): void
    {
        $this->users->delete($user);
    }
}
