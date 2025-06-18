<x-guest-layout
    :metaTitle="$metaTitle"
    :metaDescription="$metaDescription"
    :metaKeywords="$metaKeywords"
    :ogImage="$ogImage"
    :ogUrl="$ogUrl"
>
    <!-- Page Header -->
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">
                {{ App::isLocale('ro') ? $category->name_ro : $category->name }}
            </h1>
            <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400 max-w-3xl mx-auto">
                {{ App::isLocale('ro') ? $category->description_ro : $category->description }}
            </p>
            <a href="{{ route('categories.index') }}"
               class="mt-8 inline-flex items-center justify-center text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">
                <svg class="w-4 h-4 me-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                     fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 5H1m0 0l4 4M1 5l4-4" />
                </svg>
                {{ __('categories.go_to_all_categories') }}
            </a>
        </div>
    </section>

    <!-- Subcategories Grid Section -->
    <section class="bg-white dark:bg-gray-900 py-12 md:py-20">
        <div class="px-4 mx-auto max-w-screen-2xl">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
                @foreach($category->subcategories as $subcategory)
                    <!-- Since subcategories might not have a dedicated "show" page, we'll style them as blocks. -->
                    <!-- If they become clickable, wrap this div in an <a> tag. -->
                    <div
                        class="group block bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden shadow-sm">

                        <!-- Subcategory Image -->
                        <div class="aspect-w-16 aspect-h-9">
                            <img class="w-full h-full object-cover" src="{{ url($subcategory->image_url) ?? '' }}"
                                 alt="Image for {{ App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name}}">
                        </div>

                        <!-- Subcategory Content -->
                        <div class="p-4 md:p-5">
                            <h2 class="text-gray-900 dark:text-white text-base md:text-lg font-bold truncate">
                                {{ App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}
                            </h2>
                            <p class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400 line-clamp-2">
                                {{ App::isLocale('ro') ? $subcategory->description_ro : $subcategory->description }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-guest-layout>
