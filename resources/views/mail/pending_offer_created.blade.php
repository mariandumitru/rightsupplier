<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('welcome_email_client.meta_title') }}</title>
    </head>
    <body>
        <section style="max-width: 640px; padding: 24px; margin: auto; background-color: white;">
            <header style="text-align: center; margin-bottom: 24px;">
                <nav style="margin-top: 24px;">
                    <a href="https://rightsupplier.eu/login"
                       style="color: #2563eb; text-decoration: none; padding: 8px;"
                       aria-label="Reddit">{{ __('auth.login') }}</a>
                    <a href="https://rightsupplier.eu/how-it-works/buyers"
                       style="color: #2563eb; text-decoration: none; padding: 8px;"
                       aria-label="Reddit">
                        {{ __('messages.how_it_works') }}?
                    </a>
                    <a href="https://rightsupplier.eu/contact"
                       style="color: #2563eb; text-decoration: none; padding: 8px;" aria-label="Reddit"> Contact </a>
                </nav>
            </header>

            <main>
                <img style="width: 50%; height: 50%; object-fit: cover; border-radius: 8px;"
                     src="{{ $image }}"
                     alt="">
                <h2 style="color: #374151; font-size: 24px; font-weight: bold; margin-top: 24px;">{{ __('offer.created_notification.greeting', ['user' => $user->first_name, 'offer' => $offer]) }},</h2>

                <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">{{ __('offer.created_notification.line') }}</p>

                <div style="margin-top: 30px;">
                    <p style="color: #4b5563; line-height: 16px;">{{ __('common.signature.greeting') }},</p>
                    <p style="color: #4b5563; line-height: 16px;">{{ __('common.signature.from') }}</p>
                    <p style="color: #4b5563; line-height: 16px;">{{ __('common.signature.phone') }}</p>
                    <a href="https://rightsupplier.eu">
                        <img style="width: 100px; height: auto;"
                             src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png"
                             alt="RightSupplier Logo"
                             width="100" height="100"
                        >
                    </a>
                </div>
            </main>
            <footer style="margin-top: 24px;">
                <p style="color: #6b7280; font-size: 14px;">{{ __('welcome_email_client.privacy') }}</p>

                <p style="color: #6b7280; font-size: 14px;">© {{\Carbon\Carbon::now()->year}} <a
                        href="https://rightsupplier.eu">RightSupplier™</a>. {{ __('common.rights_reserved') }}
                </p>
            </footer>
        </section>
    </body>
</html>
