<?php

namespace App\View\Components;

use App\Services\AdminStatsService;
use App\Services\InstructorStatsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Layout khu vực giảng viên / quản trị.
 * <x-dashboard-layout area="instructor" title="Tổng quan" subtitle="...">
 *     <x-slot:actions> ...nút... </x-slot:actions>
 * </x-dashboard-layout>
 */
class DashboardLayout extends Component
{
    public array $menu;

    public string $areaLabel;

    public int $unreadCount;

    public function __construct(
        public string $area = 'instructor',
        public ?string $title = null,
        public ?string $subtitle = null,
    ) {
        $this->area = $area === 'admin' ? 'admin' : 'instructor';
        $this->areaLabel = $this->area === 'admin' ? 'Admin' : 'Giảng viên';
        $this->menu = $this->area === 'admin' ? $this->adminMenu() : $this->instructorMenu();
        $this->unreadCount = $this->unreadNotifications();
    }

    /**
     * Menu giảng viên. "match" là mẫu URL để tô sáng mục đang mở.
     */
    private function instructorMenu(): array
    {
        return [
            'Tổng quan' => [
                ['label' => 'Dashboard', 'url' => '/instructor/dashboard', 'icon' => 'squares-2x2'],
                ['label' => 'Doanh thu', 'url' => '/instructor/revenue', 'icon' => 'currency'],
            ],
            'Giảng dạy' => [
                ['label' => 'Khoá học của tôi', 'url' => '/instructor/courses', 'match' => 'instructor/courses*', 'icon' => 'rectangle-stack'],
                ['label' => 'Học viên', 'url' => '/instructor/students', 'icon' => 'users'],
                ['label' => 'Hỏi đáp', 'url' => '/instructor/questions', 'icon' => 'chat-bubble', 'badge' => Auth::check() ? app(InstructorStatsService::class)->unansweredQuestions(Auth::id())->count() : 0],
                ['label' => 'Đánh giá', 'url' => '/instructor/reviews', 'icon' => 'star'],
            ],
        ];
    }

    private function adminMenu(): array
    {
        // Số việc đang chờ duyệt (hiện badge đỏ trên menu)
        $pending = Schema::hasTable('courses') ? app(AdminStatsService::class)->pending() : [];

        return [
            'Tổng quan' => [
                ['label' => 'Dashboard', 'url' => '/admin/dashboard', 'icon' => 'squares-2x2'],
                ['label' => 'Báo cáo doanh thu', 'url' => '/admin/reports', 'icon' => 'chart-bar'],
            ],
            'Người dùng' => [
                ['label' => 'Người dùng', 'url' => '/admin/users', 'match' => 'admin/users*', 'icon' => 'users'],
                ['label' => 'Duyệt giảng viên', 'url' => '/admin/instructor-requests', 'match' => 'admin/instructor-requests*', 'icon' => 'academic-cap', 'badge' => $pending['instructors'] ?? 0],
            ],
            'Nội dung' => [
                ['label' => 'Danh mục', 'url' => '/admin/categories', 'match' => 'admin/categories*', 'icon' => 'tag'],
                ['label' => 'Khoá học', 'url' => '/admin/courses', 'match' => 'admin/courses*', 'icon' => 'rectangle-stack', 'badge' => $pending['courses'] ?? 0],
                ['label' => 'Đánh giá', 'url' => '/admin/reviews', 'match' => 'admin/reviews*', 'icon' => 'star'],
                ['label' => 'AI & kiểm duyệt', 'url' => '/admin/ai', 'match' => 'admin/ai*', 'icon' => 'sparkles', 'badge' => $pending['flagged'] ?? 0],
                ['label' => 'Banner', 'url' => '/admin/banners', 'match' => 'admin/banners*', 'icon' => 'photo'],
            ],
            'Bán hàng' => [
                ['label' => 'Đơn hàng', 'url' => '/admin/orders', 'match' => 'admin/orders*', 'icon' => 'receipt'],
                ['label' => 'Mã giảm giá', 'url' => '/admin/coupons', 'match' => 'admin/coupons*', 'icon' => 'ticket'],
            ],
            'Hệ thống' => [
                ['label' => 'Cài đặt', 'url' => '/admin/settings', 'match' => 'admin/settings*', 'icon' => 'cog'],
            ],
        ];
    }

    private function unreadNotifications(): int
    {
        if (! Auth::check() || ! Schema::hasTable('notifications')) {
            return 0;
        }

        return Auth::user()->unreadNotifications()->count();
    }

    public function render(): View
    {
        return view('layouts.dashboard');
    }
}
