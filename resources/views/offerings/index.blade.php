<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-4 px-4 mx-auto max-w-screen-xl">
            <div class="text-center">
                <h1 class="text-sm md:text-xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('offer.view_your_categories') }}</h1>
            </div>
            @if($offerings->count() === 0)
                <div class="py-4 px-4 mx-auto max-w-screen-md">
                    <p class="mb-4 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('offer.offerings_list_empty') }}.</p>
                    <p class="mb-4 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                        <a href="{{ route('offering_categories') }}" class="text-blue-500 font-bold">
                            {{ __('messages.click_here') }}
                        </a>
                        {{ __('messages.and_add_more') }}.
                    </p>
                </div>
            @else
                <div class="py-4 px-4 mx-auto max-w-screen-md">
                    <p class="mb-4 text-center text-gray-500 dark:text-gray-400">
                        <a href="{{ route('offering_categories') }}" class="text-blue-500 font-bold">
                            {{ __('messages.click_here') }}
                        </a> {{ __('messages.and_add_more') }}.
                    </p>
                </div>

                @foreach($offerings as $categoryId => $categoryOfferings)
                    @php $category = $categoryOfferings->first()->subcategory->category; @endphp
                    <div class="mx-auto max-w-2xl lg:max-w-7xl mb-6">
                        <h1 class="text-md md:text-xl font-bold tracking-tight text-indigo-500">{{ App::isLocale('ro') ? $category->name_ro : $category->name}}</h1>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-8">
                            @foreach($categoryOfferings as $offering)
                                <div
                                    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden p-2">
                                    <div class="md:mt-4 flex justify-between">
                                        <h2 class="text-xs md:text-xl md:font-bold text-gray-700 dark:text-white m-2">
                                            {{ App::isLocale('ro') ? $offering->subcategory->name_ro : $offering->subcategory->name }}
                                        </h2>
                                    </div>
                                    <div
                                        class="aspect-h-1 aspect-w-1 w-full rounded-md bg-gray-200 lg:aspect-none lg:h-80">
                                        <img src="{{ url($offering->subcategory->image_url) }}"
                                             alt="{{ $offering->subcategory->name }} image"
                                             class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                                    </div>
                                    <div class="m-2">
                                        @include('offerings._delete_modal')
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">
                    {{ $offerings->links() }}
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
