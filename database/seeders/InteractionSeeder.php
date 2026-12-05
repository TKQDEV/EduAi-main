<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\Comment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\InstructorRequest;
use App\Models\Note;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;

class InteractionSeeder extends Seeder
{
    private const QUESTIONS = [
        'Em làm theo video nhưng bị lỗi ở bước cuối, thầy có thể giải thích lại giúp em được không ạ?',
        'Phần này có tài liệu đọc thêm nào không ạ?',
        'Cho em hỏi khi nào nên dùng cách này thay vì cách ở bài trước?',
        'Ví dụ trong video có áp dụng được cho dự án thực tế không ạ?',
        'Em chưa hiểu lắm đoạn giữa video, mong thầy/cô giải thích thêm.',
    ];

    private const ANSWERS = [
        'Chào em, em kiểm tra lại cấu hình ở bước 2 nhé, thường lỗi do thiếu một dòng cấu hình. Nếu vẫn lỗi em gửi ảnh chụp màn hình lên đây.',
        'Câu hỏi rất hay! Em có thể xem thêm phần tài liệu đính kèm ở cuối chương.',
        'Tuỳ trường hợp em nhé: dữ liệu nhỏ thì cách trước đơn giản hơn, dữ liệu lớn thì nên dùng cách này để tối ưu hiệu năng.',
        'Hoàn toàn áp dụng được em ạ, ở chương cuối thầy sẽ làm dự án thực tế dùng đúng kỹ thuật này.',
    ];

    public function run(): void
    {
        $this->seedQuestions();
        $this->seedDemoStudentData();
        $this->seedInstructorRequests();
    }

    /** Hỏi đáp: học viên hỏi, giảng viên trả lời */
    private function seedQuestions(): void
    {
        $enrollments = Enrollment::with('course.sections.lessons', 'course')->where('progress_percent', '>', 0)->inRandomOrder()->limit(40)->get();

        foreach ($enrollments as $enrollment) {
            $lesson = $enrollment->course->sections->flatMap->lessons->where('type', 'video')->first();
            if (! $lesson) {
                continue;
            }

            $date = $enrollment->created_at->copy()->addDays(fake()->numberBetween(1, 10))->min(now());
            $question = new Comment(['user_id' => $enrollment->user_id, 'lesson_id' => $lesson->id, 'content' => fake()->randomElement(self::QUESTIONS)]);
            $question->forceFill(['created_at' => $date, 'updated_at' => $date])->save();

            // 70% câu hỏi đã được giảng viên trả lời
            if (fake()->boolean(70)) {
                $replyAt = $date->copy()->addHours(fake()->numberBetween(2, 48))->min(now());
                $reply = new Comment([
                    'user_id' => $enrollment->course->instructor_id,
                    'lesson_id' => $lesson->id,
                    'parent_id' => $question->id,
                    'content' => fake()->randomElement(self::ANSWERS),
                ]);
                $reply->forceFill(['created_at' => $replyAt, 'updated_at' => $replyAt])->save();
            }
        }
    }

    /** Ghi chú, yêu thích và giỏ hàng cho học viên demo */
    private function seedDemoStudentData(): void
    {
        $demo = User::where('email', 'student@eduverse.test')->first();
        $enrolledIds = $demo->enrollments()->pluck('course_id');

        $laravel = Course::where('title', 'like', 'Laravel%')->with('sections.lessons')->first();
        $lessons = $laravel->sections->flatMap->lessons->where('type', 'video')->values();
        foreach ([[0, 95, 'Laravel dùng kiến trúc MVC, request đi qua route -> middleware -> controller.'],
            [1, 240, 'Lệnh tạo dự án: composer create-project laravel/laravel'],
            [4, 410, 'Nhớ dùng Form Request để tách validation khỏi controller.']] as [$idx, $time, $content]) {
            Note::create(['user_id' => $demo->id, 'lesson_id' => $lessons[$idx]->id, 'timestamp' => $time, 'content' => $content]);
        }

        $others = Course::published()->whereNotIn('id', $enrolledIds)->where('price', '>', 0)->inRandomOrder()->limit(5)->get();
        foreach ($others->take(3) as $course) {
            Wishlist::create(['user_id' => $demo->id, 'course_id' => $course->id]);
        }
        foreach ($others->slice(3) as $course) {
            Cart::create(['user_id' => $demo->id, 'course_id' => $course->id]);
        }
    }

    /** Đơn xin làm giảng viên: 2 chờ duyệt, 1 bị từ chối */
    private function seedInstructorRequests(): void
    {
        $students = User::where('role', User::ROLE_STUDENT)->where('email', '!=', 'student@eduverse.test')->inRandomOrder()->limit(3)->get();

        $requests = [
            ['Lập trình Python', 'Lập trình viên Python 5 năm, từng dạy tại trung tâm tin học.', 'pending', null],
            ['Thiết kế đồ hoạ', 'Freelancer thiết kế 4 năm, có portfolio trên Behance.', 'pending', null],
            ['Chứng khoán', 'Tự đầu tư chứng khoán 2 năm.', 'rejected', 'Hồ sơ chưa thể hiện kinh nghiệm giảng dạy và chứng chỉ chuyên môn. Bạn có thể bổ sung và gửi lại.'],
        ];

        foreach ($students as $i => $student) {
            [$expertise, $experience, $status, $note] = $requests[$i];
            $request = new InstructorRequest([
                'user_id' => $student->id,
                'expertise' => $expertise,
                'experience' => $experience,
                'cv_url' => 'https://www.linkedin.com/in/demo-'.$student->id,
            ]);
            $request->forceFill([
                'status' => $status,
                'note' => $note,
                'reviewed_at' => $status === 'pending' ? null : now()->subDays(3),
            ])->save();
        }
    }
}
