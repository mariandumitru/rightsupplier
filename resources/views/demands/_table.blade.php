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
            @foreach($demands as $categoryId => $categoryDemands)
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
        {{ $demands->links() }}
    </div>
</div>
