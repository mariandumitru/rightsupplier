<x-guest-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            @include('pages.home._hero')
            <div class="grid md:grid-cols-2 gap-8">
                @foreach($categories as $category)
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                        <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ $category->name }}</h2>
                        <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                            <img src="{{ $category->image_url }}">
                        </div>
                        <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $category->description ?? ''}}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-guest-layout>
