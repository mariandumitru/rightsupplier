<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                    <h2 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">Update your needs:</h2>
                    <h3 class="mb-4 text-2xl tracking-tight font-bold text-gray-900 dark:text-white">Click on any category and select product or services subcategories that you need.</h3>
                </div>
            </section>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($allCategories as $category)
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                        @if(request('is_demand') == 1)
                            <a href="{{ sprintf('/categories/%d?is_demand=1',$category->id ) }}">
                                <h1 class="text-gray-900 dark:text-white text-xl font-extrabold mb-2">{{ $category->name }}</h1>
                                <div class="hidden lg:mt-0 lg:col-span-5 lg:flex mb-2">
                                    <img src="{{ url($category->image_url) }}">
                                </div>
                                <p class="text-lg font-normal text-gray-500 dark:text-gray-400">{{ $category->description }}</p>
                            </a>
                        @else
                            <a href="{{ route('category.show', ['id' => $category->id]) }}">
                                <h1 class="text-gray-900 dark:text-white text-xl font-extrabold mb-2">{{ $category->name }}</h1>
                                <div class="hidden lg:mt-0 lg:col-span-5 lg:flex mb-2">
                                    <img src="{{ $category->image_url }}">
                                </div>
                                <p class="text-lg font-normal text-gray-500 dark:text-gray-400">{{ $category->description }}</p>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
