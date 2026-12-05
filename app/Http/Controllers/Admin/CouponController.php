<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CouponIndexRequest;
use App\Http\Requests\Admin\CouponRequest;
use App\Models\Coupon;
use App\Services\Admin\AdminCouponService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** CRUD mã giảm giá */
class CouponController extends Controller
{
    public function __construct(private readonly AdminCouponService $coupons) {}

    public function index(CouponIndexRequest $request): View
    {
        $filters = $request->filters();

        return view('admin.coupons.index', ['coupons' => $this->coupons->paginate($filters), 'state' => $filters['state']]);
    }

    public function create(): View
    {
        return view('admin.coupons.form', ['coupon' => $this->coupons->blank()]);
    }

    public function store(CouponRequest $request): RedirectResponse
    {
        $coupon = $this->coupons->create($request->validated());

        return redirect()->route('admin.coupons.index')->with('success', 'Đã tạo mã '.$coupon->code.'.');
    }

    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.form', compact('coupon'));
    }

    public function update(CouponRequest $request, Coupon $coupon): RedirectResponse
    {
        $this->coupons->update($coupon, $request->validated());

        return redirect()->route('admin.coupons.index')->with('success', 'Đã cập nhật mã '.$coupon->code.'.');
    }

    public function toggle(Coupon $coupon): RedirectResponse
    {
        $coupon = $this->coupons->toggle($coupon);

        return back()->with('success', ($coupon->is_active ? 'Đã kích hoạt mã ' : 'Đã tắt mã ').$coupon->code.'.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        return $this->coupons->delete($coupon)
            ? back()->with('success', 'Đã xoá mã '.$coupon->code.'.')
            : back()->with('info', 'Mã '.$coupon->code.' đã được dùng trong đơn hàng nên chỉ được tắt, không xoá.');
    }
}
