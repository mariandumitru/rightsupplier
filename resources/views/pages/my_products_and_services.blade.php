<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <div class="grid md:grid-cols-2 gap-8">
                <a href="{{ route('show.add_categories_to_supplier') }}">
                <h1>add categories</h1>
                </a>
                @if($categories->count() === 0)
                    <h3>you have no products yet</h3>
                @else
                    @foreach($categories as $category)
                        <div
                            class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                            <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ $category->name }}</h2>
                            <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                                <img src="{{ $category->image_url }}">
                            </div>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $category->description }}</p>
                            <svg class="w-3.5 h-3.5 ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 14 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M1 5h12m0 0L9 1m4 4L9 9" />
                            </svg>
                        </div>

                    @endforeach
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
