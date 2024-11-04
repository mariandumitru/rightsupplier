<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h1 class="mb-4 text-sm md:text-3xl text-center tracking-tight font-extrabold text-gray-900 dark:text-white">
                        {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name }}
                    </h1>

                    <p class="text-center text-gray-500 dark:text-gray-400">
                        <a href="{{ route('offering_categories') }}" class="inline-flex items-center font-medium text-blue-600 dark:text-blue-500 hover:underline">
                            {{ __('categories.browse_more_categories') }}
                            <svg class="w-4 h-4 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                            </svg>
                        </a>
                    </p>
                </div>
                @if (session('message'))
                    <div
                        class="flex items-center p-4 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800"
                        role="alert">
                        <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                        </svg>
                        <span class="sr-only">Info</span>
                        <div>
                            {{ __('categories.pending_subcategory_success') }}
                        </div>
                    </div>
                @endif
            </section>
            <form action="{{ route('offerings.store') }}" method="POST">
                @csrf
                <input type="hidden" name="category_id" value="{{ $category->id }}" />

                <div class="grid grid-cols-2 md:grid-cols-5 gap-2 md:gap-8">
                    @foreach($category->subcategories as $subcategory)
                        <div
                            class="bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                            <input type="hidden" name="company_id" value="{{ $company?->id }}">
                            <input type="checkbox" name="subcategories_ids[]" value="{{ $subcategory->id }}"
                                   {{ !is_null($offeringsSubcategoriesIds) && in_array($subcategory->id, $offeringsSubcategoriesIds) ? 'checked' : '' }}
                                   {{ !is_null($existingTempOfferings) && in_array($subcategory->id, $existingTempOfferings) ? 'checked' : '' }}
                                   class="rounded mb-2" />
                            <h2 class="text-gray-900 dark:text-white text-xs md:text-lg font-bold">
                                {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}
                            </h2>
                            <img class="w-full h-auto object-cover" src="{{ url($subcategory->image_url) }}">
                        </div>
                    @endforeach
                    <x-input-error :messages="$errors->get('subcategories_ids')" class="mt-2" />
                </div>
                <div class="fixed bottom-4" data-tooltip-target="tooltip-add">
                    <button type="submit" class="bg-blue-600 text-white py-3 px-6 rounded-full shadow-lg hover:bg-blue-700">
                        {{ __('offer.add') }}
                    </button>
                </div>

                <div id="tooltip-add" role="tooltip" class="inline-block absolute invisible z-10 py-2 px-3 text-sm font-medium text-white bg-gray-900 rounded-lg shadow-sm opacity-0 tooltip">
                    {{ __('offer.save_to_offer') }}
                    <div class="tooltip-arrow" data-popper-arrow></div>
                </div>
            </form>
        </div>
    </section>
    @include(
        'pending_subcategories.create_for_offering',
        ['type' => 'offer', 'companyId' => $company?->id, 'categoryId' => $category->id]
    )
</x-app-layout>
