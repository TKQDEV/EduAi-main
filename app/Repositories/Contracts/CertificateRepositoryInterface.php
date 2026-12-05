<?php

namespace App\Repositories\Contracts;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Truy vấn dữ liệu Certificate.
 */
interface CertificateRepositoryInterface extends BaseRepositoryInterface
{
    /** Chứng chỉ của người dùng cho khoá học (null nếu chưa được cấp) */
    public function findForUserAndCourse(User $user, Course $course): ?Certificate;

    /** Lấy hoặc tạo chứng chỉ của học viên cho khoá học (không cấp trùng) */
    public function firstOrCreateFor(User $user, Course $course): Certificate;

    /**
     * Chứng chỉ của học viên, mới cấp trước (kèm khoá học + giảng viên).
     *
     * @return Collection<int, Certificate>
     */
    public function listForUser(User $user): Collection;

    /**
     * Mã chứng chỉ theo khoá học của học viên.
     *
     * @return array<int, string> course_id => code
     */
    public function codesByCourse(User $user): array;

    /** Tìm chứng chỉ theo mã để xác minh công khai */
    public function findForVerification(string $code): ?Certificate;

    /** Nạp học viên + khoá học + giảng viên (nếu chưa nạp) */
    public function loadDetails(Certificate $certificate): Certificate;
}
