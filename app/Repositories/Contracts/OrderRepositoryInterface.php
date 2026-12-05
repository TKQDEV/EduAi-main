<?php

namespace App\Repositories\Contracts;

use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

/**
 * Truy vấn dữ liệu Order.
 */
interface OrderRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Lịch sử đơn hàng của học viên, lọc theo trạng thái (null = tất cả).
     *
     * @return LengthAwarePaginator<int, Order>
     */
    public function paginateForUser(User $user, ?string $status, int $perPage = 10): LengthAwarePaginator;

    /**
     * Số đơn của học viên theo từng trạng thái.
     *
     * @return SupportCollection<string, int>
     */
    public function statusCountsForUser(User $user): SupportCollection;

    /**
     * Tìm đơn theo mã (vnp_TxnRef).
     *
     * @param  list<string>  $with
     */
    public function findByCode(string $code, array $with = []): ?Order;

    /**
     * Tạo đơn kèm các dòng sản phẩm.
     *
     * @param  array<string, mixed>  $attributes
     * @param  list<array<string, mixed>>  $items
     */
    public function createWithItems(array $attributes, array $items): Order;

    /** Đọc lại đơn và khoá dòng (dùng trong transaction) */
    public function findForUpdate(int $id): Order;

    /**
     * Chuyển đơn sang "thất bại" nếu còn chờ thanh toán.
     *
     * @param  array<string, mixed>  $paymentData
     */
    public function markFailedIfPending(Order $order, array $paymentData): void;

    /** Cấp mã giao dịch mới và đưa đơn về "chờ thanh toán" (thanh toán lại) */
    public function renewCode(Order $order): Order;

    /** Đọc lại đơn từ CSDL */
    public function reload(Order $order): Order;

    /** Nạp người mua + các dòng đơn (nếu chưa nạp) */
    public function loadUserAndItems(Order $order): Order;

    /** Nạp dữ liệu cho trang kết quả thanh toán */
    public function loadForResult(Order $order): Order;

    /** Nạp dữ liệu cho trang chi tiết đơn */
    public function loadForDetail(Order $order): Order;

    /** Nạp dữ liệu cho hoá đơn PDF */
    public function loadForInvoice(Order $order): Order;

    /**
     * Các khoá học trong đơn.
     *
     * @return Collection<int, Course>
     */
    public function purchasedCourses(Order $order, bool $withTrashed = false): Collection;

    /* ---------------- Admin ---------------- */

    /**
     * Truy vấn đơn theo bộ lọc admin (dùng chung cho danh sách, tổng tiền và xuất Excel - OrdersExport cần Builder).
     *
     * @param  array{q?: string, status?: string, from?: ?CarbonInterface, to?: ?CarbonInterface, method?: ?string}  $filters
     * @return Builder<Order>
     */
    public function filteredForAdmin(array $filters): Builder;

    /**
     * @param  array<string, mixed>  $filters  xem filteredForAdmin()
     * @return LengthAwarePaginator<int, Order>
     */
    public function paginateForAdmin(array $filters, int $perPage = 15): LengthAwarePaginator;

    /** Tổng tiền đơn đã thanh toán theo bộ lọc. @param  array<string, mixed>  $filters */
    public function paidTotalForAdmin(array $filters): int;

    /** @return SupportCollection<string, int> status => total */
    public function countByStatus(): SupportCollection;

    /** Nạp dữ liệu trang chi tiết đơn (đối soát) của admin */
    public function loadForAdmin(Order $order): Order;

    /** @return Collection<int, Order> */
    public function latestWithUser(int $limit): Collection;

    /**
     * Tìm nhanh đơn theo mã đơn / mã giao dịch.
     *
     * @return Collection<int, Order>
     */
    public function searchForAdmin(string $keyword, int $limit): Collection;

    /**
     * Đơn đã thanh toán trong [from, to), tăng dần theo thời gian thanh toán.
     *
     * @return Collection<int, Order>
     */
    public function paidBetween(CarbonInterface $from, CarbonInterface $to): Collection;

    /**
     * Truy vấn đơn đã thanh toán trong [from, to) cho sheet "Đơn hàng" của báo cáo Excel.
     *
     * @return Builder<Order>
     */
    public function paidQueryBetween(CarbonInterface $from, CarbonInterface $to): Builder;

    /** Tổng tiền đơn đã thanh toán từ $from (đến $to nếu có, tính cả 2 đầu) */
    public function sumPaidTotal(CarbonInterface $from, ?CarbonInterface $to = null): int;

    /** Số đơn đã thanh toán từ $from (đến $to nếu có, tính cả 2 đầu) */
    public function countPaid(CarbonInterface $from, ?CarbonInterface $to = null): int;

    /**
     * Các dòng đơn (order_items) của đơn đã thanh toán trong [from, to), kèm tổng tiền đơn,
     * danh mục (và danh mục cha) của khoá, tên giảng viên.
     *
     * @return Collection<int, OrderItem>
     */
    public function soldItemRows(CarbonInterface $from, CarbonInterface $to): Collection;

    /** @return Collection<int, Order> */
    public function latestForUser(User $user, int $limit): Collection;

    /** Tổng tiền người dùng đã chi (đơn đã thanh toán) */
    public function paidTotalForUser(User $user): int;
}
