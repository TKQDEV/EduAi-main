<?php

namespace App\Services\Student;

use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use App\Repositories\Contracts\ReviewRepositoryInterface;

/**
 * Đánh giá khoá học: chỉ khi đã mua, mỗi người 1 đánh giá, sửa được.
 */
class ReviewService
{
    public function __construct(private readonly ReviewRepositoryInterface $reviews) {}

    /**
     * Tạo hoặc cập nhật đánh giá ($review->wasRecentlyCreated cho biết là đánh giá mới).
     *
     * @param  array{rating: int, comment?: ?string}  $data
     */
    public function save(User $user, Course $course, array $data): Review
    {
        // Chỉ ghi các trường có gửi lên (không gửi nhận xét thì giữ nguyên nhận xét cũ)
        return $this->reviews->saveForUserAndCourse($user, $course, array_intersect_key($data, array_flip(['rating', 'comment'])));
    }

    public function delete(User $user, Course $course): void
    {
        $review = $this->reviews->findForUserAndCourse($user, $course);

        if ($review) {
            $this->reviews->delete($review);
        }
    }
}
