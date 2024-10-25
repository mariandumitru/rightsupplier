<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('welcome_email_supplier.meta_title') }}</title>
    </head>
    <body>
        <section style="max-width: 640px; padding: 24px; margin: auto; background-color: white;">
            <header style="text-align: center; margin-bottom: 24px;">
                <nav style="margin-top: 24px;">
                    <a href="https://rightsupplier.eu/login"
                       style="color: #2563eb; text-decoration: none; padding: 8px;"
                       aria-label="Reddit">{{ __('auth.login') }}</a>
                    <a href="https://rightsupplier.eu/how-it-works/sellers"
                       style="color: #2563eb; text-decoration: none; padding: 8px;"
                       aria-label="Reddit">
                        {{ __('messages.how_it_works') }}?
                    </a>
                    <a href="https://rightsupplier.eu/contact"
                       style="color: #2563eb; text-decoration: none; padding: 8px;" aria-label="Reddit"> Contact </a>
                </nav>
            </header>

            <main>
                <img style="width: 100%; height: auto; object-fit: cover; border-radius: 8px;"
                     src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/campaigns/welcome.webp"
                     alt="">

                                <h2 style="color: #374151; font-size: 24px; font-weight: bold; margin-top: 24px;">{{ __('welcome_email_supplier.greeting') }}, {{ $user->first_name}},</h2>

                <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">{{ __('welcome_email_supplier.header') }}</p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">{{ __('welcome_email_supplier.steps.title') }}</p>
                <ol style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">
                    <li>{{ __('welcome_email_supplier.steps.step_1') }}</li>
                    <li>{{ __('welcome_email_supplier.steps.step_2') }}</li>
                    <li>{{ __('welcome_email_supplier.steps.step_3') }}</li>
                </ol>

                <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">
                    {!! __('welcome_email_supplier.login', ['login_start' => '<a href="https://rightsupplier.eu/login" style="font-size:18px; font-weight: bold; color: indigo; text-decoration: none;">', 'login_end' => '</a>', 'how_start' => '<a href="https://rightsupplier.eu/how-it-works/sellers" style="font-size:18px; font-weight: bold; color: indigo; text-decoration: none;">', 'how_end' => '</a>']) !!}
                </p>

                <div style="margin-top: 30px;">
                    <p style="color: #4b5563; line-height: 16px;">{{ __('welcome_email_supplier.signature.greeting') }},</p>
                    <p style="color: #4b5563; line-height: 16px;">{{ __('welcome_email_supplier.signature.from') }}</p>
                    <p style="color: #4b5563; line-height: 16px;">{{ __('welcome_email_supplier.signature.phone') }}</p>
                    <a href="https://rightsupplier.eu">
                        <img style="width: 100px; height: auto;"
                             src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png" alt="RightSupplier Logo"
                             width="100" height="100"
                        >
                    </a>
                </div>
            </main>
            <footer style="margin-top: 24px;">
                <p style="color: #6b7280; font-size: 14px;">{{ __('welcome_email_supplier.privacy') }}</p>

                <p style="color: #6b7280; font-size: 14px;">© {{\Carbon\Carbon::now()->year}} <a
                        href="https://rightsupplier.eu">RightSupplier™</a>. {{ __('welcomed_email_supplier.rights_reserved') }}
                </p>
            </footer>
        </section>
    </body>
</html>
