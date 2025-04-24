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

                <div class="overflow-x-auto px-4 lg:px-8 py-8">
                    <table
                        class="w-3/4 md:w-full mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs uppercase bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                            <tr>
                                <th scope="col" class="px-8 py-1"><span class="sr-only">Image</span></th>
                                <th scope="col"
                                    class="px-2 py-1 text-xs md:text-lg">{{ __('categories.category') }}</th>
                                <th scope="col"
                                    class="px-2 py-1 text-xs md:text-lg">{{ __('categories.subcategories_count') }}</th>
                                <th scope="col" class="px-2 py-1 text-xs md:text-lg">{{ __('common.last_update') }}</th>
                                <th scope="col" class="px-2 py-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($demandsGrouped as $categoryId => $categoryDemands)
                                @php $category = $categoryDemands->first()->subcategory->category; @endphp
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="p-4">
                                        <a href="{{ route('demands.create', ['categorySlug' => $category->slug]) }}">
                                            <img
                                                src="{{ $category->image_url }}"
                                                class="w-12 md:w-8 max-w-full max-h-full rounded"
                                                alt="{{ $category->name }}"
                                            >
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-xs md:text-lg">
                                        <a href="{{ route('demands.create', ['categorySlug' => $category->slug]) }}"
                                           class="text-indigo-400  hover:text-indigo-700">
                                            {{ App::isLocale('ro') ? $category->name_ro : $category->name }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-xs md:text-lg">{{ $categoryDemands->count() }}</td>
                                    <td class="px-4 py-3 text-xs md:text-lg">{{ $categoryDemands->last()->updated_at?->diffForHumans() ?? $categoryDemands->created_at?->diffForHumans() }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <button data-collapse-toggle="demands-{{ $categoryId }}" type="button"
                                                class="text-blue-600 hover:underline font-medium text-sm">
                                            {{ __('categories.view_subcategories') }}
                                        </button>
                                    </td>
                                </tr>

                                <tr id="demands-{{ $categoryId }}" class="hidden bg-gray-50 dark:bg-gray-900">
                                    <td colspan="7" class="px-4 py-4">
                                        <div class="overflow-x-auto">
                                            <table class="w-full text-sm text-gray-700 dark:text-gray-300">
                                                <thead>
                                                    <tr class="text-xs uppercase bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200">
                                                        <th scope="col" class="px-16 py-3"><span
                                                                class="sr-only">Image</span>
                                                        </th>
                                                        <th class="px-2 py-1 text-xs md:text-lg">{{ __('categories.subcategory') }}</th>
                                                        <th class="px-2 py-1 text-xs md:text-lg">{{ __('demand.description') }}</th>
                                                        <th class="px-2 py-1 text-xs md:text-lg">{{ __('common.added_at') }}</th>
                                                        <th class="px-2 py-1 text-xs md:text-lg">{{ __('common.last_update') }}</th>
                                                        <th scope="col" class="px-2 py-1"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($categoryDemands as $demand)
                                                        <tr class="border-b border-gray-200 dark:border-gray-600">
                                                            <td class="p-4">
                                                                <img
                                                                    src="{{ $demand->subcategory->image_url }}"
                                                                    class="w-12 md:w-8 max-w-full max-h-full rounded"
                                                                    alt="{{ $demand->subcategory->name }}"
                                                                >
                                                            </td>
                                                            <td class="px-2 py-1 text-xs md:text-lg">
                                                                {{ App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }}
                                                            </td>
                                                            <td class="px-2 py-1 text-xs md:text-lg">
                                                                {{ $demand->description }}
                                                            </td>
                                                            <td class="px-2 py-1 text-xs md:text-lg">
                                                                {{ $demand->created_at?->diffForHumans() }}
                                                            </td>
                                                            <td class="px-2 py-1 text-xs md:text-lg">
                                                                {{ $demand->updated_at?->diffForHumans() ?? $demand->created_at?->diffForHumans() }}
                                                            </td>
                                                            <td class="px-4 py-3 text-right">
                                                                @include('demands._delete_modal')
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="py-8">
                        {{ $demandsGrouped->links() }}
                    </div>
                </div>

                {{--            @foreach($demandsGrouped as $categoryId => $categoryDemands)--}}
                {{--                    @php $category = \App\Models\Category::find($categoryId); @endphp--}}
                {{--                    <div class="bg-white p-5">--}}
                {{--                        <div class="mx-auto max-w-2xl lg:max-w-7xl mb-10">--}}
                {{--                            <a href="{{ route('demands.create', ['categorySlug' => $category->slug]) }}">--}}
                {{--                                <h1 class="text-md md:text-2xl font-bold tracking-tight text-indigo-500">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}</h1>--}}
                {{--                            </a>--}}
                {{--                            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-8">--}}
                {{--                                @foreach($categoryDemands as $demand)--}}
                {{--                                    <div--}}
                {{--                                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">--}}
                {{--                                        <div class="md:mt-4 flex justify-between">--}}
                {{--                                            <div>--}}
                {{--                                                <h3 class="text-xs md:text-md md:font-bold text-gray-700 dark:text-white">--}}
                {{--                                                    {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }}--}}
                {{--                                                </h3>--}}
                {{--                                                <p class="hidden sm:block mt-1 text-sm text-gray-500 dark:text-white">{{ $demand->description ? : '' }}</p>--}}
                {{--                                                <p class="hidden sm:block mt-1 text-sm text-gray-500 dark:text-white">{{ $demand->quantity ? __('demand.quantity') . ': ' . $demand->quantity : '' }}</p>--}}
                {{--                                            </div>--}}
                {{--                                        </div>--}}
                {{--                                        <div--}}
                {{--                                            class="aspect-h-1 aspect-w-1 w-full rounded-md bg-gray-200 lg:aspect-none lg:h-80">--}}
                {{--                                            <img src="{{ url($demand->subcategory->image_url) }}"--}}
                {{--                                                 alt="{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }} image"--}}
                {{--                                                 class="h-2/3 w-full object-cover object-center lg:h-full lg:w-full">--}}
                {{--                                        </div>--}}
                {{--                                        <div class="flex">--}}
                {{--                                            <div class="m-1 md:m-3">--}}
                {{--                                                @include('demands._update_modal')--}}
                {{--                                            </div>--}}
                {{--                                            <div class="m-1 md:m-3">--}}
                {{--                                                @include('demands._delete_modal')--}}
                {{--                                            </div>--}}
                {{--                                        </div>--}}
                {{--                                    </div>--}}
                {{--                                @endforeach--}}
                {{--                            </div>--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                    <hr />--}}
                {{--                @endforeach--}}
                {{--                <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">--}}
                {{--                    {{ $demandsGrouped->links() }}--}}
                {{--                </div>--}}
            @endif
        </div>
    </section>
</x-app-layout>
