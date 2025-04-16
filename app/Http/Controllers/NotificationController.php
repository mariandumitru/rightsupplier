<?php

namespace App\Http\Controllers;

use App\Imports\InvitationImport;
use App\Models\MembershipInvitation;
use App\Models\Notification;
use App\Services\Notification\NotificationServiceInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class NotificationController extends Controller
{
    public function index(): View
    {
        $unreadNotifications = Notification::where('user_id', Auth::id())
                                           ->whereNull('read_at')
                                           ->orderBy('created_at', 'desc')
                                           ->paginate(15); // or whatever

        return view('notifications.index', compact('unreadNotifications'));
    }

    public function markAsRead(Notification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->markAsRead();          // sets read_at = now()

        return redirect()->route($notification->url);
    }

    public function createMembershipInvitation(): View
    {
        $invitations = MembershipInvitation::orderBy('status', 'asc')->paginate(50);

        return view('admin.emails.membership_invitation', ['invitations' => $invitations]);
    }

    public function storeMembershipInvitation(NotificationServiceInterface $service): RedirectResponse
    {
        $import = new InvitationImport();
        Excel::import($import, request()->file('invitation'));
        $emailsChunks = $import->getEmails()->chunk(50);
        $service->saveBulkMembershipInvitations($emailsChunks);

        return redirect()->route('membership_invitation.create');
    }
}
