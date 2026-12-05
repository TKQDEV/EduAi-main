<?php

namespace App\Http\Requests\Instructor;

use App\Models\Lesson;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

/** Thêm / sửa bài học trong builder giáo trình (quyền kiểm tra ở ManageLessonRequest) */
class LessonRequest extends ManageLessonRequest
{
    /** File upload mới: video (lessons/videos) và tài liệu đính kèm */
    public function videoFile(): ?UploadedFile
    {
        return $this->file('video_file');
    }

    public function attachmentFile(): ?UploadedFile
    {
        return $this->file('attachment');
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_preview' => $this->boolean('is_preview')]);
    }

    public function rules(): array
    {
        /** @var Lesson|null $lesson */
        $lesson = $this->route('lesson');
        $course = $this->route('course');
        $isVideo = $this->input('type') === 'video';
        $needsFile = $isVideo && $this->input('video_source') === 'upload'
            && ! ($lesson && $lesson->video_source === 'upload' && $lesson->video_url);

        return [
            'section_id' => [$lesson ? 'nullable' : 'required', 'integer', Rule::exists('sections', 'id')->where('course_id', $course->id)],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Lesson::TYPES)), function ($attr, $value, $fail) use ($lesson) {
                if ($lesson && $lesson->type !== $value && ($lesson->type === 'quiz' || $value === 'quiz')) {
                    $fail('Không thể đổi loại bài giữa trắc nghiệm và video/tài liệu. Hãy tạo bài mới.');
                }
            }],
            'video_source' => [Rule::requiredIf($isVideo), 'nullable', Rule::in(['youtube', 'upload'])],
            'video_url' => [Rule::requiredIf($isVideo && $this->input('video_source') === 'youtube'), 'nullable', 'string', 'max:255',
                'regex:~^(https?://(www\.)?(youtube\.com|youtu\.be)/\S+|[A-Za-z0-9_-]{11})$~'],
            'video_file' => [Rule::requiredIf($needsFile), 'nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:512000'],
            'duration_minutes' => ['nullable', 'numeric', 'min:0', 'max:600'],
            'content' => [Rule::requiredIf($this->input('type') === 'document'), 'nullable', 'string', 'max:50000'],
            'transcript' => ['nullable', 'string', 'max:100000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,zip,rar,doc,docx,ppt,pptx,xls,xlsx,txt', 'max:20480'],
            'remove_attachment' => ['nullable', 'boolean'],
            'is_preview' => ['boolean'],
            'pass_score' => [Rule::requiredIf($this->input('type') === 'quiz'), 'nullable', 'integer', 'between:1,100'],
            'time_limit' => ['nullable', 'integer', 'between:1,180'],
        ];
    }

    public function attributes(): array
    {
        return [
            'section_id' => 'chương',
            'title' => 'tên bài học',
            'type' => 'loại bài',
            'video_source' => 'nguồn video',
            'video_url' => 'link YouTube',
            'video_file' => 'file video',
            'duration_minutes' => 'thời lượng',
            'content' => 'nội dung',
            'transcript' => 'transcript',
            'attachment' => 'tài liệu đính kèm',
            'pass_score' => 'điểm đạt',
            'time_limit' => 'thời gian làm bài',
        ];
    }

    public function messages(): array
    {
        return [
            'video_url.regex' => 'Link YouTube không hợp lệ.',
            'video_file.max' => 'File video tối đa 500MB.',
            'attachment.max' => 'Tài liệu đính kèm tối đa 20MB.',
        ];
    }
}
