<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;

class CertificatePolicy
{
    /** Chủ chứng chỉ hoặc quản trị viên mới xem / tải được chứng chỉ (trang xác minh công khai không qua đây) */
    public function view(User $user, Certificate $certificate): bool
    {
        return $certificate->user_id === $user->id || $user->isAdmin();
    }
}
