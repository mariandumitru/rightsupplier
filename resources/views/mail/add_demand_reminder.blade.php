<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Right Supplier</title>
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
                @if(\Illuminate\Support\Facades\App::isLocale('ro'))
                    <img style="width: 100%; height: 50%; object-fit: cover; border-radius: 8px;"
                         src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/email/demand_ro.png"
                         alt="">
                @else
                    <img style="width: 100%; height: 50%; object-fit: cover; border-radius: 8px;"
                         src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/email/demand_en.png"
                         alt="">
                @endif
                <h2 style="color: #374151; font-size: 24px; font-weight: bold; margin-top: 24px;">{{ __('add_demand_reminder.greeting', ['name' => $user->first_name]) }},</h2>

                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">{{ __('add_demand_reminder.body.p1') }}</p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">{{ __('add_demand_reminder.body.p2') }}</p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">{{ __('add_demand_reminder.body.p3') }}</p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">
                    <a href="https://rightsupplier.eu/login"
                       style="font-size:18px; font-weight: bold; color: indigo; text-decoration: none;">
                        {{ __('add_demand_reminder.action') }}
                    </a>
                </p>

                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">{{ __('add_demand_reminder.closing.p1') }}</p>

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
                <p style="color: #6b7280; font-size: 14px;">{{ __('common.data_security') }}</p>

                <p style="color: #6b7280; font-size: 14px;">© {{\Carbon\Carbon::now()->year}} <a
                        href="https://rightsupplier.eu">RightSupplier™</a>. {{ __('common.rights_reserved') }}
                </p>
            </footer>
        </section>
    </body>
</html>
