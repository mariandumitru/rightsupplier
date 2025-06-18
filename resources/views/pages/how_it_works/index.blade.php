<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('messages.how_it_works') }}</h1>
            <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400 max-w-3xl mx-auto">
                Whether you're looking to source products or find new customers, our process is simple and direct. Choose your path below to get started.
            </p>
        </div>
    </section>

    <!-- Role Selection Section -->
    <section class="bg-white dark:bg-gray-900 py-12 md:py-20">
        <div class="px-4 mx-auto max-w-screen-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                <!-- Buyers Card -->
                <a href="{{ route('how_it_works.buyers') }}"
                   class="group block text-center p-8 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg transform hover:-translate-y-2 transition-transform duration-300">
                    <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/how_it_works/horeca_owner_1.webp"
                         alt="For HoReCa Owners" class="rounded-lg mb-6 w-full h-64 object-cover">
                    <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ __('common.for_clients') }}</h2>
                    <p class="font-normal text-gray-500 dark:text-gray-400 mb-6">Learn how to post demands and receive direct offers from quality suppliers.</p>
                    <span
                        class="inline-flex items-center text-lg font-semibold text-blue-600 dark:text-blue-400 group-hover:underline">
                        See the Steps
                        <svg class="w-4 h-4 ml-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                             fill="none" viewBox="0 0 14 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M1 5h12m0 0L9 1m4 4L9 9" />
                        </svg>
                    </span>
                </a>
                <!-- Suppliers Card -->
                <a href="{{ route('how_it_works.sellers') }}"
                   class="group block text-center p-8 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg transform hover:-translate-y-2 transition-transform duration-300">
                    <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/how_it_works/supplier.webp"
                         alt="For Suppliers" class="rounded-lg mb-6 w-full h-64 object-cover">
                    <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ __('common.for_suppliers') }}</h2>
                    <p class="font-normal text-gray-500 dark:text-gray-400 mb-6">Discover how to find new customers by getting access to verified leads.</p>
                    <span
                        class="inline-flex items-center text-lg font-semibold text-blue-600 dark:text-blue-400 group-hover:underline">
                        See the Steps
                        <svg class="w-4 h-4 ml-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                             fill="none" viewBox="0 0 14 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M1 5h12m0 0L9 1m4 4L9 9" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </section>
</x-guest-layout>
