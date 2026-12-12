<?php

namespace App\Providers;

use App\Repositories\Contracts;
use App\Repositories\Eloquent;
use Illuminate\Support\ServiceProvider;

/**
 * Gắn interface repository với cài đặt Eloquent. Service chỉ phụ thuộc interface,
 * nên có thể đổi nguồn dữ liệu (hoặc giả lập khi test) mà không sửa service.
 */
class RepositoryServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    public array $bindings = [
        Contracts\AiUsageLogRepositoryInterface::class => Eloquent\AiUsageLogRepository::class,
        Contracts\BannerRepositoryInterface::class => Eloquent\BannerRepository::class,
        Contracts\CartRepositoryInterface::class => Eloquent\CartRepository::class,
        Contracts\CategoryRepositoryInterface::class => Eloquent\CategoryRepository::class,
        Contracts\CertificateRepositoryInterface::class => Eloquent\CertificateRepository::class,
        Contracts\CommentRepositoryInterface::class => Eloquent\CommentRepository::class,
        Contracts\CouponRepositoryInterface::class => Eloquent\CouponRepository::class,
        Contracts\CourseEmbeddingRepositoryInterface::class => Eloquent\CourseEmbeddingRepository::class,
        Contracts\CourseRepositoryInterface::class => Eloquent\CourseRepository::class,
        Contracts\EnrollmentRepositoryInterface::class => Eloquent\EnrollmentRepository::class,
        Contracts\InstructorRequestRepositoryInterface::class => Eloquent\InstructorRequestRepository::class,
        Contracts\LanguageRepositoryInterface::class => Eloquent\LanguageRepository::class,
        Contracts\TranslationRepositoryInterface::class => Eloquent\TranslationRepository::class,
        Contracts\LessonProgressRepositoryInterface::class => Eloquent\LessonProgressRepository::class,
        Contracts\LessonRepositoryInterface::class => Eloquent\LessonRepository::class,
        Contracts\NoteRepositoryInterface::class => Eloquent\NoteRepository::class,
        Contracts\NotificationRepositoryInterface::class => Eloquent\NotificationRepository::class,
        Contracts\OrderRepositoryInterface::class => Eloquent\OrderRepository::class,
        Contracts\OrderItemRepositoryInterface::class => Eloquent\OrderItemRepository::class,
        Contracts\QuestionRepositoryInterface::class => Eloquent\QuestionRepository::class,
        Contracts\QuizAttemptRepositoryInterface::class => Eloquent\QuizAttemptRepository::class,
        Contracts\QuizRepositoryInterface::class => Eloquent\QuizRepository::class,
        Contracts\ReviewRepositoryInterface::class => Eloquent\ReviewRepository::class,
        Contracts\SectionRepositoryInterface::class => Eloquent\SectionRepository::class,
        Contracts\SettingRepositoryInterface::class => Eloquent\SettingRepository::class,
        Contracts\UserRepositoryInterface::class => Eloquent\UserRepository::class,
        Contracts\WishlistRepositoryInterface::class => Eloquent\WishlistRepository::class,
    ];
}
