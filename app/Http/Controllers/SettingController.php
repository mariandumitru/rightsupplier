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

    public function store(StoreSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Setting::updateOrCreate($validated);

        return redirect()->back();
    }
}
