<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Layout trang học toàn màn hình: <x-learning-layout :title="..." :course-title="..." :progress="..." :back-url="...">
 */
class LearningLayout extends Component
{
    public function __construct(
        public ?string $title = null,
        public ?string $courseTitle = null,
        public int|float $progress = 0,
        public ?string $backUrl = null,
    ) {}

    public function render(): View
    {
        return view('layouts.learning');
    }
}
