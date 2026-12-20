<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private SettingService $settings) {}

    public function edit(): View
    {
        return view('admin.settings.index', ['settings' => $this->settings->values()]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $this->settings->update($request);

        return ResponseHelper::back('Settings saved. The website shows them now.');
    }
}
