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
                            <a href="{{ route('categories.index', ['is_demand' => true]) }}"
                               class="text-blue-500 font-bold">Click here</a> and select all the products and services subcategories that you need.
                        </p>
                    </div>
                </section>
            @else
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 md:text-xl lg:text-xl sm:text-xl">
                            <a href="{{ route('categories.index', ['is_demand' => true]) }}"
                               class="text-blue-500 font-bold">Click here</a> to create more demands</p>
                    </div>
                </section>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-8">
                    @foreach($demands as $demand)
                        @include('demands._single')
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
