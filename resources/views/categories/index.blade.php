<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                    <h2 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">Update your offering:</h2>
                    <h3 class="mb-4 text-2xl tracking-tight font-bold text-gray-900 dark:text-white">Click on any category and select product or services subcategories that you offer.</h3>
                </div>
            </section>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-8">
                @foreach($allCategories as $category)
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        @if(request('is_demand') == 1)
                            <a href="{{ route('demands.create', ['categoryId' => $category->id]) }}">
                                <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ __('messages.' .$category->name) }}</h1>
                                <img class="w-full h-auto object-cover" src="{{ url($category->image_url) }}"
                                     alt="image for {{ __('messages.' . $category->name) }}">
                                <p class="hidden md:block text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">{{ $category->description }}</p>
                            </a>
                        @else
                            <a href="{{ route('offerings.create', ['categoryId' => $category->id]) }}">
                                <h1 class="text-gray-900 dark:text-white text-xl font-extrabold m-2">{{ __('messages.' .$category->name) }}</h1>
                                <img class="w-full h-auto object-cover" src="{{ $category->image_url }}"
                                     alt="image for {{ __('messages.' . $category->name) }}" />
                                <p class="hidden md:block text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">{{ $category->description }}</p>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
