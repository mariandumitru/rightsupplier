<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Ne lead payment</title>
    </head>
    <body>
        <section style="max-width: 640px; padding: 24px; margin: auto; background-color: white;">
            <main>
                <h2 style="color: #374151; font-size: 24px; font-weight: bold; margin-top: 24px;">We have a new lead payment.</h2>

                <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">Supplier: {{ $supplier }}</p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">Client: {{ $client }} </p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">Price: €{{ $price }} </p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px; font-weight: bold">Description: {{ $description }} </p>
            </main>
        </section>
    </body>
</html>
