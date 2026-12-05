<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Giai đoạn 8: trang lỗi tuỳ biến (403/404/419/429/500/503) hiển thị tiếng Việt, cùng phong cách giao diện.
 */
class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_404_page_has_search_box(): void
    {
        $this->get('/trang-khong-ton-tai')
            ->assertNotFound()
            ->assertSee('Không tìm thấy trang')
            ->assertSee('name="q"', false)
            ->assertSee('Tất cả khoá học');
    }

    public function test_403_shows_vietnamese_reason_from_role_middleware(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden()
            ->assertSee('Bạn không có quyền truy cập')
            ->assertSee('Bạn không có quyền truy cập trang này.');
    }

    public function test_403_replaces_default_english_message(): void
    {
        Route::get('/_test/forbidden', fn () => abort(403))->middleware('web');

        $this->get('/_test/forbidden')
            ->assertForbidden()
            ->assertDontSee('Forbidden')
            ->assertSee('Tài khoản của bạn không có quyền xem nội dung này.');
    }

    public function test_other_status_codes_use_matching_pages(): void
    {
        foreach ([
            401 => 'Bạn cần đăng nhập',
            419 => 'Phiên làm việc đã hết hạn',
            429 => 'Bạn thao tác quá nhanh',
            503 => 'Hệ thống đang bảo trì',
            405 => 'Yêu cầu không hợp lệ', // trang dự phòng 4xx
            502 => 'Máy chủ đang gặp sự cố', // trang dự phòng 5xx
        ] as $code => $text) {
            Route::get("/_test/abort-{$code}", fn () => abort($code))->middleware('web');

            $this->get("/_test/abort-{$code}")->assertStatus($code)->assertSee($text)->assertSee("HTTP {$code}");
        }
    }

    public function test_4xx_shows_vietnamese_message_from_app(): void
    {
        Route::get('/_test/abort-422', fn () => abort(422, 'Chỉ hoàn tiền được đơn đã thanh toán.'))->middleware('web');

        $this->get('/_test/abort-422')->assertStatus(422)->assertSee('Chỉ hoàn tiền được đơn đã thanh toán.');
    }

    public function test_500_page_hides_details_and_survives_broken_database(): void
    {
        config(['app.debug' => false]);
        Route::get('/_test/crash', function () {
            // Mô phỏng sự cố nặng: mất bảng cài đặt => trang lỗi vẫn phải hiển thị được
            Schema::drop('settings');
            throw new \RuntimeException('Lỗi bí mật không được lộ ra ngoài');
        })->middleware('web');

        $this->get('/_test/crash')
            ->assertStatus(500)
            ->assertSee('Đã có lỗi xảy ra')
            ->assertSee('Tải lại trang')
            ->assertDontSee('Lỗi bí mật');
    }

    public function test_json_requests_still_get_json_errors(): void
    {
        $this->getJson('/trang-khong-ton-tai')->assertNotFound()->assertJsonStructure(['message']);
    }
}
