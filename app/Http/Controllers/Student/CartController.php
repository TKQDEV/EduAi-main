<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\AddToCartRequest;
use App\Http\Requests\Student\ApplyCouponRequest;
use App\Models\Course;
use App\Services\Student\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(Request $request): View
    {
        return view('student.cart', $this->cart->page($request->user()));
    }

    /** Thêm vào giỏ. "Mua ngay" (buy_now=1) chuyển thẳng sang trang thanh toán. */
    public function store(AddToCartRequest $request): RedirectResponse|JsonResponse
    {
        $result = $this->cart->add($request->user(), $request->integer('course_id'));

        if ($result['ok'] && $request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => $result['ok'],
                'message' => $result['message'],
                'count' => $result['count'],
            ], $result['ok'] ? 200 : 422);
        }

        return ($result['redirect'] ? redirect($result['redirect']) : back())
            ->with($result['ok'] ? 'success' : 'warning', $result['message']);
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        $this->cart->remove($request->user(), $course);

        return back()->with(
            'success',
            __('cart.messages.removed')
        );
    }

    public function moveToWishlist(Request $request, Course $course): RedirectResponse
    {
        $this->cart->moveToWishlist($request->user(), $course);

        return back()->with(
            'success',
            __('cart.messages.moved_to_wishlist')
        );
    }

    public function applyCoupon(ApplyCouponRequest $request): RedirectResponse
    {
        [
            'coupon' => $coupon,
            'discount' => $discount,
        ] = $this->cart->applyCoupon(
            $request->user(),
            $request->validated('coupon')
        );

        return back()->with(
            'success',
            __('cart.messages.coupon_applied', [
                'code' => $coupon->code,
                'discount' => vnd($discount),
            ])
        );
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->cart->removeCoupon();

        return back()->with(
            'info',
            __('cart.messages.coupon_removed')
        );
    }
}
