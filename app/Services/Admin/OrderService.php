<?php

namespace App\Services\Admin;

use App\Exceptions\BusinessException;
use App\Exports\OrdersExport;
use App\Models\Order;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Quản lý đơn hàng: lọc, chi tiết đối soát VNPay, hoàn tiền, xuất Excel.
 */
class OrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly EnrollmentRepositoryInterface $enrollments,
    ) {}

    /**
     * @param  array<string, mixed>  $filters  xem OrderIndexRequest::filters()
     * @return array<string, mixed>
     */
    public function index(array $filters): array
    {
        return [
            'orders' => $this->orders->paginateForAdmin($filters),
            'status' => $filters['status'],
            'counts' => $this->orders->countByStatus(),
            'paidTotal' => $this->orders->paidTotalForAdmin($filters),
        ];
    }

    public function detail(Order $order): Order
    {
        return $this->orders->loadForAdmin($order);
    }

    /** Hoàn tiền: đánh dấu đơn refunded và thu hồi quyền học của các khoá trong đơn */
    public function refund(Order $order): void
    {
        if (! $order->isPaid()) {
            throw new BusinessException('Chỉ hoàn tiền được đơn đã thanh toán.');
        }

        DB::transaction(function () use ($order) {
            $this->orders->forceSave($order, ['status' => Order::STATUS_REFUNDED]);
            $this->enrollments->deleteByOrder($order);
        });
    }

    /** @param  array<string, mixed>  $filters */
    public function export(array $filters): BinaryFileResponse
    {
        return Excel::download(new OrdersExport($this->orders->filteredForAdmin($filters)), 'don-hang-'.now()->format('Ymd-His').'.xlsx');
    }
}
