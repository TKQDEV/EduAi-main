<?php

namespace App\Models;

use App\Jobs\EmbedCourse;
use App\Support\CatalogCache;
use App\Support\Html;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING = 'pending';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_REJECTED = 'rejected';

    /** Ngưỡng học viên để gắn nhãn "Bán chạy" */
    public const BESTSELLER_THRESHOLD = 10;

    protected $fillable = [
        'category_id', 'title', 'slug', 'thumbnail', 'intro_video', 'short_description', 'description',
        'what_you_learn', 'requirements', 'level', 'language', 'price', 'sale_price', 'sale_ends_at',
    ];

    protected function casts(): array
    {
        return [
            'what_you_learn' => 'array',
            'requirements' => 'array',
            'price' => 'integer',
            'sale_price' => 'integer',
            'is_featured' => 'boolean',
            'rating_avg' => 'float',
            'sale_ends_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Tự sinh slug duy nhất từ tiêu đề (hỗ trợ tiếng Việt có dấu).
        // Khoá đã xuất bản giữ nguyên slug khi đổi tiêu đề để không làm hỏng link đã chia sẻ.
        static::saving(function (Course $course) {
            if (! $course->slug || ($course->isDirty('title') && ! $course->isDirty('slug') && ! $course->isPublished())) {
                $course->slug = static::uniqueSlug($course->title, $course->id);
            }
        });

        // Dữ liệu trang chủ và bộ đếm danh mục phụ thuộc khoá học
        static::saved(fn () => CatalogCache::flush());
        static::deleted(fn () => CatalogCache::flush());

        // Tiêu đề / mô tả thay đổi -> tạo lại embedding cho tìm kiếm thông minh (qua queue)
        static::saved(function (Course $course) {
            if (ai_hooks_enabled() && ($course->wasRecentlyCreated || $course->wasChanged(['title', 'short_description', 'description', 'what_you_learn']))) {
                EmbedCourse::dispatch($course)->afterCommit();
            }
        });
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'khoa-hoc';
        $slug = $base;
        $i = 2;

        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /* ---------------- Quan hệ ---------------- */

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class)->orderBy('sort_order');
    }

    public function lessons(): HasManyThrough
    {
        return $this->hasManyThrough(Lesson::class, Section::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withPivot(['progress_percent', 'completed_at'])
            ->withTimestamps();
    }

    /** Vector embedding phục vụ tìm kiếm thông minh / gợi ý (bảng course_embeddings) */
    public function embedding(): HasOne
    {
        return $this->hasOne(CourseEmbedding::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function visibleReviews(): HasMany
    {
        return $this->reviews()->where('is_hidden', false);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    /* ---------------- Scopes ---------------- */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeFree(Builder $query): Builder
    {
        return $query->where('price', 0);
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('price', '>', 0);
    }

    /** Tìm theo từ khoá trong tên, mô tả ngắn hoặc tên giảng viên */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (! $keyword = trim((string) $keyword)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
                ->orWhere('short_description', 'like', "%{$keyword}%")
                ->orWhereHas('instructor', fn (Builder $u) => $u->where('name', 'like', "%{$keyword}%"));
        });
    }

    /* ---------------- Accessors ---------------- */

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            ! $this->thumbnail => 'https://picsum.photos/seed/'.$this->slug.'/640/360',
            str_starts_with($this->thumbnail, 'http') => $this->thumbnail,
            default => Storage::url($this->thumbnail),
        });
    }

    /** Khuyến mãi còn hiệu lực khi có giá sale thấp hơn giá gốc và chưa hết hạn */
    protected function isOnSale(): Attribute
    {
        return Attribute::get(fn () => ! is_null($this->sale_price)
            && $this->sale_price < $this->price
            && (! $this->sale_ends_at || $this->sale_ends_at->isFuture()));
    }

    /** Giá thực tế học viên phải trả */
    protected function finalPrice(): Attribute
    {
        return Attribute::get(fn () => $this->is_on_sale ? $this->sale_price : $this->price);
    }

    protected function isFree(): Attribute
    {
        return Attribute::get(fn () => $this->final_price === 0);
    }

    protected function isBestseller(): Attribute
    {
        return Attribute::get(fn () => $this->students_count >= self::BESTSELLER_THRESHOLD);
    }

    protected function isNew(): Attribute
    {
        return Attribute::get(fn () => $this->published_at && $this->published_at->gt(now()->subDays(30)));
    }

    /** Mô tả đã làm sạch HTML (chống XSS), dùng với {!! $course->description_html !!} */
    protected function descriptionHtml(): Attribute
    {
        return Attribute::get(fn () => Html::clean($this->description));
    }

    protected function levelLabel(): Attribute
    {
        return Attribute::get(fn () => config('eduverse.levels.'.$this->level, $this->level));
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => config('eduverse.course_statuses.'.$this->status.'.label', $this->status));
    }

    protected function statusColor(): Attribute
    {
        return Attribute::get(fn () => config('eduverse.course_statuses.'.$this->status.'.color', 'gray'));
    }

    /* ---------------- Nghiệp vụ ---------------- */

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    /** Chỉ sửa được khi còn nháp, bị từ chối hoặc đã xuất bản (không sửa khi đang chờ duyệt) */
    public function isEditable(): bool
    {
        return $this->status !== self::STATUS_PENDING;
    }

    /** Cập nhật số bài và tổng thời lượng sau khi thêm/sửa/xoá bài học */
    public function refreshContentStats(): void
    {
        $this->forceFill([
            'lessons_count' => $this->lessons()->count(),
            'total_duration' => (int) $this->lessons()->sum('duration'),
        ])->saveQuietly();
    }

    /** Cập nhật điểm đánh giá trung bình (bỏ qua đánh giá bị ẩn) */
    public function refreshRatingStats(): void
    {
        $stats = $this->visibleReviews()->selectRaw('COUNT(*) as total, AVG(rating) as avg')->first();

        $this->forceFill([
            'reviews_count' => (int) $stats->total,
            'rating_avg' => round((float) $stats->avg, 1),
        ])->saveQuietly();
    }

    public function refreshStudentsCount(): void
    {
        $this->forceFill(['students_count' => $this->enrollments()->count()])->saveQuietly();
    }

    /** Phân bố số sao 5 -> 1 cho biểu đồ ở trang chi tiết: [5 => ['count' => .., 'percent' => ..], ...] */
    public function ratingDistribution(): array
    {
        $counts = $this->visibleReviews()
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');
        $sum = max(1, $counts->sum());

        return collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($star) => [$star => [
            'count' => (int) ($counts[$star] ?? 0),
            'percent' => (int) round(($counts[$star] ?? 0) / $sum * 100),
        ]])->all();
    }
}
