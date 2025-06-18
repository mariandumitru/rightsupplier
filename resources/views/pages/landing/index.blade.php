<x-guest-layout :metaTitle="$metaTitle" :metaDescription="$metaDescription" :metaKeywords="$metaKeywords">

    <!-- HERO SECTION -->
    <section class="bg-white dark:bg-gray-900">
        <div class="relative max-w-screen-xl px-4 py-20 mx-auto lg:py-32">
            <!-- Background Grid -->
            <div class="absolute inset-0 z-0 opacity-25 dark:opacity-10">
                <div class="absolute inset-0 bg-white dark:bg-gray-900 [mask-image:radial-gradient(100%_100%_at_top,white,transparent)]"></div>
                <svg class="absolute inset-0 h-full w-full stroke-gray-200 dark:stroke-gray-800" fill="none">
                    <defs>
                        <pattern id="hero-pattern" x="0" y="0" width="80" height="80" patternUnits="userSpaceOnUse">
                            <path d="M 0 80 V 0 H 80" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" stroke-width="0" fill="url(#hero-pattern)" />
                </svg>
            </div>

            <div class="relative z-10 grid gap-16 lg:grid-cols-12">
                <div class="mr-auto place-self-center lg:col-span-7">
                    <h1 class="max-w-2xl mb-4 text-4xl font-extrabold leading-none tracking-tight md:text-5xl xl:text-6xl dark:text-white">
                        {{ __('landing.headline') }}
                    </h1>
                    <p class="max-w-2xl mb-8 font-light text-gray-500 lg:mb-10 md:text-lg lg:text-xl dark:text-gray-400">
                        {{ __('landing.clients_head_description') }}
                    </p>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('demand_categories') }}" class="inline-flex items-center justify-center gap-2 px-6 py-4 text-base font-bold text-center text-white bg-blue-600 rounded-xl hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900 shadow-lg shadow-blue-500/20 transform hover:scale-105 transition-all duration-300">
                            <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.045 3.007 12.31 3a1.965 1.965 0 0 0-1.4.585l-7.33 7.394a2 2 0 0 0 0 2.805l6.573 6.631a1.957 1.957 0 0 0 1.4.585 1.965 1.965 0 0 0 1.4-.585l7.409-7.477A2 2 0 0 0 21 11.479v-5.5a2.972 2.972 0 0 0-2.955-2.972Zm-2.452 6.438a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/>
                            </svg>
                            <span>{{ __('landing.add_demand') }}</span>
                        </a>
                        <a href="{{ route('how_it_works.buyers') }}" class="inline-flex items-center justify-center gap-2 px-6 py-4 text-base font-bold text-center text-gray-900 border border-transparent rounded-xl hover:text-blue-600 dark:text-white dark:hover:text-blue-400 transition-all">
                            <span>{{ __('landing.how_it_works') }}</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>
                <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                    <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/landing/hero_1.webp" alt="hero image" class="rounded-3xl shadow-2xl">
                </div>
            </div>
        </div>
    </section>

    <!-- CLIENT BENEFITS SECTION -->
    <section class="bg-gray-50 dark:bg-gray-900/70 py-20 sm:py-28">
        <div class="max-w-screen-xl px-4 mx-auto">
            <div class="items-center gap-16 lg:grid lg:grid-cols-2">
                <div class="text-gray-500 sm:text-lg dark:text-gray-400">
                    <h2 class="mb-4 text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white">{{ __('landing.client_benefits.title') }}</h2>
                    <ul role="list" class="pt-8 space-y-4">
                        <li class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            </div>
                            <span class="flex-1 text-base font-medium leading-tight text-gray-700 dark:text-gray-300">{{ __('landing.client_benefits.benefit_1') }}</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            </div>
                            <span class="flex-1 text-base font-medium leading-tight text-gray-700 dark:text-gray-300">{{ __('landing.client_benefits.benefit_2') }}</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            </div>
                            <span class="flex-1 text-base font-medium leading-tight text-gray-700 dark:text-gray-300">{{ __('landing.client_benefits.benefit_3') }}</span>
                        </li>
                    </ul>
                </div>
                <div class="mt-12 lg:mt-0">
                    <img class="w-full rounded-3xl shadow-2xl" src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/landing/client.webp" alt="restaurant image">
                </div>
            </div>
        </div>
    </section>

    <!-- CATEGORIES SECTION -->
    <section class="bg-white dark:bg-gray-900 py-20 sm:py-28">
        <div class="px-4 mx-auto max-w-screen-xl">
            <div class="max-w-screen-md mx-auto text-center mb-16">
                <h2 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('landing.categories.title') }}</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', ['slug' => $category->slug]) }}" class="group block overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-800 hover:shadow-xl hover:border-blue-200 dark:hover:border-blue-800 transition-all duration-300">
                        <div class="relative">
                            <img class="w-full h-40 sm:h-48 object-cover transition-transform duration-300 group-hover:scale-105" src="{{ url($category->image_url) }}" alt="image for {{ App::isLocale('ro') ? $category->name_ro : $category->name}}">
                        </div>
                        <div class="p-4 bg-white dark:bg-gray-800/50">
                            <h3 class="text-gray-900 dark:text-white text-base font-bold truncate">
                                {{ App::isLocale('ro') ? $category->name_ro : $category->name }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="text-center mt-16">
                <a href="{{ route('demand_categories') }}" class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-4 text-base font-medium text-center text-white bg-blue-600 rounded-xl hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                    {{ __('landing.categories.explore_client_categories') }}
                </a>
            </div>
        </div>
    </section>

</x-guest-layout>
