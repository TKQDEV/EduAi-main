<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerReorderRequest;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Services\Admin\BannerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Banner trang chủ: thêm/sửa/xoá, bật tắt, kéo thả sắp xếp */
class BannerController extends Controller
{
    public function __construct(private readonly BannerService $banners) {}

    public function index(): View
    {
        return view('admin.banners', ['banners' => $this->banners->list()]);
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $this->banners->create($request->attributesData(), $request->file('image'));

        return back()->with('success', 'Đã thêm banner.');
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $this->banners->update($banner, $request->attributesData(), $request->file('image'));

        return back()->with('success', 'Đã cập nhật banner.');
    }

    public function toggle(Banner $banner): RedirectResponse
    {
        $banner = $this->banners->toggle($banner);

        return back()->with('success', $banner->is_active ? 'Banner đang hiển thị.' : 'Đã ẩn banner.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->banners->delete($banner);

        return back()->with('success', 'Đã xoá banner.');
    }

    public function reorder(BannerReorderRequest $request): JsonResponse
    {
        $this->banners->reorder($request->ids());

        return response()->json(['message' => 'Đã lưu thứ tự banner.']);
    }
}
