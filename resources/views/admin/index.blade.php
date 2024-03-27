<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6 ">
            <div class="mx-auto max-w-screen-sm text-center mb-8 lg:mb-16">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">RightSupplier Admin dashboard</h2>
                <p class="font-light text-orange-300 lg:mb-16 sm:text-xl">This is where we push buttons to run the hospitality world</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-8">
                @include('admin.users._buyers_and_sellers')
                <div
                    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                    <a href="{{ route('campaigns.index') }}">
                        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">Campaigns</h1>
                        <img class="w-full h-auto object-cover"
                             src="https://t3.ftcdn.net/jpg/02/99/56/90/240_F_299569000_p2owkcBbZICGt5IFXy1w1mf8Cz780r8g.jpg"
                             alt="campaigns">
                    </a>
                </div>

                <div
                    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                    <a href="{{ route('admin.emails.index') }}">
                        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">Emails</h1>
                        <img class="w-full h-auto object-cover"
                             src="https://t4.ftcdn.net/jpg/01/35/06/45/240_F_135064543_h1y4vDMWg3GuXv5k2v6vX6SuiPrMMnZu.jpg"
                             alt="campaigns">
                    </a>
                </div>
                <div
                    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                    <a href="{{ route('contact.messages.admin.index') }}">
                        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">Received messages</h1>
                        <img class="w-full h-auto object-cover"
                             src="https://t4.ftcdn.net/jpg/05/60/00/99/240_F_560009939_ntsxgLst4pLARJOnmsUJ6kxpUEOm4XvW.jpg"
                             alt="campaigns">
                    </a>
                </div>

                <div
                    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                    <a href="{{ route('searches.index') }}">
                        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">Searches with no results</h1>
                        <img class="w-full h-auto object-cover"
                             src="https://cezagora.fra1.cdn.digitaloceanspaces.com/admin/search.png"
                             alt="campaigns">
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
