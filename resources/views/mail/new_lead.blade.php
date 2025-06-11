<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>{{ __('lead_notification.subject', ['company' => $user->company?->name ?? '']) }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    </head>
    <body style="margin:0; padding:0; background:#f4f6fb; font-family:system-ui,sans-serif;">

        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6fb; min-height:100vh;">
            <tr>
                <td align="center">
                    <table width="100%" cellpadding="0" cellspacing="0"
                           style="max-width:420px; background:#fff; border-radius:14px; margin:32px 0; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                        <tr>
                            <td style="padding: 32px 32px 16px 32px; text-align: center;">
                                {{-- Optional: Logo --}}
                                <a href="https://rightsupplier.eu" style="display:inline-block;margin-bottom:20px;">
                                    <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/email/rs.png"
                                         alt="RightSupplier" height="40" style="border-radius:8px;border:none;" />
                                </a>
                                <h1 style="margin:0 0 16px 0; font-size:1.4rem; color:#222;">
                                    {{ __('lead_notification.subject', ['company' => $user->company?->name ?? '']) }}
                                </h1>
                                <p style="margin:0 0 14px 0; color:#4a5568; font-size:1.05rem;">
                                    {{ __('lead_notification.greeting') }} {{ $user->first_name ?? '' }},
                                </p>
                                <p style="margin:0 0 10px 0; color:#222; font-size:1rem;">
                                    {{ __('lead_notification.buyer_identified') }}
                                </p>
                                <p style="margin:0 0 18px 0; color:#222; font-size:1rem;">
                                    {{ __('lead_notification.call_to_action') }}
                                </p>
                                <a href="{{ route('leads.locked.index') }}"
                                   style="display:inline-block;padding:12px 32px;background:#2563eb;color:#fff;border-radius:8px;text-decoration:none;font-weight:600;font-size:1rem;letter-spacing:0.5px;margin:20px 0;">
                                    {{ __('lead_notification.link') }}
                                </a>
                                <p style="margin:36px 0 0 0; color:#718096; font-size:0.97rem;">
                                    {{ __('lead_notification.thank_you') }}
                                </p>
                                <p style="margin:10px 0 0 0; color:#CBD5E1; font-size:0.86rem;">
                                    &copy; {{ now()->year }} RightSupplier
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

    </body>
</html>
