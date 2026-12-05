<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\CheckoutRequest;
use App\Models\Order;
use App\Services\CheckoutService;
use App\Services\Student\OrderService;
use App\Services\VNPayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkout,
        private readonly VNPayService $vnpay,
        private readonly OrderService $orders,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $summary = $this->checkout->sessionSummary($request->user());

        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('info', 'Giỏ hàng trống, hãy chọn khoá học trước khi thanh toán.');
        }

        return view('student.checkout', $summary + ['isMockGateway' => $this->vnpay->isMock()]);
    }

    /** Tạo đơn hàng rồi chuyển sang VNPay (đơn 0đ được xác nhận ngay -> trang kết quả) */
    public function store(CheckoutRequest $request): RedirectResponse
    {
        return redirect()->away($this->checkout->placeOrder($request->user(), $request->ip()));
    }

    /** Trang kết quả thanh toán (thành công có confetti) */
    public function result(Order $order): View
    {
        Gate::authorize('view', $order);

        return view('student.checkout-result', ['order' => $this->orders->result($order)]);
    }
}
