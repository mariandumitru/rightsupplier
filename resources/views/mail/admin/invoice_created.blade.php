<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Invoice successfully created in Oblio</title>
    </head>
    <body>
        <section style="max-width: 640px; padding: 24px; margin: auto; background-color: white;">
            <main>
                <h2 style="color: #374151; font-size: 24px; font-weight: bold; margin-top: 24px;">Invoice successfully created in Oblio for {{ $invoiceDto->companyName }}</h2>

                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">Status: {{ $invoiceDto->status ?? '-' }}</p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">Status message: {{ $invoiceDto->statusMessage ?? '-' }}</p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">Series: {{ $invoiceDto->seriesName ?? '-' }} {{ $invoiceDto->number ?? '-' }}</p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">Link: {{ $invoiceDto->link ?? '-' }}</p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">Einvoice: {{ $invoiceDto->einvoice ?? '-' }}</p>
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
