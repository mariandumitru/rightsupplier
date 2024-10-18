<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                    <h2 class="mb-4 text-xs md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">Email notifications</h2>
                </div>
            </section>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-8">
                <div
                    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                    <a href="{{ route('membership_invitation.create') }}">
                        <h2 class="text-gray-900 dark:text-white text-xs md:text-xl font-medium md:font-bold m-2 p-2">Upload Membership invitation emails</h2>
                        <img class="w-full h-auto object-cover"
                             src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/admin/email_invitation.webp"
                             alt="image for">
                    </a>
                </div>
                <div
                    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                    <a href="{{ route('show.emails.form') }}">
                        <h2 class="text-gray-900 dark:text-white text-xs md:text-xl font-medium md:font-bold m-2 p-2">Send emails manually</h2>
                        <img class="w-full h-auto object-cover"
                             src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/admin/email_sent.webp"
                             alt="image for">
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
