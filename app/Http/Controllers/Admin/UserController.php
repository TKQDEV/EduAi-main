<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ManageUserRequest;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Http\Requests\Admin\UserIndexRequest;
use App\Models\User;
use App\Services\Admin\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Quản lý người dùng: tìm kiếm, khoá/mở khoá, đổi vai trò */
class UserController extends Controller
{
    public function __construct(private readonly UserService $users) {}

    public function index(UserIndexRequest $request): View
    {
        return view('admin.users.index', $this->users->index($request->filters()));
    }

    public function show(User $user): View
    {
        return view('admin.users.show', $this->users->profile($user));
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        $role = $request->validated('role');
        $this->users->changeRole($user, $role);

        return back()->with('success', 'Đã đổi vai trò của '.$user->name.' thành “'.User::ROLES[$role].'”.');
    }

    public function toggleLock(ManageUserRequest $request, User $user): RedirectResponse
    {
        $locked = $this->users->toggleLock($user);

        return back()->with('success', $locked ? 'Đã khoá tài khoản '.$user->name.'.' : 'Đã mở khoá tài khoản '.$user->name.'.');
    }
}
