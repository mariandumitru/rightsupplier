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
            <h2 class="mb-10 text-lg md:text-2xl font-light text-gray-700 dark:text-gray-300 max-w-2xl">
                {{ __('landing.subheadline') }}
            </h2>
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
            <img src="https://rightsupplier-prod.s3.eu-central-1.amazonaws.com/home/hero.png" alt="hero image"
                 class="rounded-3xl shadow-2xl w-[420px] h-auto object-cover ring-4 ring-blue-100 dark:ring-blue-900">
        </div>
    </div>
</section>
