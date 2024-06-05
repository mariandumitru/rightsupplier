<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>RightSupplier</title>
    </head>
    <body>
        <section style="max-width: 640px; padding: 24px; margin: auto; background-color: white;">
            <header style="text-align: center; margin-bottom: 24px;">
                <a href="https://www.rightsupplier.eu">
                    <img style="width: 288px; height: auto;" src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png" alt="RightSupplier Logo" width="150" height="150">
                </a>

                <nav style="margin-top: 24px;">
                    <a href="https://www.rightsupplier.eu" style="color: #2563eb; text-decoration: none; padding: 8px;"
                       aria-label="Reddit"> Home </a>
                    <a href="https://www.rightsupplier.eu/help" style="color: #2563eb; text-decoration: none; padding: 8px;"
                       aria-label="Reddit"> Help </a>
                    <a href="https://www.rightsupplier.eu/contact"
                       style="color: #2563eb; text-decoration: none; padding: 8px;" aria-label="Reddit"> Contact </a>
                </nav>
            </header>

            <main>
                <img style="width: 100%; height: auto; object-fit: cover; border-radius: 8px;"
                     src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/campaigns/welcome.webp"
                     alt="">

                <h2 style="color: #374151; font-size: 24px; font-weight: bold; margin-top: 24px;">Hello {{ $user->first_name}},</h2>

                <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">
                    We're delighted to welcome you to RightSupplier, the dedicated hub made for hospitality industry. As a professional within the hospitality industry, you're now in the perfect place to discover and connect with hotels, restaurants and coffee shops owners and with relevant suppliers.
                </p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">
                    Embrace the world of hospitality like never before with RightSupplier.
                </p>
                <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">
                Login, add your company details and receive our 100 credits signup bonus.Use our bonus to explore our extensive range of products and services subcategories designed to empower your business
                </p>

                <p style="margin-top: 8px; color: #4b5563; line-height: 24px;">
                    Thanks, <br>
                    RightSupplier Team
                </p>

                <a href="https://www.rightsupplier.eu/login"
                   style="background-color: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: 500; margin-top: 32px; display: inline-block;">Login</a>
            </main>

            <footer style="margin-top: 24px;">
                <p style="color: #6b7280; font-size: 14px;">Committed to Your Privacy</p>
                <p style="color: #6b7280; font-size: 14px;">Your privacy and data security are paramount to us. All information on our platform is treated with the highest standard of confidentiality and is fully compliant with data protection regulations.</p>

                <p style="color: #6b7280; font-size: 14px;">© {{\Carbon\Carbon::now()->year}} <a
                        href="https://www.rightsupplier.eu">RightSupplier™</a>. All Rights Reserved.</p>
            </footer>
        </section>
    </body>
</html>
