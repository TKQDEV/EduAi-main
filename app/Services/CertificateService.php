<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use App\Notifications\CertificateIssuedNotification;
use App\Repositories\Contracts\CertificateRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\QuizAttemptRepositoryInterface;
use App\Repositories\Contracts\QuizRepositoryInterface;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chứng chỉ: cấp khi tiến độ 100% và mọi quiz của khoá đạt pass_score.
 */
class CertificateService
{
    public function __construct(
        private readonly CertificateRepositoryInterface $certificates,
        private readonly EnrollmentRepositoryInterface $enrollments,
        private readonly QuizRepositoryInterface $quizzes,
        private readonly QuizAttemptRepositoryInterface $attempts,
    ) {}

    /**
     * Các điều kiện còn thiếu để nhận chứng chỉ (rỗng = đủ điều kiện).
     *
     * @return list<string>
     */
    public function missingRequirements(User $user, Course $course): array
    {
        $missing = [];
        $enrollment = $this->enrollments->findForUserAndCourse($user, $course);

        if (! $enrollment) {
            return ['Bạn chưa đăng ký khoá học này.'];
        }

        if ($enrollment->progress_percent < 100) {
            $missing[] = "Hoàn thành tất cả bài học (hiện tại {$enrollment->progress_percent}%).";
        }

        $quizIds = $this->quizzes->idsForCourse($course);
        $passed = $this->attempts->countPassedQuizzes($user, $quizIds);

        if ($passed < count($quizIds)) {
            $missing[] = 'Đạt tất cả bài trắc nghiệm ('.$passed.'/'.count($quizIds).' bài đã đạt).';
        }

        return $missing;
    }

    /** Cấp chứng chỉ nếu đủ điều kiện (không cấp trùng). Trả về chứng chỉ mới cấp, null nếu chưa đủ / đã có. */
    public function issueIfEligible(User $user, Course $course): ?Certificate
    {
        if ($this->missingRequirements($user, $course)) {
            return null;
        }

        $certificate = $this->certificates->firstOrCreateFor($user, $course);

        if (! $certificate->wasRecentlyCreated) {
            return null;
        }

        $user->notify(new CertificateIssuedNotification($certificate));

        return $certificate;
    }

    /**
     * Chứng chỉ của học viên (trang "Chứng chỉ của tôi").
     *
     * @return Collection<int, Certificate>
     */
    public function listFor(User $user): Collection
    {
        return $this->certificates->listForUser($user);
    }

    /** Chứng chỉ kèm học viên + khoá học + giảng viên (trang xem chứng chỉ) */
    public function detail(Certificate $certificate): Certificate
    {
        return $this->certificates->loadDetails($certificate);
    }

    /** Tra cứu chứng chỉ công khai theo mã (mã không phải UUID -> không tìm) */
    public function findForVerification(?string $code): ?Certificate
    {
        return $code !== null && Str::isUuid($code) ? $this->certificates->findForVerification($code) : null;
    }

    /** File PDF chứng chỉ A4 ngang, có mã QR dẫn tới trang xác minh công khai */
    public function pdf(Certificate $certificate): \Barryvdh\DomPDF\PDF
    {
        $this->certificates->loadDetails($certificate);

        $qr = base64_encode(QrCode::format('svg')->size(220)->margin(0)->errorCorrection('M')->generate($certificate->verifyUrl()));

        return Pdf::loadView('pdf.certificate', [
            'certificate' => $certificate,
            'qr' => 'data:image/svg+xml;base64,'.$qr,
        ])
            ->setPaper('a4', 'landscape')
            ->setOption(['defaultFont' => 'DejaVu Sans', 'isFontSubsettingEnabled' => true, 'isRemoteEnabled' => false]);
    }

    /** Tải PDF chứng chỉ, tên file theo tên khoá học */
    public function download(Certificate $certificate): Response
    {
        $pdf = $this->pdf($certificate);

        return $pdf->download('chung-chi-'.Str::slug($certificate->course->title).'.pdf');
    }
}
