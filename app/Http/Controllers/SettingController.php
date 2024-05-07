<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSettingRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('settings.index');
    }

    public function update(StoreSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $setting = Setting::where(['user_id' => $this->authUser()->id, 'name' => $validated['name']])->first();
        $setting->value = $validated['value'];
        $setting->save();

        return redirect()->back();
    }
}
