<section class="bg-white dark:bg-gray-900">
    <div class="px-4 mx-auto max-w-screen-xl">
        <section class="bg-white dark:bg-gray-900">
            <div class="py-5 px-4 mx-auto max-w-screen-md text-center">
                <h1 class="mb-4 text-xs md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('landing.categories.title') }}</h1>
            </div>
        </section>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
            @foreach($categories as $category)
                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                    <a href="{{ route('categories.show', ['slug' => $category->slug]) }}">
                        <h2 class="text-gray-900 dark:text-white text-xs md:text-lg font-medium md:font-bold m-2 p-2">{{ App::isLocale('ro') ? $category->name_ro : $category->name }}</h2>
                        <img class="w-full h-auto object-cover" src="{{ url($category->image_url) }}"
                             alt="image for {{ App::isLocale('ro') ? $category->name_ro : $category->name}}">
                    </a>
                </div>
            @endforeach
        </div>
        <div class="m-5 space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
{{--            <a href="{{ route('offering_categories') }}"--}}
{{--               class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-medium text-center text-white border border-gray-200 rounded-lg sm:w-auto bg-orange-400 hover:bg-orange-500 focus:ring-4 focus:ring-gray-100 dark:text-white dark:border-gray-700 dark:hover:bg-gray-700 dark:focus:ring-gray-800"--}}
{{--            >--}}
{{--                <svg class="w-6 h-6 text-white dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">--}}
{{--                    <path d="M18.045 3.007 12.31 3a1.965 1.965 0 0 0-1.4.585l-7.33 7.394a2 2 0 0 0 0 2.805l6.573 6.631a1.957 1.957 0 0 0 1.4.585 1.965 1.965 0 0 0 1.4-.585l7.409-7.477A2 2 0 0 0 21 11.479v-5.5a2.972 2.972 0 0 0-2.955-2.972Zm-2.452 6.438a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/>--}}
{{--                </svg>--}}
{{--                {{ __('landing.categories.explore_supplier_categories') }}--}}
{{--            </a>--}}
            <a href="{{ route('demand_categories') }}"
               class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-medium text-center text-white border border-gray-200 rounded-lg sm:w-auto bg-green-400 hover:bg-green-500 focus:ring-4 focus:ring-gray-100 dark:text-white dark:border-gray-700 dark:hover:bg-gray-700 dark:focus:ring-gray-800"
            >
                <svg class="w-6 h-6 text-white dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M14 7h-4v3a1 1 0 0 1-2 0V7H6a1 1 0 0 0-.997.923l-.917 11.924A2 2 0 0 0 6.08 22h11.84a2 2 0 0 0 1.994-2.153l-.917-11.924A1 1 0 0 0 18 7h-2v3a1 1 0 1 1-2 0V7Zm-2-3a2 2 0 0 0-2 2v1H8V6a4 4 0 0 1 8 0v1h-2V6a2 2 0 0 0-2-2Z" clip-rule="evenodd"/>
                </svg>
                {{ __('landing.categories.explore_client_categories') }}
            </a>
        </div>
    </div>
</section>
