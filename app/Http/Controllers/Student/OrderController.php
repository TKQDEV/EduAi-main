<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\OrderIndexRequest;
use App\Models\Order;
use App\Services\CheckoutService;
use App\Services\Student\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orders,
        private readonly CheckoutService $checkout,
    ) {}

    public function index(OrderIndexRequest $request): View
    {
        return view('student.orders.index', $this->orders->history($request->user(), $request->status()));
    }

    /** Chi tiết đơn / hoá đơn (in được). */
    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        return view('student.orders.show', ['order' => $this->orders->detail($order)]);
    }

    /** Tải hoá đơn PDF (chỉ đơn đã thanh toán). */
    public function invoice(Order $order): Response
    {
        Gate::authorize('view', $order);

        return $this->orders->invoice($order);
    }

    /** Thanh toán lại đơn đang chờ / thất bại. */
    public function pay(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('pay', $order);

        if ($reason = $this->checkout->retryBlocker($order)) {
            return back()->with('warning', __('payment.errors.retry_blocked', ['reason' => $reason]));
        }

        return redirect()->away($this->checkout->retryPayment($order, $request->ip()));
    }
}
