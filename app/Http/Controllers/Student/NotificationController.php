<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\Student\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notifications
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('student.notifications', [
            'notifications' => $this->notifications->paginate($user),
            'unreadCount' => $this->notifications->unreadCount($user),
        ]);
    }

    /** Đánh dấu đã đọc rồi chuyển tới đích nội bộ đã được kiểm tra. */
    public function show(Request $request, string $id): RedirectResponse
    {
        return redirect()->to($this->notifications->open($request->user(), $id));
    }

    public function readAll(Request $request): RedirectResponse
    {
        $this->notifications->markAllAsRead($request->user());

        return back()->with('success', __('notifications.messages.all_read'));
    }
}