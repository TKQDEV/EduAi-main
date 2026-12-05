{{-- Trở thành giảng viên: giới thiệu + form đăng ký (admin duyệt ở khu vực quản trị) --}}
<x-app-layout title="Trở thành giảng viên">
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-brand-gradient text-white">
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 20% 20%, #fff 0, transparent 40%), radial-gradient(circle at 80% 60%, #fff 0, transparent 35%)"></div>
        <div class="container-app relative grid gap-10 py-16 lg:grid-cols-2 lg:items-center lg:py-20">
            <div data-aos="fade-up">
                <p class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-sm font-medium"><x-icon name="sparkles" class="h-4 w-4" /> Dạy học trên EduVerse</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight lg:text-5xl">Chia sẻ kiến thức,<br>tạo thu nhập bền vững</h1>
                <p class="mt-5 max-w-xl text-lg text-white/85">Tiếp cận hàng nghìn học viên trên khắp Việt Nam. Chúng tôi lo nền tảng, thanh toán và chứng chỉ — bạn tập trung vào bài giảng.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button href="#apply" variant="white" size="lg" icon-right="arrow-right">Đăng ký ngay</x-button>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4" data-aos="fade-up" data-aos-delay="100">
                @foreach ([['users', '10.000+', 'học viên đang học'], ['currency', '70%', 'doanh thu cho giảng viên'], ['academic-cap', '200+', 'khoá học chất lượng'], ['star', '4,7/5', 'đánh giá trung bình']] as [$icon, $value, $label])
                    <div class="rounded-2xl bg-white/10 p-5 backdrop-blur">
                        <x-icon :name="$icon" class="h-7 w-7 text-white/80" />
                        <p class="mt-3 text-2xl font-bold">{{ $value }}</p>
                        <p class="text-sm text-white/75">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Quy trình --}}
    <section class="container-app py-16">
        <h2 class="text-center text-3xl font-bold">Bắt đầu chỉ với 3 bước</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['pencil', 'Gửi đơn đăng ký', 'Cho chúng tôi biết lĩnh vực chuyên môn và kinh nghiệm giảng dạy của bạn.'],
                ['rectangle-stack', 'Xây dựng khoá học', 'Dùng trình tạo khoá học 4 bước: video, tài liệu, bài trắc nghiệm, kéo thả sắp xếp dễ dàng.'],
                ['currency', 'Xuất bản & nhận doanh thu', 'Khoá học được duyệt sẽ hiển thị cho học viên. Theo dõi doanh thu theo thời gian thực.'],
            ] as $i => [$icon, $title, $desc])
                <div class="card p-6" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300"><x-icon :name="$icon" class="h-6 w-6" /></span>
                    <p class="mt-4 text-sm font-semibold text-primary-600">Bước {{ $i + 1 }}</p>
                    <h3 class="mt-1 text-lg font-semibold">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Form / trạng thái đơn --}}
    <section id="apply" class="bg-slate-50 py-16 dark:bg-slate-900/40">
        <div class="container-app max-w-2xl">
            <div class="card p-6 sm:p-8">
                @guest
                    <div class="text-center">
                        <h2 class="text-2xl font-bold">Đăng ký làm giảng viên</h2>
                        <p class="mt-2 text-muted">Vui lòng đăng nhập hoặc tạo tài khoản để gửi đơn.</p>
                        <div class="mt-6 flex justify-center gap-3">
                            <x-button :href="route('login')">Đăng nhập</x-button>
                            <x-button :href="route('register')" variant="outline">Tạo tài khoản</x-button>
                        </div>
                    </div>
                @else
                    @if ($application?->status === 'pending')
                        <div class="text-center">
                            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-amber-100 text-amber-600 dark:bg-amber-500/15"><x-icon name="clock" class="h-8 w-8" /></span>
                            <h2 class="mt-4 text-2xl font-bold">Đơn của bạn đang được xem xét</h2>
                            <p class="mt-2 text-muted">Gửi lúc {{ $application->created_at->format('H:i d/m/Y') }}. Chúng tôi sẽ thông báo qua email và chuông thông báo khi có kết quả.</p>
                            <dl class="mt-6 space-y-3 rounded-xl bg-slate-50 p-4 text-left text-sm dark:bg-slate-900/40">
                                <div><dt class="text-muted">Lĩnh vực</dt><dd class="font-medium">{{ $application->expertise }}</dd></div>
                                <div><dt class="text-muted">Kinh nghiệm</dt><dd class="whitespace-pre-line">{{ $application->experience }}</dd></div>
                            </dl>
                        </div>
                    @else
                        @if ($application?->status === 'rejected')
                            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200" role="alert">
                                <p class="font-semibold">Đơn trước của bạn chưa được chấp nhận</p>
                                @if ($application->note) <p class="mt-1">Lý do: {{ $application->note }}</p> @endif
                                <p class="mt-1 opacity-80">Bạn có thể bổ sung thông tin và gửi lại.</p>
                            </div>
                        @endif
                        <h2 class="text-2xl font-bold">Đăng ký làm giảng viên</h2>
                        <p class="mt-1 text-muted">Thông tin càng chi tiết, đơn của bạn càng được duyệt nhanh.</p>

                        @unless (auth()->user()->hasVerifiedEmail())
                            <p class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-800 dark:bg-amber-500/10 dark:text-amber-200">
                                Bạn cần <a href="{{ route('verification.notice') }}" class="font-semibold underline">xác thực email</a> trước khi gửi đơn.
                            </p>
                        @endunless

                        <form method="POST" action="{{ route('become-instructor.store') }}" class="mt-6 space-y-5">
                            @csrf
                            <x-input name="expertise" label="Lĩnh vực chuyên môn" required maxlength="255" :value="$application?->expertise"
                                     placeholder="VD: Lập trình Web (PHP, Laravel), Thiết kế UI/UX" />
                            <x-textarea name="experience" label="Kinh nghiệm giảng dạy / làm việc" rows="6" required maxlength="5000" :value="$application?->experience"
                                        placeholder="Số năm kinh nghiệm, dự án tiêu biểu, nơi từng giảng dạy, chủ đề khoá học dự định..." hint="Tối thiểu 50 ký tự." />
                            <x-input name="cv_url" type="url" label="Link CV / LinkedIn / Portfolio" icon="globe" :value="$application?->cv_url" placeholder="https://..." />
                            <label class="flex items-start gap-3 text-sm">
                                <input type="checkbox" name="agree" value="1" @checked(old('agree')) class="mt-0.5 rounded border-line text-primary-600" required>
                                <span>Tôi cam kết nội dung giảng dạy do tôi sở hữu hoặc có quyền sử dụng, và đồng ý với điều khoản dành cho giảng viên.</span>
                            </label>
                            @error('agree') <p class="text-sm text-danger">{{ $message }}</p> @enderror
                            <x-button icon-right="arrow-right" block size="lg">Gửi đơn đăng ký</x-button>
                        </form>
                    @endif
                @endguest
            </div>
        </div>
    </section>
</x-app-layout>
