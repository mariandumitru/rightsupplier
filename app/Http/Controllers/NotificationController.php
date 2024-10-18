<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendEmailsRequest;
use App\Imports\InvitationImport;
use App\Models\MembershipInvitation;
use App\Services\Notification\NotificationServiceInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Maatwebsite\Excel\Facades\Excel;

class NotificationController extends Controller
{
    public function sendEmail(
        SendEmailsRequest $request,
        NotificationServiceInterface $notificationService
    )
    {
        $validated = $request->validated();
    }

    public function createMembershipInvitation(): View
    {
        $invitations = MembershipInvitation::orderBy('status', 'asc')->paginate(50);

        return view(
            'admin.emails.membership_invitation',
            ['invitations' => $invitations]
        );
    }

    public function storeMembershipInvitation(
        NotificationServiceInterface $service
    ): RedirectResponse
    {
        $import = new InvitationImport();
        Excel::import($import, request()->file('invitation'));
        $emailsChunks = $import->getEmails()->chunk(50);
        $service->createBulkMembershipInvitation($emailsChunks);

        return redirect()->route('membership_invitation.create');
    }
}
