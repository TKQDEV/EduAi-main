<?php

namespace App\Services\Instructor;

use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Services\InstructorStatsService;

/** Trang tổng quan của giảng viên */
class DashboardService
{
    public function __construct(
        private readonly InstructorStatsService $stats,
        private readonly CourseRepositoryInterface $courses,
        private readonly CommentRepositoryInterface $comments,
    ) {}

    /** @return array<string, mixed> */
    public function data(int $instructorId): array
    {
        $year = now()->year;
        $yearSales = $this->stats->byCourse($instructorId, now()->startOfYear());

        // Biểu đồ tròn: 4 khoá doanh thu cao nhất + "Khác"
        $share = $yearSales->take(4)->map(fn ($c) => ['label' => $c->title, 'value' => $c->revenue]);
        if ($yearSales->count() > 4) {
            $share->push(['label' => 'Khác', 'value' => $yearSales->slice(4)->sum('revenue')]);
        }

        $allTime = $this->stats->byCourse($instructorId)->keyBy('course_id');
        $topCourses = $this->courses->topPublishedByStudents($instructorId, 5)
            ->each(fn ($c) => $c->revenue = $allTime->get($c->id)?->revenue ?? 0);

        return [
            'summary' => $this->stats->summary($instructorId),
            'year' => $year,
            'monthly' => $this->stats->monthly($instructorId, $year),
            'share' => $share->values(),
            'latestSales' => $this->stats->sales($instructorId)->take(6),
            'topCourses' => $topCourses,
            'unanswered' => $this->comments->latestUnansweredQuestions($instructorId, 5),
            'unansweredCount' => $this->stats->unansweredQuestionCount($instructorId),
            'attention' => $this->courses->needingAttention($instructorId, 3),
        ];
    }
}
