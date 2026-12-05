<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Danh sách đơn hàng theo bộ lọc hiện tại ở trang quản trị */
class OrdersExport implements FromQuery, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(private Builder $query) {}

    public function query(): Builder
    {
        return $this->query->clone()->with(['user:id,name,email', 'items:id,order_id,course_title'])->latest();
    }

    public function headings(): array
    {
        return ['Mã đơn', 'Ngày tạo', 'Ngày thanh toán', 'Học viên', 'Email', 'Khoá học', 'Tạm tính', 'Giảm giá', 'Mã giảm giá', 'Thành tiền', 'Phương thức', 'Mã giao dịch', 'Trạng thái'];
    }

    /** @param  Order  $order */
    public function map($order): array
    {
        return [
            $order->code,
            $order->created_at->format('d/m/Y H:i'),
            $order->paid_at?->format('d/m/Y H:i'),
            $order->user?->name,
            $order->user?->email,
            $order->items->pluck('course_title')->implode('; '),
            $order->subtotal,
            $order->discount,
            $order->coupon_code,
            $order->total,
            $order->payment_method === 'free' ? 'Miễn phí' : 'VNPay',
            $order->transaction_no,
            $order->status_label,
        ];
    }

    public function columnFormats(): array
    {
        return ['G' => '#,##0', 'H' => '#,##0', 'J' => '#,##0'];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');

        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F46E5']]]];
    }

    public function title(): string
    {
        return 'Đơn hàng';
    }
}
