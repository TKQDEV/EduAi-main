<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\Student\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function __construct(private readonly WishlistService $wishlist) {}

    public function index(Request $request): View
    {
        return view('student.wishlist', $this->wishlist->page($request->user()));
    }

    /** Thêm/bỏ yêu thích (AJAX từ nút tim) */
    public function toggle(Request $request, Course $course): JsonResponse
    {
        return response()->json($this->wishlist->toggle($request->user(), $course));
    }
}
