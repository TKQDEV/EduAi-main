<?php

namespace App\Http\Requests\Admin;

use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Thao tác trên tài khoản người dùng (khoá / mở khoá).
 * Không tự khoá / tự hạ quyền chính mình (422), không thao tác trên admin khác (403).
 */
class ManageUserRequest extends FormRequest
{
    public function authorize(): Response
    {
        $user = $this->route('user');

        if ($user->is($this->user())) {
            return Response::denyWithStatus(422, 'Bạn không thể thay đổi tài khoản của chính mình.');
        }
        if ($user->isAdmin()) {
            return Response::deny('Không thể thay đổi tài khoản quản trị viên khác.');
        }

        return Response::allow();
    }

    public function rules(): array
    {
        return [];
    }
}
