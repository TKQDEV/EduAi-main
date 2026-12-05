<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderIndexRequest;
use App\Http\Requests\Admin\RefundOrderRequest;
use App\Models\Order;
use App\Services\Admin\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Quản lý đơn hàng: lọc, xem chi tiết đối soát VNPay, hoàn tiền, xuất Excel */
class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orders) {}

    public function index(OrderIndexRequest $request): View
    {
        return view('admin.orders.index', $this->orders->index($request->filters()));
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $this->orders->detail($order)]);
    }

    /** Hoàn tiền: đánh dấu đơn refunded và thu hồi quyền học của các khoá trong đơn */
    public function refund(RefundOrderRequest $request, Order $order): RedirectResponse
    {
        $this->orders->refund($order);

        return back()->with('success', 'Đã hoàn tiền đơn #'.$order->code.' và thu hồi quyền học.');
    }

    public function export(OrderIndexRequest $request): BinaryFileResponse
    {
        return $this->orders->export($request->filters());
    }
}
