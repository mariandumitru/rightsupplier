<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>We have a new contact message!.</title>
    </head>
    <body>
        <section style="max-width: 640px; padding: 24px; margin: auto; background-color: white;">
            <main>
                <h2 style="color: #374151; font-size: 24px; font-weight: bold; margin-top: 24px;">We have a new contact message!.</h2>

                <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">Name: {{ $message->full_name }}</p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">company: {{$message->company}} </p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">email: {{$message->email}} </p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">subject: {{$message->subject}} </p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">message: {{$message->message}} </p>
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
