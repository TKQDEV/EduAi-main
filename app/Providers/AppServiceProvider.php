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
use App\Repositories\Contracts\LanguageRepositoryInterface;
use App\Repositories\Contracts\TranslationRepositoryInterface;
use App\Services\Localization\DatabaseTranslationLoader;
use Illuminate\Translation\FileLoader;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Thay Blade compiler mặc định bằng bản tự làm mới OPcache khi view được biên dịch lại
        $this->app->singleton('blade.compiler', fn($app) => tap(new OpcacheAwareBladeCompiler(
            $app['files'],
            $app['config']['view.compiled'],
            $app['config']->get('view.relative_hash', false) ? $app->basePath() : '',
            $app['config']->get('view.cache', true),
            $app['config']->get('view.compiled_extension', 'php'),
            $app['config']->get('view.check_cache_timestamps', true),
        ), fn($blade) => $blade->component('dynamic-component', DynamicComponent::class)));

        $this->app->extend('translation.loader', function ($loader, $app) {
            if (! $loader instanceof FileLoader) {
                return $loader;
            }

            $databaseLoader = new DatabaseTranslationLoader(
                $app['files'],
                $loader->paths(),
                $app->make(TranslationRepositoryInterface::class),
                $app->make(LanguageRepositoryInterface::class)
            );

            // Giữ lại các đường dẫn JSON hiện có.
            foreach ($loader->jsonPaths() as $path) {
                $databaseLoader->addJsonPath($path);
            }

            // Giữ lại các namespace của package.
            foreach ($loader->namespaces() as $namespace => $hint) {
                $databaseLoader->addNamespace($namespace, $hint);
            }

            return $databaseLoader;
        });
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
            Model::handleLazyLoadingViolationUsing(fn($model, string $relation) => Log::warning(
                'N+1: lazy loading quan hệ [' . $relation . '] trên ' . $model::class . ' tại ' . request()->path()
            ));
        }

        // Phân trang dùng giao diện riêng của EduVerse
        Paginator::defaultView('partials.pagination');

        // Header cần danh mục + số lượng giỏ hàng
        View::composer(['layouts.partials.header', 'layouts.partials.footer'], NavigationComposer::class);

        $this->localizedAuthEmails();
    }

    /** Email xác thực và đặt lại mật khẩu bằng tiếng Việt */
    /**
     * Email xác thực và đặt lại mật khẩu theo locale hiện tại.
     */
    private function localizedAuthEmails(): void
    {
        VerifyEmail::toMailUsing(
            fn($notifiable, string $url) => (new MailMessage)
                ->subject(__('auth.mail.verify.subject'))
                ->greeting(__('auth.mail.greeting', [
                    'name' => $notifiable->name,
                ]))
                ->line(__('auth.mail.verify.intro'))
                ->action(__('auth.mail.verify.action'), $url)
                ->line(__('auth.mail.verify.ignore'))
                ->salutation(__('auth.mail.salutation'))
        );

        ResetPassword::toMailUsing(
            fn($notifiable, string $token) => (new MailMessage)
                ->subject(__('auth.mail.reset.subject'))
                ->greeting(__('auth.mail.greeting', [
                    'name' => $notifiable->name,
                ]))
                ->line(__('auth.mail.reset.intro'))
                ->action(
                    __('auth.mail.reset.action'),
                    url(route('password.reset', [
                        'token' => $token,
                        'email' => $notifiable->getEmailForPasswordReset(),
                    ], false))
                )
                ->line(__('auth.mail.reset.expiry', [
                    'minutes' => config('auth.passwords.users.expire'),
                ]))
                ->line(__('auth.mail.reset.ignore'))
                ->salutation(__('auth.mail.salutation'))
        );
    }
}
