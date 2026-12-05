<?php

namespace App\Http\Requests\Admin;

use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;

/** Hoàn tiền đơn: chỉ đơn đã thanh toán, admin phải xác nhận thu hồi quyền học */
class RefundOrderRequest extends FormRequest
{
    public function authorize(): Response
    {
        return $this->route('order')->isPaid()
            ? Response::allow()
            : Response::denyWithStatus(422, 'Chỉ hoàn tiền được đơn đã thanh toán.');
    }

    public function rules(): array
    {
        return ['confirm' => ['accepted']];
    }

    public function messages(): array
    {
        return ['confirm.accepted' => 'Vui lòng xác nhận thu hồi quyền học.'];
    }
}
