<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <div class="text-center mb-5 md:mb-16">
                <h1 class="mb-4 text-sm md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('offer.view_your_categories') }}</h1>
            </div>
            @if($offerings->count() === 0)
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('messages.offerings_list_empty') }}.</p>
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                            <a href="{{ route('categories.index') }}" class="text-blue-500 font-bold">
                                {{ __('messages.click_here') }}
                            </a>
                            {{ __('messages.and_add_more') }}.
                        </p>
                    </div>
                </section>
            @else
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                            <a href="{{ route('categories.index') }}"
                               class="text-blue-500 font-bold">
                                {{ __('messages.click_here') }}
                            </a> {{ __('messages.and_add_more') }}.
                        </p>
                    </div>
                </section>

                @foreach($offerings as $categoryId => $categoryOfferings)
                    @php $category = \App\Models\Category::find($categoryId); @endphp
                    <div class="bg-white">
                        <div class="mx-auto max-w-2xl lg:max-w-7xl mb-10">
                            <h1 class="text-md md:text-2xl font-bold tracking-tight text-indigo-500">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}</h1>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-8">
                                @foreach($categoryOfferings as $offering)
                                    <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                                        <div class="md:mt-4 flex justify-between">
                                            <div>
                                                <h3 class="text-xs md:text-md md:font-bold text-gray-700">
                                                    {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $offering->subcategory->name_ro : $offering->subcategory->name }}
                                                </h3>
                                                <p class="hidden sm:block mt-1 text-sm text-gray-500">{{ $offering->subcategory->description ? __('categories.' . $offering->subcategory->description) : '' }}</p>
                                            </div>
                                        </div>
                                        <div
                                            class="aspect-h-1 aspect-w-1 w-full rounded-md bg-gray-200 lg:aspect-none lg:h-80">
                                            <img src="{{ url($offering->subcategory->image_url) }}"
                                                 alt="{{ $offering->subcategory->name }} image"
                                                 class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                                        </div>
                                        <div class="mb-3">
                                            @include('offerings._delete_modal')
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>
</x-app-layout>
