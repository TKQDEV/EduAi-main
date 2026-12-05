<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Vi phạm quy tắc nghiệp vụ (VD: xoá danh mục còn khoá học). Service ném ra, controller không cần try/catch:
 * - Request AJAX/JSON -> JSON {message} với mã lỗi $status (mặc định 422)
 * - Request thường -> quay lại trang trước kèm thông báo lỗi (flash "error")
 */
class BusinessException extends Exception
{
    public function __construct(string $message, public readonly int $status = 422)
    {
        parent::__construct($message);
    }

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $this->getMessage()], $this->status);
        }

        return back()->withInput()->with('error', $this->getMessage());
    }

    /** Lỗi nghiệp vụ là tình huống bình thường, không ghi vào log lỗi */
    public function report(): bool
    {
        return true;
    }
}
