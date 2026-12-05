<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    protected function model(): string
    {
        return Order::class;
    }

    public function paginateForUser(User $user, ?string $status, int $perPage = 10): LengthAwarePaginator
    {
        return $user->orders()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->with('items.course:id,slug,thumbnail')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function statusCountsForUser(User $user): SupportCollection
    {
        return $user->orders()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
    }

    public function findByCode(string $code, array $with = []): ?Order
    {
        return Order::where('code', $code)->with($with)->first();
    }

    public function createWithItems(array $attributes, array $items): Order
    {
        $order = Order::create($attributes);
        $order->items()->createMany($items);

        return $order;
    }

    public function findForUpdate(int $id): Order
    {
        return Order::whereKey($id)->lockForUpdate()->firstOrFail();
    }

    public function markFailedIfPending(Order $order, array $paymentData): void
    {
        Order::whereKey($order->id)->where('status', Order::STATUS_PENDING)->update([
            'status' => Order::STATUS_FAILED,
            'payment_data' => $paymentData ? json_encode($paymentData) : null,
            'updated_at' => now(),
        ]);
    }

    public function renewCode(Order $order): Order
    {
        $order->update(['code' => Order::generateCode(), 'status' => Order::STATUS_PENDING]);

        return $order;
    }

    public function reload(Order $order): Order
    {
        return $order->refresh();
    }

    public function loadUserAndItems(Order $order): Order
    {
        return $order->loadMissing('items', 'user');
    }

    public function loadForResult(Order $order): Order
    {
        return $order->load('items.course:id,slug,title,thumbnail');
    }

    public function loadForDetail(Order $order): Order
    {
        return $order->load('user', 'items.course:id,slug,thumbnail', 'items.instructor:id,name');
    }

    public function loadForInvoice(Order $order): Order
    {
        return $order->load('user', 'items.instructor:id,name');
    }

    public function purchasedCourses(Order $order, bool $withTrashed = false): Collection
    {
        return Course::query()
            ->when($withTrashed, fn ($q) => $q->withTrashed())
            ->whereIn('id', $order->items()->select('course_id'))
            ->get();
    }

    /* ---------------- Admin ---------------- */

    public function filteredForAdmin(array $filters): Builder
    {
        $keyword = $filters['q'] ?? '';

        return Order::query()
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($keyword, fn ($q) => $q->where(fn ($w) => $w->where('code', 'like', "%{$keyword}%")
                ->orWhere('transaction_no', $keyword)
                ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$keyword}%")->orWhere('name', 'like', "%{$keyword}%"))))
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->where('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->where('created_at', '<=', $to))
            ->when($filters['method'] ?? null, fn ($q, $method) => $q->where('payment_method', $method));
    }

    public function paginateForAdmin(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->filteredForAdmin($filters)
            ->with('user:id,name,email,avatar')
            ->withCount('items')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function paidTotalForAdmin(array $filters): int
    {
        return (int) $this->filteredForAdmin($filters)->where('status', Order::STATUS_PAID)->sum('total');
    }

    public function countByStatus(): SupportCollection
    {
        return Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
    }

    public function loadForAdmin(Order $order): Order
    {
        return $order->load(['user:id,name,email,phone,avatar', 'items.course:id,title,slug,thumbnail', 'items.course.instructor:id,name', 'coupon:id,code', 'enrollments']);
    }

    public function latestWithUser(int $limit): Collection
    {
        return Order::with('user:id,name,email,avatar')->latest()->take($limit)->get();
    }

    public function searchForAdmin(string $keyword, int $limit): Collection
    {
        return Order::where('code', 'like', "%{$keyword}%")->orWhere('transaction_no', $keyword)->with('user:id,name')->latest()->take($limit)->get();
    }

    public function paidBetween(CarbonInterface $from, CarbonInterface $to): Collection
    {
        return Order::paid()->whereBetween('paid_at', [$from, $to])->where('paid_at', '<', $to)
            ->orderBy('paid_at')->get(['id', 'code', 'user_id', 'subtotal', 'discount', 'total', 'coupon_code', 'payment_method', 'paid_at']);
    }

    public function paidQueryBetween(CarbonInterface $from, CarbonInterface $to): Builder
    {
        return Order::paid()->where('paid_at', '>=', $from)->where('paid_at', '<', $to);
    }

    public function sumPaidTotal(CarbonInterface $from, ?CarbonInterface $to = null): int
    {
        return (int) $this->paidFrom($from, $to)->sum('total');
    }

    public function countPaid(CarbonInterface $from, ?CarbonInterface $to = null): int
    {
        return $this->paidFrom($from, $to)->count();
    }

    /** @return Builder<Order> */
    private function paidFrom(CarbonInterface $from, ?CarbonInterface $to): Builder
    {
        return $to
            ? Order::paid()->whereBetween('paid_at', [$from, $to])
            : Order::paid()->where('paid_at', '>=', $from);
    }

    public function soldItemRows(CarbonInterface $from, CarbonInterface $to): Collection
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('courses', 'courses.id', '=', 'order_items.course_id')
            ->leftJoin('categories', 'categories.id', '=', 'courses.category_id')
            ->leftJoin('users', 'users.id', '=', 'order_items.instructor_id')
            ->where('orders.status', Order::STATUS_PAID)
            ->where('orders.paid_at', '>=', $from)
            ->where('orders.paid_at', '<', $to)
            ->get([
                'order_items.course_id', 'order_items.course_title', 'order_items.price', 'order_items.instructor_id',
                'orders.subtotal', 'orders.total', 'categories.id as category_id', 'categories.parent_id as category_parent',
                'users.name as instructor_name',
            ]);
    }

    public function latestForUser(User $user, int $limit): Collection
    {
        return $user->orders()->latest()->take($limit)->get();
    }

    public function paidTotalForUser(User $user): int
    {
        return (int) $user->orders()->paid()->sum('total');
    }
}
