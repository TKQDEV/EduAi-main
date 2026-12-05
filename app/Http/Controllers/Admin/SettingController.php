<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Services\Admin\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Cài đặt website (bảng settings dạng key-value). Khai báo trường: Setting::FIELDS */
class SettingController extends Controller
{
    public function __construct(private readonly SettingService $settings) {}

    public function edit(): View
    {
        return view('admin.settings', [
            'groups' => $this->settings->groups(),
            'values' => $this->settings->values(),
        ]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $this->settings->save($request->validated());

        return back()->with('success', 'Đã lưu cài đặt.');
    }
}
