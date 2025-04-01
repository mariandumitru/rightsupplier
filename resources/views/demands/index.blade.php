<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <div class="text-center mb-10 md:mb-16">
                <h1 class="mb-4 text-md md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('demand.view_your_demands') }}</h1>
            </div>
            @if($demandsGrouped->count() === 0)
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('demand.list_empty') }}</p>
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                            <a href="{{ route('demand_categories') }}"
                               class="text-blue-500 font-bold">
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
                            <a href="{{ route('demand_categories') }}"
                               class="text-blue-500 font-bold">
                                {{ __('messages.click_here') }}
                            </a>
                            {{ __('messages.and_add_more') }}.
                        </p>
                    </div>
                </section>
                @foreach($demandsGrouped as $categoryId => $categoryDemands)
                    @php $category = \App\Models\Category::find($categoryId); @endphp
                    <div class="bg-white p-5">
                        <div class="mx-auto max-w-2xl lg:max-w-7xl mb-10">
                            <a href="{{ route('demands.create', ['categorySlug' => $category->slug]) }}">
                                <h1 class="text-md md:text-2xl font-bold tracking-tight text-indigo-500">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}</h1>
                            </a>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-8">
                                @foreach($categoryDemands as $demand)
                                    <div
                                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                                        <div class="md:mt-4 flex justify-between">
                                            <div>
                                                <h3 class="text-xs md:text-md md:font-bold text-gray-700 dark:text-white">
                                                    {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }}
                                                </h3>
                                                <p class="hidden sm:block mt-1 text-sm text-gray-500 dark:text-white">{{ $demand->description ? : '' }}</p>
                                                <p class="hidden sm:block mt-1 text-sm text-gray-500 dark:text-white">{{ $demand->quantity ? __('demand.quantity') . ': ' . $demand->quantity : '' }}</p>
                                            </div>
                                        </div>
                                        <div
                                            class="aspect-h-1 aspect-w-1 w-full rounded-md bg-gray-200 lg:aspect-none lg:h-80">
                                            <img src="{{ url($demand->subcategory->image_url) }}"
                                                 alt="{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }} image"
                                                 class="h-2/3 w-full object-cover object-center lg:h-full lg:w-full">
                                        </div>
                                        <div class="flex">
                                            <div class="m-1 md:m-3">
                                                @include('demands._update_modal')
                                            </div>
                                            <div class="m-1 md:m-3">
                                                @include('demands._delete_modal')
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <hr />
                @endforeach
                <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">
                    {{ $demandsGrouped->links() }}
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
