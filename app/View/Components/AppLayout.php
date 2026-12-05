<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Layout chính phía người học: <x-app-layout title="..." description="..." og-image="...">
 */
class AppLayout extends Component
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public ?string $ogImage = null,
        public ?string $ogType = null,
    ) {}

    public function render(): View
    {
        return view('layouts.app');
    }
}
