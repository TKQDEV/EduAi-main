<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    /** Video YouTube công khai dùng làm nội dung mẫu (thay bằng video bài giảng thật khi triển khai) */
    private const VIDEOS = ['aqz-KE-bpKQ', 'eRsGyueVLvQ', 'R6MlUcmOul8'];

    /** Gán khoá học vào danh mục con theo từ khoá trong tên */
    private const SUBCATEGORY_BY_KEYWORD = [
        'Laravel' => 'backend', 'ReactJS' => 'frontend', 'HTML, CSS' => 'frontend',
        'Flutter' => 'flutter', 'React Native' => 'react-native', 'Android' => 'android',
        'Python cho Data' => 'phan-tich-du-lieu', 'SQL' => 'phan-tich-du-lieu', 'Machine Learning' => 'machine-learning',
        'UI/UX' => 'uiux', 'Photoshop' => 'do-hoa', 'nhận diện' => 'do-hoa',
        'Facebook Ads' => 'quang-cao-truc-tuyen', 'Content Marketing' => 'content-seo', 'SEO' => 'content-seo',
        'Tiếng Anh' => 'tieng-anh', 'IELTS' => 'tieng-anh', 'Tiếng Nhật' => 'tieng-nhat',
        'Khởi nghiệp' => 'khoi-nghiep', 'tài chính' => 'tai-chinh', 'bán hàng' => 'ban-hang',
        'thời gian' => 'nang-suat', 'thuyết trình' => 'ky-nang-mem', 'phản biện' => 'ky-nang-mem',
    ];

    public function run(): void
    {
        $instructors = User::where('role', User::ROLE_INSTRUCTOR)->orderBy('id')->get();
        $categories = Category::pluck('id', 'slug');
        $quizBank = require database_path('seeders/data/quizzes.php');

        foreach (require database_path('seeders/data/courses.php') as $i => $data) {
            // Ngày xuất bản rải trong 12 tháng; 3 khoá gần nhất có nhãn "Mới"
            $publishedAt = $i % 8 === 7
                ? now()->subDays(fake()->numberBetween(2, 25))
                : now()->subDays(fake()->numberBetween(60, 365));

            $course = $this->createCourse($data, [
                'instructor_id' => $instructors[$data['instructor']]->id,
                'category_id' => $categories[$this->subcategoryFor($data['title'])] ?? $categories[$data['category']],
                'status' => Course::STATUS_PUBLISHED,
                'is_featured' => $data['featured'] ?? false,
                'published_at' => $publishedAt,
                'created_at' => $publishedAt->copy()->subDays(10),
                // Một số khoá có khuyến mãi kết thúc trong vài ngày để hiện đồng hồ đếm ngược
                'sale_ends_at' => $data['sale'] && $i % 3 === 0 ? now()->addDays(fake()->numberBetween(2, 6))->endOfDay() : null,
            ]);

            $this->createFinalQuiz($course, $quizBank[$data['category']]);
        }

        $this->seedUnpublishedCourses($instructors->first(), $categories);
    }

    /** Khoá học ở các trạng thái khác để demo quy trình duyệt */
    private function seedUnpublishedCourses(User $instructor, $categories): void
    {
        $base = [
            'level' => 'intermediate', 'price' => 899000, 'sale' => 449000,
            'learn' => ['Nắm vững Composition API', 'Quản lý state với Pinia', 'Xây dựng SPA hoàn chỉnh'],
            'requirements' => ['Biết JavaScript ES6'],
            'sections' => [
                'Bắt đầu với Vue 3' => ['Giới thiệu Vue 3 và Vite', 'Template syntax', 'Component và props'],
                'Composition API' => ['ref và reactive', 'computed và watch', 'Composable'],
            ],
        ];

        $this->createCourse($base + [
            'title' => 'Vue.js 3 và Pinia: Xây dựng ứng dụng SPA',
            'short' => 'Học Vue 3 hiện đại với Composition API, Vue Router và Pinia qua dự án thực tế.',
        ], [
            'instructor_id' => $instructor->id, 'category_id' => $categories['frontend'],
            'status' => Course::STATUS_PENDING,
        ]);

        $this->createCourse($base + [
            'title' => 'Node.js và Express: Xây dựng REST API',
            'short' => 'Thiết kế và xây dựng REST API bảo mật với Node.js, Express và MongoDB.',
        ], [
            'instructor_id' => $instructor->id, 'category_id' => $categories['backend'],
            'status' => Course::STATUS_DRAFT,
        ]);

        $this->createCourse($base + [
            'title' => 'Docker cho lập trình viên',
            'short' => 'Đóng gói và triển khai ứng dụng với Docker và Docker Compose.',
        ], [
            'instructor_id' => $instructor->id, 'category_id' => $categories['backend'],
            'status' => Course::STATUS_REJECTED,
            'reject_reason' => 'Video chương 2 bị mất tiếng và phần mô tả khoá học còn sơ sài. Vui lòng bổ sung rồi gửi duyệt lại.',
        ]);
    }

    private function createCourse(array $data, array $attributes): Course
    {
        $course = new Course([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
            'thumbnail' => 'https://picsum.photos/seed/'.Str::slug($data['title']).'/640/360',
            'intro_video' => fake()->randomElement(self::VIDEOS),
            'short_description' => $data['short'],
            'description' => $this->description($data),
            'what_you_learn' => $data['learn'],
            'requirements' => $data['requirements'],
            'level' => $data['level'],
            'price' => $data['price'],
            'sale_price' => $data['sale'],
        ]);
        $course->forceFill($attributes)->save();

        $sectionOrder = 0;
        foreach ($data['sections'] as $sectionTitle => $lessons) {
            $section = $course->sections()->create([
                'title' => $sectionTitle,
                'sort_order' => ++$sectionOrder,
            ]);

            foreach ($lessons as $j => $lessonTitle) {
                $this->createLesson($section, $lessonTitle, $j + 1, preview: $sectionOrder === 1 && $j < 2);
            }
        }

        return $course;
    }

    private function createLesson(Section $section, string $title, int $order, bool $preview): Lesson
    {
        $isDocument = str_starts_with($title, 'Tài liệu:');

        return $section->lessons()->create([
            'title' => $title,
            'type' => $isDocument ? 'document' : 'video',
            'video_source' => $isDocument ? null : 'youtube',
            'video_url' => $isDocument ? null : fake()->randomElement(self::VIDEOS),
            'duration' => $isDocument ? 300 : fake()->numberBetween(4, 18) * 60 + fake()->numberBetween(0, 59),
            'content' => $isDocument ? $this->documentContent($title) : '<p>Trong bài học <strong>'.e($title).'</strong>, chúng ta sẽ đi từ khái niệm đến ví dụ minh hoạ cụ thể. Hãy xem hết video, ghi chú những ý quan trọng và đặt câu hỏi ở tab Hỏi đáp nếu có thắc mắc.</p>',
            'is_preview' => $preview,
            'sort_order' => $order,
        ]);
    }

    /** Chương cuối: bài quiz tổng kết dùng ngân hàng câu hỏi của danh mục */
    private function createFinalQuiz(Course $course, array $questions): void
    {
        $section = $course->sections()->create([
            'title' => 'Kiểm tra cuối khoá',
            'sort_order' => $course->sections()->max('sort_order') + 1,
        ]);

        $lesson = $section->lessons()->create([
            'title' => 'Bài kiểm tra tổng kết',
            'type' => 'quiz',
            'duration' => 0,
            'content' => '<p>Hoàn thành bài kiểm tra với số điểm tối thiểu 70% để nhận chứng chỉ.</p>',
            'sort_order' => 1,
        ]);

        $quiz = new Quiz(['pass_score' => 70, 'time_limit' => 10]);
        $quiz->lesson()->associate($lesson)->save();

        foreach ($questions as $k => [$content, $answers, $correct, $explanation]) {
            $question = new Question(['content' => $content, 'explanation' => $explanation, 'sort_order' => $k + 1]);
            $question->quiz()->associate($quiz)->save();

            foreach ($answers as $a => $answerText) {
                $answer = new Answer(['content' => $answerText, 'is_correct' => $a === $correct]);
                $answer->question()->associate($question)->save();
            }
        }
    }

    private function subcategoryFor(string $title): ?string
    {
        foreach (self::SUBCATEGORY_BY_KEYWORD as $keyword => $slug) {
            if (str_contains($title, $keyword)) {
                return $slug;
            }
        }

        return null;
    }

    private function description(array $data): string
    {
        $items = collect($data['learn'])->map(fn ($l) => '<li>'.e($l).'</li>')->implode('');

        return '<p>'.e($data['short']).'</p>'
            .'<p>Khoá học được thiết kế theo lộ trình từ dễ đến khó, mỗi bài học ngắn gọn kèm ví dụ thực tế và bài tập để bạn áp dụng ngay. Sau khi hoàn thành, bạn sẽ nhận chứng chỉ có mã xác minh công khai.</p>'
            .'<h3>Khoá học dành cho ai?</h3><ul><li>Người mới muốn học bài bản từ đầu</li><li>Người đã có nền tảng muốn hệ thống lại kiến thức</li><li>Sinh viên chuẩn bị đi thực tập, đi làm</li></ul>'
            .'<h3>Nội dung nổi bật</h3><ul>'.$items.'</ul>';
    }

    private function documentContent(string $title): string
    {
        $topic = trim(Str::after($title, 'Tài liệu:'));

        return '<h2>'.e($topic).'</h2>'
            .'<p>Đây là tài liệu tham khảo đi kèm khoá học. Bạn nên đọc kỹ và lưu lại để tra cứu khi cần.</p>'
            .'<h3>Nội dung chính</h3><ol><li>Tổng hợp kiến thức trọng tâm của chương.</li><li>Các lỗi thường gặp và cách khắc phục.</li><li>Bài tập tự luyện kèm gợi ý.</li></ol>'
            .'<blockquote>Mẹo: hãy thực hành ngay sau khi đọc để ghi nhớ lâu hơn.</blockquote>';
    }
}
