<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">View all your products and services categories</h2>
                </div>
            </section>

            @if($buyers->count() === 0)
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No opportunities for the moment.</p>
                    </div>
                </section>
            @else
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($buyers as $buyer)
                        <div
                            class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                            <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ $buyer->name }}</h2>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $buyer->description }}</p>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $buyer->phone }}</p>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $buyer->email }}</p>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $buyer->address->country }}</p>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $buyer->address->city }}</p>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $buyer->address->state }}</p>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $buyer->address->address }}</p>
                        </div>
                        <h1>The categories in demand are</h1>
                        @foreach($buyer->requestedCategories as $category)
                            <div
                                class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                                <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ $category->name }}</h2>
                                <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                                    <img src="{{ $category->image_url }}">
                                </div>
                                <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $category->description }}</p>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
