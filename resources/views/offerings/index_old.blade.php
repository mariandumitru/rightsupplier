<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">View all your products and services categories</h2>
                </div>
            </section>

            @if($offerings->count() === 0)
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">You didn't add any products or services categories yet.</p>
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                            <a href="{{ route('categories.index') }}"
                               class="text-blue-500 font-bold">Click here</a> to explore and select your offerings now.
                        </p>
                    </div>
                </section>
            @else
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 md:text-xl lg:text-xl sm:text-xl">
                            <a href="{{ route('categories.index') }}"
                               class="text-blue-500 font-bold">Click here</a> to add more offerings</p>
                    </div>
                </section>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-8">
                    @foreach($offerings as $categoryId => $offering)
                        @include('offerings._single', ['categoryId' => $categoryId])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
