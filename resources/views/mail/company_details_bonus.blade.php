<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('common.meta_title') }}</title>
    </head>
    <body>
        <section style="max-width: 640px; padding: 24px; margin: auto; background-color: white;">
            <header style="text-align: center; margin-bottom: 24px;">
                <nav style="margin-top: 24px;">
                    <a href="https://rightsupplier.eu" style="color: #2563eb; text-decoration: none; padding: 8px;"
                       aria-label="Login">{{ __('nav.login') }}</a>
                    <a href="https://rightsupplier.eu/help" style="color: #2563eb; text-decoration: none; padding: 8px;"
                       aria-label="How it works">{{ __('nav.how_it_works') }}</a>
                    <a href="https://rightsupplier.eu/contact"
                       style="color: #2563eb; text-decoration: none; padding: 8px;"
                       aria-label="Contact">{{ __('nav.contact') }}</a>
                </nav>
            </header>

            <main>
                <img style="width: 100%; height: 50%; border-radius: 8px;"
                     src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/campaigns/20-credits.webp"
                     alt="">

                {{--                <h2 style="color: #374151; font-size: 24px; font-weight: bold; margin-top: 24px;">{{ __('company_details_bonus.greeting') }}, {{ $user->getFullName() }},</h2>--}}
                <h2 style="color: #374151; font-size: 24px; font-weight: bold; margin-top: 24px;">{{ __('company_details_bonus.greeting') }}, VASILE,</h2>

                <p style="font-size: 16px; margin-top: 14px; color: #4b5563; line-height: 24px;">{{ __('company_details_bonus.good_news') }}</p>
                <p style="font-size: 16px; margin-top: 14px; color: #4b5563; line-height: 24px;">{{ __('company_details_bonus.unlock_leads') }}</p>

                <div style="margin-top: 24px;;">
                    <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">{{ __('common.rs_thanks') }},<br>
                        {{ __('common.rs_team') }}
                    </p>
                </div>
                <a href="https://rightsupplier.eu/login"
                   style="background-color: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: 500; margin-top: 32px; display: inline-block;">{{ __('auth.login') }}</a>
            </main>

            <footer style="margin-top: 24px;">
                <p style="color: #6b7280; font-size: 14px;">{{ __('common.commited_privacy') }}</p>
                <p style="color: #6b7280; font-size: 14px;">{{ __('common.data_security') }}</p>

                <p style="color: #6b7280; font-size: 14px;">© {{\Carbon\Carbon::now()->year}}<a
                        href="https://rightsupplier.eu">RightSupplier™</a>.{{ __('common.rights_reserved') }}.
                </p>
            </footer>
        </section>
    </body>
</html>
