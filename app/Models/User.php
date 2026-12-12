<?php

namespace App\Models;

use App\Services\Localization\LocaleResolver;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable implements MustVerifyEmail, HasLocalePreference
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public const ROLE_STUDENT = 'student';

    public const ROLE_INSTRUCTOR = 'instructor';

    public const ROLE_ADMIN = 'admin';

    public const ROLES = [
        self::ROLE_STUDENT => 'Học viên',
        self::ROLE_INSTRUCTOR => 'Giảng viên',
        self::ROLE_ADMIN => 'Quản trị viên',
    ];

    /**
     * role và status KHÔNG nằm trong fillable để người dùng không tự nâng quyền qua form hồ sơ.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'headline',
        'bio',
        'phone',
        'google_id',
        'preferred_locale',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /* ---------------- Vai trò ---------------- */

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isInstructor(): bool
    {
        return $this->role === self::ROLE_INSTRUCTOR;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isLocked(): bool
    {
        return $this->status === 'locked';
    }

    /* ---------------- Accessors ---------------- */

    /** Ảnh đại diện: URL ngoài giữ nguyên, file upload lấy từ storage. */
    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn() => match (true) {
            ! $this->avatar => null,
            str_starts_with($this->avatar, 'http') => $this->avatar,
            default => Storage::url($this->avatar),
        });
    }

    protected function roleLabel(): Attribute
    {
        return Attribute::get(fn() => self::ROLES[$this->role] ?? $this->role);
    }

    /* ---------------- Quan hệ ---------------- */

    /** Khoá học do giảng viên tạo */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /** Khoá học đã ghi danh (học viên) */
    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot(['progress_percent', 'completed_at', 'last_lesson_id'])
            ->withTimestamps();
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'wishlists')->withTimestamps();
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function instructorRequests(): HasMany
    {
        return $this->hasMany(InstructorRequest::class);
    }

    /** Doanh thu từ các đơn đã thanh toán (dùng cho giảng viên) */
    public function soldItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'instructor_id');
    }

    /* ---------------- Tiện ích ---------------- */

    public function hasEnrolled(Course|int $course): bool
    {
        $courseId = $course instanceof Course ? $course->id : $course;

        return $this->enrollments()->where('course_id', $courseId)->exists();
    }

    /**
     * Locale used by queued and database notifications.
     */
    public function preferredLocale(): ?string
    {
        return app(LocaleResolver::class)->forUser($this);
    }
    public function preferredLanguage(): BelongsTo
    {
        return $this->belongsTo(
            Language::class,
            'preferred_locale',
            'locale'
        );
    }
}
