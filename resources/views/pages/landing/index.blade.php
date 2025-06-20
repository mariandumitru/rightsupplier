<x-guest-layout :metaTitle="$metaTitle" :metaDescription="$metaDescription" :metaKeywords="$metaKeywords">

    <!-- HERO SECTION -->
    <section
        class="relative bg-gradient-to-br from-blue-600 via-blue-100 to-white dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 overflow-hidden">
        <div class="absolute inset-0 z-0 pointer-events-none">
            <svg class="w-full h-full opacity-30" fill="none">
                <defs>
                    <pattern id="hero-2025-pattern" width="80" height="80" patternUnits="userSpaceOnUse">
                        <path d="M 0 80 V 0 H 80" stroke="currentColor" class="text-blue-100 dark:text-gray-800" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#hero-2025-pattern)" />
            </svg>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 py-24 sm:py-32 flex flex-col lg:flex-row items-center gap-12">
            <div class="flex-1 flex flex-col items-start">
                <h1 class="mb-6 text-4xl md:text-6xl font-extrabold tracking-tight leading-tight text-gray-900 dark:text-white drop-shadow-xl">
                    {{ __('landing.headline') }}
                </h1>
                <p class="mb-10 text-lg md:text-2xl font-light text-gray-700 dark:text-gray-300 max-w-2xl">
                    {{ __('landing.clients_head_description') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('demand_categories') }}"
                       class="inline-flex items-center gap-2 px-7 py-4 rounded-2xl bg-blue-600 text-white font-bold text-base shadow-xl hover:bg-blue-700 hover:scale-105 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900 transition-all duration-300">
                        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                             height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M18.045 3.007 12.31 3a1.965 1.965 0 0 0-1.4.585l-7.33 7.394a2 2 0 0 0 0 2.805l6.573 6.631a1.957 1.957 0 0 0 1.4.585 1.965 1.965 0 0 0 1.4-.585l7.409-7.477A2 2 0 0 0 21 11.479v-5.5a2.972 2.972 0 0 0-2.955-2.972Zm-2.452 6.438a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z" />
                        </svg>
                        <span>{{ __('landing.add_demand') }}</span>
                    </a>
                    <a href="{{ route('how_it_works.buyers') }}"
                       class="inline-flex items-center gap-2 px-7 py-4 rounded-2xl border border-blue-100 dark:border-gray-800 text-gray-900 dark:text-white font-bold text-base hover:text-blue-600 dark:hover:text-blue-400 hover:border-blue-400 transition-all duration-200">
                        <span>{{ __('landing.how_it_works') }}</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="flex-1 hidden lg:flex justify-end">
                <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/landing/hero_1.webp" alt="hero image"
                     class="rounded-3xl shadow-2xl w-[420px] h-auto object-cover ring-4 ring-blue-100 dark:ring-blue-900">
            </div>
        </div>
    </section>

    <!-- CLIENT BENEFITS SECTION -->
    <section
        class="bg-gradient-to-br from-white via-blue-50 to-blue-100 dark:from-gray-900 dark:via-gray-900/70 dark:to-gray-900 py-24">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="mb-6 text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        {{ __('landing.client_benefits.title') }}
                    </h2>
                    <ul role="list" class="space-y-6 pt-6">
                        <li class="flex gap-4">
                            <div
                                class="flex-shrink-0 w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center shadow-inner">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="currentColor"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span
                                class="flex-1 text-lg font-medium text-gray-700 dark:text-gray-300">{{ __('landing.client_benefits.benefit_1') }}</span>
                        </li>
                        <li class="flex gap-4">
                            <div
                                class="flex-shrink-0 w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center shadow-inner">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="currentColor"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span
                                class="flex-1 text-lg font-medium text-gray-700 dark:text-gray-300">{{ __('landing.client_benefits.benefit_2') }}</span>
                        </li>
                        <li class="flex gap-4">
                            <div
                                class="flex-shrink-0 w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center shadow-inner">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="currentColor"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span
                                class="flex-1 text-lg font-medium text-gray-700 dark:text-gray-300">{{ __('landing.client_benefits.benefit_3') }}</span>
                        </li>
                    </ul>
                </div>
                <div class="flex justify-center">
                    <img class="w-full max-w-md rounded-3xl shadow-2xl ring-4 ring-blue-100 dark:ring-blue-900"
                         src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/landing/client.webp"
                         alt="restaurant image">
                </div>
            </div>
        </div>
    </section>

    <!-- CATEGORIES SECTION -->
    <section class="bg-white dark:bg-gray-900 py-24">
        <div class="max-w-7xl mx-auto px-4">
            <div class="max-w-2xl mx-auto text-center mb-20">
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight mb-4">{{ __('landing.categories.title') }}</h2>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-8">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', ['slug' => $category->slug]) }}"
                       class="group block rounded-3xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/60 shadow-md hover:shadow-2xl hover:border-blue-300 dark:hover:border-blue-500 transform hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                        <div class="relative">
                            <img
                                class="w-full h-44 sm:h-52 object-cover transition-transform duration-300 group-hover:scale-105"
                                src="{{ url($category->image_url) }}"
                                alt="image for {{ App::isLocale('ro') ? $category->name_ro : $category->name}}">
                        </div>
                        <div class="p-5">
                            <h3 class="text-gray-900 dark:text-white text-lg font-bold truncate">
                                {{ App::isLocale('ro') ? $category->name_ro : $category->name }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="text-center mt-20">
                <a href="{{ route('demand_categories') }}"
                   class="inline-flex items-center justify-center px-10 py-4 rounded-2xl bg-blue-600 text-white text-lg font-semibold shadow-xl hover:bg-blue-700 hover:scale-105 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900 transition-all duration-300">
                    {{ __('landing.categories.explore_client_categories') }}
                </a>
            </div>
        </div>
    </section>

</x-guest-layout>
