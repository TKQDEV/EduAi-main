<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SearchRequest;
use App\Services\Admin\SearchService;
use Illuminate\View\View;

/** Tìm kiếm nhanh từ thanh trên cùng: người dùng, khoá học, đơn hàng */
class SearchController extends Controller
{
    public function __construct(private readonly SearchService $search) {}

    public function __invoke(SearchRequest $request): View
    {
        return view('admin.search', $this->search->search($request->keyword()));
    }
}
