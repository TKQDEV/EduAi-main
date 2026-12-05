<x-mail::message>
# Thanh toán thành công 🎉

Xin chào **{{ $user->name }}**,

Cảm ơn bạn đã mua khoá học tại EduVerse. Đơn hàng **{{ $order->code }}** đã được thanh toán lúc {{ $order->paid_at?->format('H:i d/m/Y') }}.

<x-mail::table>
| Khoá học | Giá |
|:--------|----:|
@foreach ($order->items as $item)
| {{ $item->course_title }} | {{ vnd($item->price) }} |
@endforeach
| Tạm tính | {{ vnd($order->subtotal) }} |
@if ($order->discount > 0)
| Giảm giá ({{ $order->coupon_code }}) | -{{ vnd($order->discount) }} |
@endif
| **Tổng thanh toán** | **{{ vnd($order->total) }}** |
</x-mail::table>

@if ($order->transaction_no)
Mã giao dịch VNPay: {{ $order->transaction_no }}@if ($order->bank_code) · Ngân hàng: {{ $order->bank_code }}@endif
@endif

Các khoá học đã được thêm vào tài khoản của bạn. Bắt đầu học ngay thôi!

<x-mail::button :url="route('student.my-courses')">
Vào khoá học của tôi
</x-mail::button>

Xem chi tiết hoá đơn tại [đây]({{ route('orders.show', $order) }}).

Chúc bạn học tốt,<br>
Đội ngũ {{ config('app.name') }}
</x-mail::message>
