<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * Lưu một bước của wizard: kiểm tra quyền sửa khoá, rồi validate bằng request riêng của bước đó
 * (1 → CourseBasicRequest, 2 → CourseDetailRequest, 4 → CoursePricingRequest). Bước khác → 404.
 */
class CourseStepRequest extends FormRequest
{
    /** @var array<int, class-string<FormRequest>> */
    private const STEP_REQUESTS = [
        1 => CourseBasicRequest::class,
        2 => CourseDetailRequest::class,
        4 => CoursePricingRequest::class,
    ];

    private ?FormRequest $stepRequest = null;

    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('course'));
    }

    public function rules(): array
    {
        return [];
    }

    public function validateResolved(): void
    {
        if (! $this->passesAuthorization()) {
            $this->failedAuthorization();
        }

        $request = self::STEP_REQUESTS[$this->step()] ?? abort(404);
        $this->stepRequest = app($request); // tự validate khi được resolve
    }

    public function step(): int
    {
        return (int) $this->route('step');
    }

    /** Dữ liệu đã validate của bước (không gồm file ảnh bìa) */
    public function stepData(): array
    {
        return $this->stepRequest->safe()->except('thumbnail');
    }

    public function thumbnail(): ?UploadedFile
    {
        return $this->step() === 1 ? $this->stepRequest->file('thumbnail') : null;
    }

    /** Bấm "Lưu" (ở lại) hoặc bước cuối: quay lại trang hiện tại thay vì sang bước kế */
    public function staysOnStep(): bool
    {
        return $this->input('action') === 'stay' || $this->step() === array_key_last(self::STEP_REQUESTS);
    }
}
