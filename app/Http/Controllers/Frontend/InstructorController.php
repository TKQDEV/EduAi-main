<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Frontend\InstructorProfileService;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function __construct(private readonly InstructorProfileService $profiles) {}

    /** Hồ sơ công khai của giảng viên */
    public function show(User $instructor): View
    {
        return view('frontend.instructors.show', $this->profiles->pageData($instructor));
    }
}
