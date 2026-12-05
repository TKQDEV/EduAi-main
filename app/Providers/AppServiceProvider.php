<?php

namespace App\Providers;

use App\View\Composers\NavigationComposer;
use App\View\OpcacheAwareBladeCompiler;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\DynamicComponent;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Thay Blade compiler mặc định bằng bản tự làm mới OPcache khi view được biên dịch lại
        $this->app->singleton('blade.compiler', fn ($app) => tap(new OpcacheAwareBladeCompiler(
            $app['files'],
            $app['config']['view.compiled'],
            $app['config']->get('view.relative_hash', false) ? $app->basePath() : '',
            $app['config']->get('view.cache', true),
            $app['config']->get('view.compiled_extension', 'php'),
            $app['config']->get('view.check_cache_timestamps', true),
        ), fn ($blade) => $blade->component('dynamic-component', DynamicComponent::class)));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Ngày giờ hiển thị tiếng Việt: "3 ngày trước", "Thứ Hai"...
        Carbon::setLocale(config('app.locale'));

        // Phát hiện truy vấn N+1 (quên eager loading): test sẽ báo lỗi, môi trường local chỉ ghi log cảnh báo
        Model::preventLazyLoading(! $this->app->isProduction());
        if (! $this->app->runningUnitTests()) {
            Model::handleLazyLoadingViolationUsing(fn ($model, string $relation) => Log::warning(
                'N+1: lazy loading quan hệ ['.$relation.'] trên '.$model::class.' tại '.request()->path()
            ));
        }

        // Phân trang dùng giao diện riêng của EduVerse
        Paginator::defaultView('partials.pagination');

        // Header cần danh mục + số lượng giỏ hàng
        View::composer(['layouts.partials.header', 'layouts.partials.footer'], NavigationComposer::class);

        $this->vietnameseAuthEmails();
    }

    /** Email xác thực và đặt lại mật khẩu bằng tiếng Việt */
    private function vietnameseAuthEmails(): void
    {
        VerifyEmail::toMailUsing(fn ($notifiable, string $url) => (new MailMessage)
            ->subject('Xác thực địa chỉ email - EduVerse')
            ->greeting('Xin chào '.$notifiable->name.'!')
            ->line('Cảm ơn bạn đã đăng ký tài khoản EduVerse. Vui lòng bấm nút bên dưới để xác thực email.')
            ->action('Xác thực email', $url)
            ->line('Nếu bạn không tạo tài khoản, hãy bỏ qua email này.')
            ->salutation('Trân trọng, đội ngũ EduVerse'));

        ResetPassword::toMailUsing(fn ($notifiable, string $token) => (new MailMessage)
            ->subject('Đặt lại mật khẩu - EduVerse')
            ->greeting('Xin chào '.$notifiable->name.'!')
            ->line('Bạn nhận được email này vì có yêu cầu đặt lại mật khẩu cho tài khoản của bạn.')
            ->action('Đặt lại mật khẩu', url(route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()], false)))
            ->line('Liên kết có hiệu lực trong '.config('auth.passwords.users.expire').' phút.')
            ->line('Nếu bạn không yêu cầu, hãy bỏ qua email này.')
            ->salutation('Trân trọng, đội ngũ EduVerse'));
    }
}
