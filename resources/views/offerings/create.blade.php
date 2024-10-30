<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h1 class="mb-4 text-sm md:text-3xl text-center tracking-tight font-extrabold text-gray-900 dark:text-white">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name }}</h1>
                    <a href="{{ route('offering_categories') }}"
                       class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        {{ __('categories.go_to_all_categories') }}
                    </a>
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
                        <div class="bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden"
                        >
                            <input type="hidden" name="company_id" value="{{ $company?->id }}">

                            <div class="flex">
                            <input type="checkbox" name="subcategories_ids[]" value="{{ $subcategory->id }}"
                                   {{ !is_null($offeringsSubcategoriesIds) && in_array($subcategory->id, $offeringsSubcategoriesIds) ? 'checked' : '' }}
                                   class="rounded mb-2" />
                            <h2 class="text-gray-900 dark:text-white text-xs md:text-xl font-bold ml-2">
                                {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}
                            </h2>
                            </div>
                            <img class="w-full h-auto object-cover" src="{{ url($subcategory->image_url) }}">
                            <p class="hidden md:block  text-lg font-normal text-gray-500 dark:text-gray-400">{{ $subcategory->description ? __('categories.' . $subcategory->description) : '' }}</p>
                        </div>
                    @endforeach
                    <x-input-error :messages="$errors->get('subcategories')" class="mt-2" />
                </div>
                <button type="submit"
                        class="mt-4 px-4 py-2 bg-blue-500 text-white rounded w-3/5">{{ __('messages.add') }}
                </button>
            </form>
        </div>
    </section>
    @include(
        'pending_subcategories.create_for_offering',
        ['type' => 'offer', 'companyId' => $company?->id, 'categoryId' => $category->id]
    )
</x-app-layout>
