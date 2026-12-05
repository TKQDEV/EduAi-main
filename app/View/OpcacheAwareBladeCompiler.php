<?php

namespace App\View;

use Illuminate\View\Compilers\BladeCompiler;

/**
 * Blade compiler báo cho OPcache biết khi một view vừa được biên dịch lại.
 *
 * Trong Docker trên Windows, mã nguồn nằm trên ổ mount chậm nên OPcache được cấu hình
 * KHÔNG kiểm tra thời gian sửa file (opcache.validate_timestamps=0) để trang tải nhanh.
 * Khi đó file view đã biên dịch bị ghi đè nhưng OPcache vẫn giữ bản cũ; xoá bản cũ khỏi
 * OPcache ngay sau khi biên dịch giúp sửa giao diện (.blade.php) vẫn thấy kết quả ngay.
 */
class OpcacheAwareBladeCompiler extends BladeCompiler
{
    public function compile($path = null)
    {
        parent::compile($path);

        if ($path && function_exists('opcache_invalidate')) {
            @opcache_invalidate($this->getCompiledPath($path), true);
        }
    }
}
