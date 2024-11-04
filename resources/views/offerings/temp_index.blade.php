<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-4 px-4 mx-auto max-w-screen-xl">
            <div class="text-center">
                <h1 class="mb-4 text-sm md:text-2xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('offer.view_your_categories') }}</h1>
            </div>
            @if($offerings->count() === 0)
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('offer.offerings_list_empty') }}.</p>
                    <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                        <a href="{{ route('offering_categories') }}"
                           class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        >
                            {{ __('categories.add_from_more_categories') }}
                        </a>
                    </p>
                </div>

            @else
                @if($couldHaveLeads)
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-4 px-4 mx-auto max-w-screen-md text-center">
                            <div class="bg-green-50">
                                <h3 class="mb-4 text-xs md:text-2xl tracking-tight font-bold text-red-500 dark:text-white">{{ __('offer.has_leads') }}</h3>
                            </div>
                    </div>
                </section>
                @endif
                <div class="py-4 px-4 mx-auto max-w-screen-md">
                    <p class="text-center text-gray-500 dark:text-gray-400 mr-5">
                        <a href="{{ route('offering_categories') }}" class="inline-flex items-center font-medium text-blue-600 dark:text-blue-500 hover:underline">
                            {{ __('categories.browse_more_categories') }}
                            <svg class="w-4 h-4 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                            </svg>
                        </a>
                    </p>
                    <p class="mb-4 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                        @include('offerings._create_account')
                    </p>
                </div>

                @foreach($offerings as $categoryId => $categoryOfferings)
                    @php $category = \App\Models\Category::find($categoryId); @endphp
                    <div class="mx-auto max-w-2xl lg:max-w-7xl mb-10">
                        <h1 class="text-md md:text-2xl font-bold tracking-tight text-indigo-500">{{ App::isLocale('ro') ? $category->name_ro : $category->name}}</h1>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-8">
                            @foreach($categoryOfferings as $temp)
                                <div
                                    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden p-2"
                                >
                                    <div class="md:mt-4 flex justify-between">
                                        <div>
                                            <h3 class="text-xs md:text-md md:font-bold text-gray-700 dark:text-white m-2">
                                                {{ App::isLocale('ro') ? $temp->subcategory->name_ro : $temp->subcategory->name }}
                                            </h3>
                                        </div>
                                    </div>
                                    <div
                                        class="aspect-h-1 aspect-w-1 w-full rounded-md bg-gray-200 lg:aspect-none lg:h-80">
                                        <img src="{{ url($temp->subcategory->image_url) }}"
                                             alt="{{ $temp->subcategory->name }} image"
                                             class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                                    </div>
                                    <div class="m-2">
                                        @include('offerings._delete_temp_modal')
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>
</x-app-layout>
