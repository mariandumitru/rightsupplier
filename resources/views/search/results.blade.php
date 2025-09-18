<x-app-layout>
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white">
                Search results for <span class="italic font-bold">"{{ $keyword }}"</span>
            </h1>
        </div>
    </section>

    @if($matchingCategories->isNotEmpty())
        <section class="bg-white dark:bg-gray-900 py-8">
            <div class="px-4 mx-auto max-w-screen-2xl">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
                    @foreach($matchingCategories as $category)
                        <a href="{{ route('categories.show', ['slug' => $category->slug]) }}"
                           class="group block bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden transform hover:-translate-y-1 transition-transform duration-300 shadow-sm hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <div class="aspect-w-16 aspect-h-9">
                                <img class="w-full h-full object-cover"
                                     src="{{ url($category->image_url ?? '/images/placeholder.png') }}"
                                     alt="Image for {{ $category->displayName() }}">
                            </div>
                            <div class="p-4 md:p-5">
                                <h2 class="text-gray-900 dark:text-white text-base md:text-lg font-bold truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    <x-highlight :text="$category->displayName()" :keyword="$keyword" />
                                </h2>
                                <p class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400 line-clamp-2">
                                    <x-highlight :text="$category->displayDescription()" :keyword="$keyword" />
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @foreach($groupedSubcategories as $categoryId => $subcatCollection)
        @php $category = $subcatCollection->first()->category; @endphp
        <section class="bg-white dark:bg-gray-900 py-8">
            <div class="px-4 mx-auto max-w-screen-2xl">
                <h2 class="mb-6 text-lg font-bold text-gray-700 dark:text-white">
                    {{ $category?->displayName() }}
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
                    @foreach($subcatCollection as $subcategory)
                        <div
                            class="group block bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden transform hover:-translate-y-1 transition-transform duration-300 shadow-sm hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <div class="aspect-w-16 aspect-h-9">
                                <img class="w-full h-full object-cover"
                                     src="{{ url($subcategory->image_url ?? '/images/placeholder.png') }}"
                                     alt="Image for {{ $subcategory->displayName() }}">
                            </div>
                            <div class="p-4 md:p-5">
                                <h3 class="text-gray-900 dark:text-white text-base md:text-lg font-bold truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    <x-highlight :text="$subcategory->displayName()" :keyword="$keyword" />
                                </h3>
                                <p class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400 line-clamp-2">
                                    <x-highlight :text="$subcategory->displayDescription()" :keyword="$keyword" />
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    @if($matchingCategories->isEmpty() && $groupedSubcategories->isEmpty())
        <section class="bg-white dark:bg-gray-900 py-24">
            <div class="text-center">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-700 dark:text-white mb-4">
                    No results found for <span class="italic">"{{ $keyword }}"</span>
                </h2>
            </div>
        </section>
    @endif
</x-app-layout>
