<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">View all your products and services categories</h2>
                </div>
            </section>

            @if($categories->count() === 0)
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">You didn't add any products or services categories yet.</p>
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                            <a href="{{ route('categories.show.offer') }}"
                               class="text-blue-500 font-bold">{{ __('messages.click_here') }}</a> to explore and select your offerings now.
                        </p>
                    </div>
                </section>
            @else
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 md:text-xl lg:text-xl sm:text-xl">
                            <a href="{{ route('categories.show.offer') }}"
                               class="text-blue-500 font-bold">{{ __('messages.click_here') }}</a> to add more categories</p>
                    </div>
                </section>
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($categories as $category)
                        <div
                            class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                            <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ __('messages.' . $category->name) }}</h2>
                            <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                                <img src="{{ $category->image_url }}">
                            </div>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ __('categories' .$category->description) }}</p>
                        </div>

                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
