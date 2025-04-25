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
                <div class="py-4 md:py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                    <h1 class="mb-4 text-xs md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('categories.title') }}:</h1>
                </div>
            </section>
            <div class="grid grid-cols-4 gap-1 md:gap-8">
                @foreach($allCategories as $category)
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <a href="{{ route('categories.show', ['slug' => $category->slug]) }}">
                            <h2 class="text-gray-900 dark:text-white text-xs md:text-xl md:font-bold px-1 md:px-2 py-1 md:py-2">{{ App::isLocale('ro') ? $category->name_ro : $category->name }}</h2>
                            <img class="w-full h-auto object-cover" src="{{ url($category->image_url) }}"
                                 alt="image for {{ App::isLocale('ro') ? $category->name_ro : $category->name}}">
                        </a>
                        <p class="hidden m-1 md:block text-sm font-normal text-gray-500 dark:text-gray-400">{{ App::isLocale('ro') ? $category->description_ro : $category->description }}</p>
                    </div>
                @endforeach
                <div class="py-2 md:py-8 px-2 mdpx-5 mx-auto max-w-screen-xl lg:py-16">
                    {{ $allCategories->links() }}
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
