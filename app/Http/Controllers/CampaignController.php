<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampaignRequest;
use App\Models\Campaign;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    public function index(): View
    {
        return view('admin.campaigns.index', ['campaigns' => Campaign::all()]);
    }

    public function create(): View
    {
        return view('admin.campaigns.create');
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        $validated         = $request->validated();
        $validated['slug'] = strtolower(Str::slug($validated['name']));

        Campaign::create($validated);

        return redirect()->route('campaigns.index');
    }
}
