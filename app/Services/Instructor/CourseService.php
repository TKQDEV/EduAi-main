<?php

namespace App\Services\Instructor;

use App\Models\Course;
use App\Models\Lesson;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Services\CourseManagementService;
use Illuminate\Http\UploadedFile;

/**
 * Khoá học của giảng viên: danh sách + wizard 4 bước
 * (1. Thông tin cơ bản → 2. Nội dung chi tiết → 3. Giáo trình → 4. Giá & xuất bản).
 */
class CourseService
{
    public const STEPS = [
        1 => ['label' => 'Thông tin cơ bản', 'icon' => 'information-circle'],
        2 => ['label' => 'Nội dung chi tiết', 'icon' => 'document-text'],
        3 => ['label' => 'Giáo trình', 'icon' => 'rectangle-stack'],
        4 => ['label' => 'Giá & xuất bản', 'icon' => 'currency'],
    ];

    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly CategoryRepositoryInterface $categories,
        private readonly CourseManagementService $manager,
    ) {}

    /**
     * Dữ liệu trang danh sách: khoá học (phân trang), số khoá theo trạng thái, trạng thái đang lọc.
     *
     * @param  array{q: ?string, status: string}  $filters
     * @return array<string, mixed>
     */
    public function index(int $instructorId, array $filters): array
    {
        $status = $filters['status'];

        return [
            'courses' => $this->courses->paginateForInstructor(
                $instructorId,
                $filters['q'],
                array_key_exists($status, config('eduverse.course_statuses')) ? $status : null,
                10,
            ),
            'counts' => $this->courses->statusCountsForInstructor($instructorId),
            'status' => $status,
        ];
    }

    /** Khoá học mới (chưa lưu) cho bước 1 */
    public function blank(): Course
    {
        return new Course(['level' => 'all', 'language' => 'Tiếng Việt']);
    }

    /**
     * Dữ liệu cho view wizard ở một bước.
     *
     * @return array<string, mixed>
     */
    public function wizard(Course $course, int $step): array
    {
        abort_unless(isset(self::STEPS[$step]), 404);
        abort_if(! $course->exists && $step !== 1, 404);

        $data = [
            'course' => $course,
            'step' => $step,
            'steps' => self::STEPS,
            'readonly' => $course->exists && ! $course->isEditable(),
        ];

        if ($course->exists) {
            $data['checklist'] = $this->manager->checklist($course);
        }

        if ($step === 1) {
            // Danh mục cha, ngay dưới là các danh mục con (thụt lề)
            $all = $this->categories->allForSelect();
            $data['categories'] = [];
            foreach ($all->whereNull('parent_id') as $parent) {
                $data['categories'][$parent->id] = $parent->name;
                foreach ($all->where('parent_id', $parent->id) as $child) {
                    $data['categories'][$child->id] = '— '.$child->name;
                }
            }
        }

        if ($step === 3) {
            $this->courses->loadCurriculumWithQuizCounts($course);
            $data['lessonTypes'] = Lesson::TYPES;
        }

        return $data;
    }

    /**
     * Tạo bản nháp khoá học (bước 1).
     *
     * @param  array<string, mixed>  $data
     */
    public function create(int $instructorId, array $data, ?UploadedFile $thumbnail): Course
    {
        if ($thumbnail) {
            $data['thumbnail'] = $this->manager->storeFile($thumbnail, 'courses/thumbnails');
        }

        return $this->courses->createForInstructor($instructorId, Course::STATUS_DRAFT, $data);
    }

    /**
     * Lưu một bước của wizard (1, 2 hoặc 4).
     *
     * @param  array<string, mixed>  $data
     */
    public function updateStep(Course $course, int $step, array $data, ?UploadedFile $thumbnail = null): Course
    {
        if ($step === 1) {
            // Khoá đã xuất bản: giữ slug cũ để không gãy link đã chia sẻ
            if ($course->isPublished() || empty($data['slug'])) {
                unset($data['slug']);
            }
            if ($thumbnail) {
                $data['thumbnail'] = $this->manager->storeFile($thumbnail, 'courses/thumbnails', $course->thumbnail);
            }
        }

        /** @var Course */
        return $this->courses->update($course, $data);
    }

    /** Xoá mềm, giữ lịch sử đơn hàng (quyền xoá đã kiểm tra ở CourseDestroyRequest) */
    public function delete(Course $course): void
    {
        $this->courses->delete($course);
    }
}
