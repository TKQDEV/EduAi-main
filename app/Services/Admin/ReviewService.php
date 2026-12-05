<?php

namespace App\Services\Admin;

use App\Models\Review;
use App\Repositories\Contracts\ReviewRepositoryInterface;

/**
 * Kiểm duyệt đánh giá: ẩn / hiện / xoá đánh giá vi phạm.
 */
class ReviewService
{
    public function __construct(private readonly ReviewRepositoryInterface $reviews) {}

    /**
     * @param  array{q: string, visibility: string, rating: int}  $filters
     * @return array<string, mixed>
     */
    public function index(array $filters): array
    {
        return [
            'reviews' => $this->reviews->paginateForAdmin([
                'q' => $filters['q'],
                'hidden' => match ($filters['visibility']) {
                    'hidden' => true,
                    'visible' => false,
                    default => null,
                },
                'rating' => $filters['rating'] >= 1 && $filters['rating'] <= 5 ? $filters['rating'] : null,
            ]),
            'visibility' => $filters['visibility'],
            'rating' => $filters['rating'],
            'hiddenCount' => $this->reviews->countHidden(),
        ];
    }

    /** Ẩn / hiện. is_hidden không nằm trong $fillable (học viên không được tự ẩn/hiện) nên ghi bằng forceSave. */
    public function toggle(Review $review): Review
    {
        /** @var Review */
        return $this->reviews->forceSave($review, ['is_hidden' => ! $review->is_hidden]);
    }

    public function delete(Review $review): void
    {
        $this->reviews->delete($review);
    }
}
