<?php

namespace App\Services\Student;

use App\Models\Order;
use App\Models\User;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lịch sử đơn hàng, chi tiết đơn và hoá đơn PDF của học viên.
 */
class OrderService
{
    public function __construct(private readonly OrderRepositoryInterface $orders) {}

    /**
     * Dữ liệu trang lịch sử đơn hàng.
     *
     * @param  string|null  $status  trạng thái lọc (giá trị không hợp lệ = không lọc)
     * @return array<string, mixed>
     */
    public function history(User $user, ?string $status): array
    {
        $statuses = array_keys(config('eduverse.order_statuses'));
        $status = in_array($status, $statuses, true) ? $status : null;

        return [
            'orders' => $this->orders->paginateForUser($user, $status),
            'status' => $status,
            'counts' => $this->orders->statusCountsForUser($user),
        ];
    }

    /** Đơn kèm dữ liệu cho trang chi tiết / hoá đơn in được */
    public function detail(Order $order): Order
    {
        return $this->orders->loadForDetail($order);
    }

    /** Đơn kèm khoá học cho trang kết quả thanh toán */
    public function result(Order $order): Order
    {
        return $this->orders->loadForResult($order);
    }

    /** Tải hoá đơn PDF (chỉ đơn đã thanh toán, ngược lại 404) */
    public function invoice(Order $order): Response
    {
        abort_unless($order->isPaid(), 404);

        $this->orders->loadForInvoice($order);

        return Pdf::loadView('pdf.invoice', ['order' => $order])
            ->setPaper('a4')
            ->setOption(['defaultFont' => 'DejaVu Sans', 'isFontSubsettingEnabled' => true])
            ->download("hoa-don-{$order->code}.pdf");
    }
}
