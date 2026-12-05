<?php

namespace App\Repositories\Eloquent;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use App\Repositories\Contracts\CertificateRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CertificateRepository extends BaseRepository implements CertificateRepositoryInterface
{
    protected function model(): string
    {
        return Certificate::class;
    }

    public function findForUserAndCourse(User $user, Course $course): ?Certificate
    {
        return Certificate::where('user_id', $user->id)->where('course_id', $course->id)->first();
    }

    public function firstOrCreateFor(User $user, Course $course): Certificate
    {
        return Certificate::firstOrCreate(['user_id' => $user->id, 'course_id' => $course->id]);
    }

    public function listForUser(User $user): Collection
    {
        return $user->certificates()
            ->with('course:id,title,slug,thumbnail,instructor_id', 'course.instructor:id,name')
            ->latest('issued_at')
            ->get();
    }

    public function codesByCourse(User $user): array
    {
        return $user->certificates()->pluck('code', 'course_id')->all();
    }

    public function findForVerification(string $code): ?Certificate
    {
        return Certificate::with('user:id,name', 'course:id,title,slug,instructor_id', 'course.instructor:id,name')
            ->where('code', $code)
            ->first();
    }

    public function loadDetails(Certificate $certificate): Certificate
    {
        return $certificate->loadMissing('user', 'course.instructor');
    }
}
