<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Review;
use Illuminate\Database\Seeder;

/** Chỉ học viên đã ghi danh và học từ 20% trở lên mới đánh giá (đúng quy tắc nghiệp vụ). */
class ReviewSeeder extends Seeder
{
    private const COMMENTS = [
        5 => [
            'Khoá học rất chất lượng, giảng viên giảng dễ hiểu, ví dụ thực tế. Mình đã áp dụng được ngay vào công việc.',
            'Nội dung bài bản, đi từ cơ bản đến nâng cao. Rất đáng tiền, sẽ giới thiệu cho bạn bè.',
            'Thầy/cô trả lời hỏi đáp rất nhiệt tình. Học xong mình tự tin hơn hẳn.',
            'Video rõ nét, âm thanh tốt, bài tập sát thực tế. 10 điểm!',
            'Mình là người mới hoàn toàn nhưng vẫn theo kịp. Cảm ơn giảng viên rất nhiều.',
        ],
        4 => [
            'Khoá học tốt, nội dung đầy đủ. Mong có thêm bài tập nâng cao.',
            'Giảng viên dạy dễ hiểu, tuy nhiên một vài video hơi dài.',
            'Kiến thức hữu ích, phần dự án cuối khoá rất hay.',
            'Đáng học, nếu có thêm tài liệu PDF tóm tắt thì tuyệt vời.',
        ],
        3 => [
            'Nội dung ổn nhưng phần cuối hơi vội, cần giải thích kỹ hơn.',
            'Phù hợp người mới, người đã có nền tảng có thể thấy hơi cơ bản.',
        ],
        2 => ['Một số bài chưa cập nhật phiên bản mới, mong giảng viên bổ sung.'],
    ];

    public function run(): void
    {
        $enrollments = Enrollment::where('progress_percent', '>=', 20)->get();

        foreach ($enrollments as $enrollment) {
            if (! fake()->boolean(75)) {
                continue;
            }

            // Nghiêng về 4-5 sao như thực tế
            $rating = fake()->randomElement([5, 5, 5, 5, 4, 4, 4, 3, 2]);
            $date = $enrollment->created_at->copy()->addDays(fake()->numberBetween(3, 30))->min(now());

            $review = new Review([
                'user_id' => $enrollment->user_id,
                'course_id' => $enrollment->course_id,
                'rating' => $rating,
                'comment' => fake()->randomElement(self::COMMENTS[$rating]),
            ]);
            $review->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
        }

        // 1 đánh giá vi phạm đã bị ẩn để demo chức năng kiểm duyệt
        $spam = Enrollment::whereDoesntHave('user.reviews', fn ($q) => $q->whereColumn('reviews.course_id', 'enrollments.course_id'))->first();
        if ($spam) {
            $review = new Review([
                'user_id' => $spam->user_id,
                'course_id' => $spam->course_id,
                'rating' => 1,
                'comment' => 'Vào link này để nhận khoá học miễn phí!!! bit.ly/xxxxx',
            ]);
            $review->forceFill(['is_hidden' => true])->save();
        }
    }
}
