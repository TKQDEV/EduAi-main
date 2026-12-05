<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseFilterRequest;
use App\Models\Category;
use App\Services\CourseCatalogService;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(private readonly CourseCatalogService $catalog) {}

    /** Trang danh mục: dùng chung giao diện danh sách, giới hạn trong danh mục và danh mục con */
    public function show(CourseFilterRequest $request, Category $category): View
    {
        return view('frontend.courses.index', $this->catalog->listingPage($request->filters(), $category));
    }
}
