<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Sau khi đăng nhập/đăng ký: chuyển người dùng về khu vực theo vai trò.
 */
class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $target = match ($request->user()->role) {
            'admin' => 'admin.dashboard',
            'instructor' => 'instructor.dashboard',
            default => 'student.my-courses',
        };

        // Khu vực chưa được xây dựng thì về trang chủ
        return redirect()->route(Route::has($target) ? $target : 'home');
    }
}
