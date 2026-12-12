<?php

namespace App\View\Components;

use App\Services\AdminStatsService;
use App\Services\InstructorStatsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Component;
use Illuminate\View\View;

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

        $this->areaLabel = $this->area === 'admin'
            ? __('dashboard.area.admin')
            : __('dashboard.area.instructor');

        $this->menu = $this->area === 'admin'
            ? $this->adminMenu()
            : $this->instructorMenu();

        $this->unreadCount = $this->unreadNotifications();
    }

    /**
     * Instructor navigation menu.
     */
    private function instructorMenu(): array
    {
        return [
            __('dashboard.groups.overview') => [
                [
                    'label' => __('dashboard.menu.dashboard'),
                    'url' => '/instructor/dashboard',
                    'icon' => 'squares-2x2',
                ],
                [
                    'label' => __('dashboard.menu.revenue'),
                    'url' => '/instructor/revenue',
                    'icon' => 'currency',
                ],
            ],

            __('dashboard.groups.teaching') => [
                [
                    'label' => __('dashboard.menu.my_courses'),
                    'url' => '/instructor/courses',
                    'match' => 'instructor/courses*',
                    'icon' => 'rectangle-stack',
                ],
                [
                    'label' => __('dashboard.menu.students'),
                    'url' => '/instructor/students',
                    'icon' => 'users',
                ],
                [
                    'label' => __('dashboard.menu.questions'),
                    'url' => '/instructor/questions',
                    'icon' => 'chat-bubble',
                    'badge' => Auth::check()
                        ? app(InstructorStatsService::class)
                        ->unansweredQuestions(Auth::id())
                        ->count()
                        : 0,
                ],
                [
                    'label' => __('dashboard.menu.reviews'),
                    'url' => '/instructor/reviews',
                    'icon' => 'star',
                ],
            ],
        ];
    }


    /**
     * Admin navigation menu.
     */
    private function adminMenu(): array
    {
        $pending = Schema::hasTable('courses')
            ? app(AdminStatsService::class)->pending()
            : [];

        return [
            __('dashboard.groups.overview') => [
                [
                    'label' => __('dashboard.menu.dashboard'),
                    'url' => '/admin/dashboard',
                    'icon' => 'squares-2x2',
                ],
                [
                    'label' => __('dashboard.menu.revenue_report'),
                    'url' => '/admin/reports',
                    'icon' => 'chart-bar',
                ],
            ],

            // Quản lý người dùng và giảng viên
            __('dashboard.groups.user_management') => [
                [
                    'label' => __('dashboard.menu.users'),
                    'url' => '/admin/users',
                    'match' => 'admin/users*',
                    'icon' => 'users',
                ],
                [
                    'label' => __('dashboard.menu.instructor_requests'),
                    'url' => '/admin/instructor-requests',
                    'match' => 'admin/instructor-requests*',
                    'icon' => 'user-check',
                ],
            ],

            __('dashboard.groups.content_management') => [
                [
                    'label' => __('dashboard.menu.courses'),
                    'url' => '/admin/courses',
                    'match' => 'admin/courses*',
                    'icon' => 'rectangle-stack',
                    'badge' => $pending['courses'] ?? 0,
                ],
                [
                    'label' => __('dashboard.menu.reviews'),
                    'url' => '/admin/reviews',
                    'match' => 'admin/reviews*',
                    'icon' => 'star',
                ],
                [
                    'label' => __('dashboard.menu.ai_moderation'),
                    'url' => '/admin/ai',
                    'match' => 'admin/ai*',
                    'icon' => 'sparkles',
                    'badge' => $pending['flagged'] ?? 0,
                ],
                [
                    'label' => __('dashboard.menu.banners'),
                    'url' => '/admin/banners',
                    'match' => 'admin/banners*',
                    'icon' => 'photo',
                ],
            ],

            __('dashboard.groups.sales') => [
                [
                    'label' => __('dashboard.menu.orders'),
                    'url' => '/admin/orders',
                    'match' => 'admin/orders*',
                    'icon' => 'receipt',
                ],
                [
                    'label' => __('dashboard.menu.coupons'),
                    'url' => '/admin/coupons',
                    'match' => 'admin/coupons*',
                    'icon' => 'ticket',
                ],
            ],

            __('dashboard.groups.system') => [
                [
                    'label' => __('dashboard.menu.settings'),
                    'url' => '/admin/settings',
                    'match' => 'admin/settings*',
                    'icon' => 'cog',
                ],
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
