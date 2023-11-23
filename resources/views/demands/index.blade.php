<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">View all your demands</h2>
                </div>
            </section>

            @if($demands->count() === 0)
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">Your demands list is empty.</p>
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                            <a href="{{ route('categories.index') }}"
                               class="text-blue-500 font-bold">Click here</a> and select all the products and services that you need.
                        </p>
                    </div>
                </section>
            @else
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 md:text-xl lg:text-xl sm:text-xl">
                            <a href="{{ route('categories.index') }}"
                               class="text-blue-500 font-bold">Click here</a> to create more demands</p>
                    </div>
                </section>
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($demands as $demand)
                        <div
                            class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                            <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ $demand->category->name }}</h2>
                            <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                                <img src="{{ $demand->category->image_url }}">
                            </div>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $demand->category->description }}</p>
                        </div>

                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
