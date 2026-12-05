<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Validation\Rule;

/** Đổi vai trò người dùng (cùng điều kiện quyền như ManageUserRequest) */
class UpdateUserRoleRequest extends ManageUserRequest
{
    public function rules(): array
    {
        return ['role' => ['required', Rule::in(array_keys(User::ROLES))]];
    }
}
