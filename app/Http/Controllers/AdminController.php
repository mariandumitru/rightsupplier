<?php

namespace App\Http\Controllers;

use App\Mail\SignupInvitation;
use App\Models\Company;
use App\Models\Demand;
use App\Models\Lead;
use App\Models\Offering;
use App\Models\User;
use App\Services\Stats\StatsServiceInterface;
use App\Services\User\UserServiceInterface;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function showAdminPage(): View
    {
        return view('admin.index');
    }

    public function adminEmailsIndex(): View
    {
        return view('admin.emails.index');
    }

    public function previewEmail(string $emailName): View
    {
        $name = $emailName;
        $user = $this->authUser();

        return view(sprintf('vendor.notifications.%s', $name), ['user' => $user]);
    }

    public function testEmail(): View|RedirectResponse
    {
        $user = $this->authUser();

        try {
            Mail::to($user->email)->send(new SignupInvitation('ro'));
        } catch (Exception $e) {
            return view('error', ['error' => $e->getMessage()]);
        }

        return redirect()->route('dashboard');
    }

    public function displayStats(StatsServiceInterface $statsService): View
    {
        return view('admin.stats', ['data' => $statsService->getStatsForAdmin()]);
    }
}
