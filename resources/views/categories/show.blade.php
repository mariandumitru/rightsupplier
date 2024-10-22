<x-guest-layout
    :metaTitle="$metaTitle"
    :metaDescription="$metaDescription"
    :metaKeywords="$metaKeywords"
    :ogImage="$ogImage"
    :ogUrl="$ogUrl"
>

    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h1 class="mb-4 text-3xl text-center tracking-tight font-extrabold text-gray-900 dark:text-white">{{ App::isLocale('ro') ? $category->name_ro : $category->name }}</h1>
                    <div class="flex">
                        <a href="{{ route('categories.index') }}"
                           class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 md:font-medium rounded-lg md:text-sm px-1 md:px-5 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        >
                            {{ __('categories.go_to_all_categories') }}
                        </a>
                        <h1 class="mr-4 text-white bg-green-500 focus:ring-4 focus:outline-none focus:ring-green-300 md:font-medium rounded-lg md:text-sm px-1 md:px-5 md:py-2.5 text-center inline-flex items-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                            {{ $category->name }}
                        </h1>
                    </div>
                </div>
            </section>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-8">
                @foreach($category->subcategories as $subcategory)
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <h2 class="text-gray-900 dark:text-white font-bold mb-2 ml-2">{{ App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}</h2>
                        <img class="w-full h-auto object-cover" src="{{ url($subcategory->image_url) }}"
                             alt="{{ $subcategory->name }}" />
                        <p class="m-1 md:block  text-sm font-normal text-gray-500 dark:text-gray-400">{{ App::isLocale('ro') ? $subcategory->description_ro : $subcategory->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-guest-layout>
