<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\Student\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function index(Request $request): View
    {
        return view('student.notifications', [
            'notifications' => $this->notifications->paginate($request->user()),
        ]);
    }

    /** Mở thông báo: đánh dấu đã đọc rồi chuyển tới trang liên quan (chỉ trong cùng website) */
    public function show(Request $request, string $id): RedirectResponse
    {
        return redirect()->to($this->notifications->open($request->user(), $id));
    }

    public function readAll(Request $request): RedirectResponse
    {
        $this->notifications->markAllAsRead($request->user());

        return back()->with('success', 'Đã đánh dấu tất cả là đã đọc.');
    }
}
