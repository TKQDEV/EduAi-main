{{-- Trang xem trước design system & toàn bộ Blade components (chỉ local) --}}
@php
    // Ưu tiên khoá học thật từ CSDL (giai đoạn 2), chưa có thì dùng dữ liệu mẫu
    $courses = \App\Models\Course::published()->with('instructor:id,name')->orderByDesc('students_count')->take(4)->get();
    if ($courses->isEmpty()) {
        $courses = require resource_path('views/ui-kit/sample-courses.php');
    }
@endphp

<x-app-layout title="UI Kit" description="Design system EduVerse">
    <section class="bg-brand-gradient">
        <div class="container-app py-14 text-white">
            <x-breadcrumb dark :items="['UI Kit' => null]" />
            <h1 class="heading-1 mt-4">Design system EduVerse</h1>
            <p class="mt-3 max-w-2xl text-primary-100">Toàn bộ design token, layout và Blade component của dự án. Trang này chỉ bật ở môi trường local.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <x-button variant="white" :href="route('ui-kit.dashboard', 'instructor')" icon="academic-cap">Layout giảng viên</x-button>
                <x-button variant="white" :href="route('ui-kit.dashboard', 'admin')" icon="shield-check">Layout admin</x-button>
                <x-button variant="white" :href="route('ui-kit.learning')" icon="play-circle">Layout trang học</x-button>
                <x-button variant="white" :href="route('login')" icon="lock-closed">Layout đăng nhập</x-button>
            </div>
        </div>
    </section>

    <div class="container-app space-y-16 py-14">
        {{-- Màu sắc --}}
        <section>
            <h2 class="heading-2">Màu sắc</h2>
            <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-8">
                @foreach ([
                    ['Primary', 'bg-primary-600', '#4F46E5'], ['Primary hover', 'bg-primary-700', '#4338CA'],
                    ['Gradient', 'bg-brand-gradient', '#4F46E5 → #7C3AED'], ['Accent', 'bg-accent', '#F59E0B'],
                    ['Success', 'bg-success', '#10B981'], ['Danger', 'bg-danger', '#F43F5E'],
                    ['Chữ chính', 'bg-ink', '#0F172A'], ['Chữ phụ', 'bg-ink-muted', '#64748B'],
                ] as [$name, $class, $hex])
                    <div>
                        <div class="h-20 rounded-2xl {{ $class }} shadow-soft"></div>
                        <p class="mt-2 text-sm font-semibold">{{ $name }}</p>
                        <p class="text-xs text-muted">{{ $hex }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Chữ --}}
        <section>
            <h2 class="heading-2">Kiểu chữ – Be Vietnam Pro</h2>
            <div class="card mt-6 space-y-4 p-6">
                <p class="heading-1">H1 – Học không giới hạn</p>
                <p class="heading-2">H2 – Khoá học nổi bật</p>
                <p class="heading-3">H3 – Bạn sẽ học được gì</p>
                <p>Nội dung 16px: Tiếng Việt hiển thị đầy đủ dấu – ă â đ ê ô ơ ư, Ấ Ầ Ẩ Ẫ Ậ.</p>
                <p class="text-sm text-muted">Chú thích 14px – cập nhật lần cuối 12/2026.</p>
                <p class="text-gradient text-2xl font-bold">Chữ gradient thương hiệu</p>
            </div>
        </section>

        {{-- Nút --}}
        <section>
            <h2 class="heading-2">Nút bấm – x-button</h2>
            <div class="card mt-6 space-y-6 p-6">
                <div class="flex flex-wrap items-center gap-3">
                    <x-button type="button">Primary</x-button>
                    <x-button type="button" variant="secondary">Secondary</x-button>
                    <x-button type="button" variant="outline">Outline</x-button>
                    <x-button type="button" variant="danger" icon="trash">Danger</x-button>
                    <x-button type="button" variant="success" icon="check">Success</x-button>
                    <x-button type="button" variant="ghost">Ghost</x-button>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <x-button type="button" size="sm" icon="plus">Nhỏ</x-button>
                    <x-button type="button" icon="shopping-cart">Vừa</x-button>
                    <x-button type="button" size="lg" icon-right="arrow-right">Lớn</x-button>
                    <x-button type="button" :loading="true">Đang xử lý</x-button>
                    <x-button type="button" disabled>Vô hiệu</x-button>
                    <x-button type="button" onclick="toast('Thao tác thành công!', 'success')" variant="outline">Toast thành công</x-button>
                    <x-button type="button" onclick="toast('Có lỗi xảy ra, vui lòng thử lại.', 'error')" variant="outline">Toast lỗi</x-button>
                    <x-button type="button" onclick="confetti({ particleCount: 150, spread: 80, origin: { y: .6 } })" variant="outline" icon="sparkles">Confetti</x-button>
                </div>
            </div>
        </section>

        {{-- Form --}}
        <section>
            <h2 class="heading-2">Form – x-input, x-select, x-textarea</h2>
            <form class="card mt-6 grid gap-5 p-6 md:grid-cols-2" onsubmit="event.preventDefault(); toast('Form hợp lệ (demo)');">
                <x-input name="demo_name" label="Họ tên" icon="user" placeholder="Nguyễn Văn A" required />
                <x-input name="demo_password" type="password" label="Mật khẩu" icon="lock-closed" hint="Tối thiểu 8 ký tự." />
                <x-select name="demo_level" label="Trình độ" :options="config('eduverse.levels')" placeholder="Chọn trình độ" />
                <x-input name="demo_price" type="number" label="Giá (VND)" icon="currency" value="499000" />
                <x-textarea name="demo_desc" label="Mô tả ngắn" class="md:col-span-2" placeholder="Giới thiệu ngắn về khoá học..." />
                <div class="md:col-span-2"><x-button icon="check">Gửi form</x-button></div>
            </form>
        </section>

        {{-- Badge, avatar, sao, giá, tiến độ --}}
        <section class="grid gap-6 lg:grid-cols-2">
            <div class="card space-y-5 p-6">
                <h2 class="heading-3">Badge & Avatar</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach (config('eduverse.course_statuses') as $status)
                        <x-badge :color="$status['color']" dot>{{ $status['label'] }}</x-badge>
                    @endforeach
                    <x-badge color="indigo">Lập trình Web</x-badge>
                    <x-badge color="sky">Mới</x-badge>
                </div>
                <div class="flex items-center gap-3">
                    <x-avatar name="Nguyễn Văn An" size="xs" />
                    <x-avatar name="Trần Bình" size="sm" />
                    <x-avatar name="Lê Cường" />
                    <x-avatar src="https://i.pravatar.cc/150?img=32" name="Phạm Dung" size="lg" />
                    <x-avatar name="Hoàng Em" size="xl" />
                </div>
            </div>
            <div class="card space-y-5 p-6">
                <h2 class="heading-3">Đánh giá, giá, tiến độ</h2>
                <x-rating-stars :rating="4.7" :count="1284" />
                <x-rating-stars :rating="3.5" size="lg" />
                <div class="flex flex-wrap gap-6">
                    <x-price :price="1299000" :sale="499000" size="lg" show-percent />
                    <x-price :price="0" size="lg" />
                </div>
                <x-progress-bar :value="65" label="Tiến độ học" />
                <x-progress-bar :value="100" label="Hoàn thành" size="sm" />
            </div>
        </section>

        {{-- Thẻ khoá học --}}
        <section>
            <h2 class="heading-2">Thẻ khoá học – x-course-card</h2>
            <p class="mt-2 text-muted">Rê chuột vào thẻ để xem popup tóm tắt (màn hình lớn). Lưới 4 / 2 / 1 cột.</p>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($courses as $course)
                    <x-course-card :course="$course" :wishlisted="$loop->first" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}" />
                @endforeach
            </div>
            <h3 class="heading-3 mt-10">Skeleton khi đang tải</h3>
            <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @for ($i = 0; $i < 4; $i++) <x-course-card-skeleton /> @endfor
            </div>
        </section>

        {{-- Thống kê --}}
        <section>
            <h2 class="heading-2">Thẻ thống kê – x-stat-card</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <x-stat-card label="Doanh thu" :value="vnd(125400000)" icon="currency" color="indigo" :change="12.5" />
                <x-stat-card label="Học viên" value="2.845" icon="users" color="emerald" :change="8.1" />
                <x-stat-card label="Khoá học" value="24" icon="rectangle-stack" color="violet" :change="0" />
                <x-stat-card label="Đánh giá TB" value="4,7" icon="star" color="amber" :change="-2.3" />
            </div>
        </section>

        {{-- Modal, dropdown, empty state --}}
        <section class="grid gap-6 lg:grid-cols-2">
            <div class="card p-6">
                <h2 class="heading-3">Modal & Dropdown</h2>
                <div class="mt-5 flex flex-wrap gap-3">
                    <x-button type="button" variant="danger" icon="trash" x-data @click="$dispatch('open-modal', 'demo-confirm')">Mở modal xác nhận xoá</x-button>
                    <x-dropdown align="left" width="56">
                        <x-slot:trigger>
                            <x-button type="button" variant="outline" icon-right="chevron-down">Hành động</x-button>
                        </x-slot:trigger>
                        <x-slot:content>
                            <x-dropdown-link href="#" icon="eye">Xem</x-dropdown-link>
                            <x-dropdown-link href="#" icon="pencil">Sửa</x-dropdown-link>
                            <x-dropdown-link href="#" icon="trash" danger>Xoá</x-dropdown-link>
                        </x-slot:content>
                    </x-dropdown>
                </div>
            </div>
            <div class="card">
                <x-empty-state compact title="Bạn chưa có khoá học nào" description="Hàng trăm khoá học chất lượng đang chờ bạn khám phá."
                               action="Khám phá ngay" :href="url('/courses')" icon="book-open" />
            </div>
        </section>
    </div>

    <x-modal name="demo-confirm" title="Xoá khoá học?" max-width="md">
        <div class="flex gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600 dark:bg-rose-500/15">
                <x-icon name="exclamation-triangle" class="h-6 w-6" />
            </span>
            <p class="text-sm text-muted">Khoá học <strong class="text-ink dark:text-white">"Laravel 11 từ cơ bản đến nâng cao"</strong> sẽ bị xoá. Học viên đã mua vẫn giữ quyền truy cập. Bạn có chắc chắn?</p>
        </div>
        <x-slot:footer>
            <x-button type="button" variant="outline" x-on:click="$dispatch('close-modal', 'demo-confirm')">Huỷ</x-button>
            <x-button type="button" variant="danger" x-on:click="$dispatch('close-modal', 'demo-confirm'); toast('Đã xoá khoá học (demo)')">Xoá</x-button>
        </x-slot:footer>
    </x-modal>
</x-app-layout>
