<?php

namespace Tests\Feature;

use App\Models\Language;
use App\Models\User;
use App\Services\Localization\LocaleResolver;
use Carbon\Carbon;
use Database\Seeders\LanguageSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LanguageSeeder::class);
    }

    public function test_guest_session_locale_is_applied_and_persisted_for_the_request(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/login')
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Log In');

        $this->assertSame('en', app()->getLocale());
        $this->assertSame('en', Carbon::getLocale());
        $this->assertSame('en', session('locale'));
        $this->assertSame('1 day ago', Carbon::now()->subDay()->diffForHumans());
    }

    public function test_locale_and_carbon_are_refreshed_between_requests(): void
    {
        $this->withSession(['locale' => 'en'])->get('/login')->assertSee('<html lang="en">', false);
        $this->withSession(['locale' => 'vi'])->get('/login')->assertSee('<html lang="vi">', false);

        $this->assertSame('vi', app()->getLocale());
        $this->assertSame('vi', Carbon::getLocale());
        $this->assertSame('1 ngày trước', Carbon::now()->subDay()->diffForHumans());
    }

    public function test_authenticated_user_locale_takes_precedence_over_guest_session(): void
    {
        $user = User::factory()->create(['preferred_locale' => 'en']);

        $this->actingAs($user)
            ->withSession(['locale' => 'vi'])
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('<html lang="en">', false);

        $this->assertSame('en', app()->getLocale());
        $this->assertSame('en', Carbon::getLocale());
        $this->assertSame('en', $user->preferredLocale());
    }

    public function test_disabled_user_locale_falls_back_consistently_for_requests_and_notifications(): void
    {
        Language::query()->where('locale', 'en')->update(['is_active' => false]);
        $user = User::factory()->create(['preferred_locale' => 'en']);

        $this->assertSame('vi', app(LocaleResolver::class)->forUser($user));
        $this->assertSame('vi', $user->preferredLocale());

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('<html lang="vi">', false);

        $this->assertSame('vi', app()->getLocale());
        $this->assertSame('vi', Carbon::getLocale());
    }

    public function test_auth_layout_and_error_layout_use_the_resolved_locale(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/login')
            ->assertOk()
            ->assertSee('<html lang="en">', false);

        Route::get('/_test/localized-error', fn () => abort(404))->middleware('web');

        $this->withSession(['locale' => 'en'])
            ->get('/_test/localized-error')
            ->assertNotFound()
            ->assertSee('<html lang="en">', false);
    }

    public function test_validation_messages_follow_the_current_locale(): void
    {
        $english = $this->withSession(['locale' => 'en'])
            ->post('/register', []);

        $english->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertSame(
            'The full name field is required.',
            session('errors')->getBag('default')->first('name')
        );

        $vietnamese = $this->withSession(['locale' => 'vi'])
            ->post('/register', []);

        $vietnamese->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertSame(
            'Vui lòng nhập họ tên.',
            session('errors')->getBag('default')->first('name')
        );
    }

    public function test_localized_auth_emails_use_translation_catalogues(): void
    {
        $user = User::factory()->create(['preferred_locale' => 'en']);
        $previousLocale = app()->getLocale();

        try {
            app()->setLocale($user->preferredLocale());

            $verifyMail = (new VerifyEmail())->toMail($user);
            $this->assertSame('Verify your email address - EduVerse', $verifyMail->subject);
            $this->assertSame('Hello '.$user->name.'!', $verifyMail->greeting);

            $resetMail = (new ResetPassword('test-reset-token'))->toMail($user);
            $this->assertSame('Reset your password - EduVerse', $resetMail->subject);
            $this->assertSame('Reset password', $resetMail->actionText);

            app()->setLocale('vi');

            $verifyMailVi = (new VerifyEmail())->toMail($user);
            $this->assertSame('Xác thực địa chỉ email - EduVerse', $verifyMailVi->subject);

            $resetMailVi = (new ResetPassword('test-reset-token'))->toMail($user);
            $this->assertSame('Đặt lại mật khẩu - EduVerse', $resetMailVi->subject);
        } finally {
            app()->setLocale($previousLocale);
        }
    }

    public function test_guest_can_switch_language_and_receives_a_translated_flash_message(): void
    {
        $this->withSession(['locale' => 'vi'])
            ->post(route('locale.switch'), ['locale' => 'en'])
            ->assertRedirect()
            ->assertSessionHas('success', 'Language changed to English.')
            ->assertSessionHas('locale', 'en');

        $this->get('/login')
            ->assertOk()
            ->assertSee('<html lang="en">', false);
    }

    public function test_custom_pagination_uses_the_active_locale(): void
    {
        $user = User::factory()->create(['preferred_locale' => 'en']);

        for ($i = 0; $i < 16; $i++) {
            $user->notifications()->create([
                'id' => (string) Str::uuid(),
                'type' => 'tests.notification',
                'data' => ['title' => 'Notification '.$i],
                'created_at' => now()->subSeconds($i),
                'updated_at' => now()->subSeconds($i),
            ]);
        }

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Pagination')
            ->assertSee('Showing 1–15 of 16 results')
            ->assertSee('Previous page')
            ->assertSee('Next page');

        $user->forceFill(['preferred_locale' => 'vi'])->save();

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Phân trang')
            ->assertSee('Hiển thị 1–15 trên 16 kết quả')
            ->assertSee('Trang trước')
            ->assertSee('Trang sau');
    }


    public function test_custom_validation_messages_and_field_names_follow_the_current_locale(): void
    {
        $previousLocale = app()->getLocale();

        try {
            foreach ([
                'en' => [
                    'rating' => 'Please select a star rating.',
                    'banner_title' => 'title',
                    'coupon_expiry' => 'The expiration date must be in the future.',
                ],
                'vi' => [
                    'rating' => 'Vui lòng chọn số sao đánh giá.',
                    'banner_title' => 'tiêu đề',
                    'coupon_expiry' => 'Ngày hết hạn phải ở tương lai.',
                ],
            ] as $locale => $expected) {
                app()->setLocale($locale);

                $reviewRequest = new \App\Http\Requests\Student\ReviewRequest();
                $this->assertSame($expected['rating'], $reviewRequest->messages()['rating.required']);

                $bannerRequest = new \App\Http\Requests\Admin\BannerRequest();
                $this->assertSame($expected['banner_title'], $bannerRequest->attributes()['title']);

                $couponRequest = new \App\Http\Requests\Admin\CouponRequest();
                $couponRequest->merge(['type' => 'fixed']);
                $this->assertSame($expected['coupon_expiry'], $couponRequest->messages()['expires_at.after']);
            }
        } finally {
            app()->setLocale($previousLocale);
            Carbon::setLocale($previousLocale);
        }
    }

    public function test_core_localization_catalogues_have_matching_keys(): void
    {
        foreach (['auth', 'flash', 'pagination', 'validation'] as $group) {
            $vi = Lang::get($group, [], 'vi');
            $en = Lang::get($group, [], 'en');

            $this->assertSame(
                $this->flattenKeys($vi),
                $this->flattenKeys($en),
                "Translation keys differ for {$group}."
            );
        }
    }

    private function flattenKeys(array $tree, string $prefix = ''): array
    {
        $keys = [];

        foreach ($tree as $key => $value) {
            $path = $prefix === '' ? (string) $key : $prefix.'.'.$key;
            $keys[] = $path;

            if (is_array($value)) {
                $keys = array_merge($keys, $this->flattenKeys($value, $path));
            }
        }

        sort($keys);

        return $keys;
    }

}
