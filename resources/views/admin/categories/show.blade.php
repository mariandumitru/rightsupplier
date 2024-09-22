<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h1 class="mb-4 text-3xl text-center tracking-tight font-extrabold text-gray-900 dark:text-white">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name }}</h1>
                    <a href="{{ route('admin.categories.index') }}"
                       class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                    >
                        {{ __('categories.go_to_all_categories') }}
                    </a>
                    <a href="{{ route('subcategory.create', ['categoryId' => $category->id]) }}"
                       class="mr-4 text-white bg-green-500 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800"
                    >
                        Add a new subcategory for {{ $category->name }}
                    </a>
                </div>
            </section>
            <div class="grid grid-cols-3 md:grid-cols-5 gap-2 md:gap-8">
                @foreach($category->subcategories as $subcategory)
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <h2 class="text-gray-900 dark:text-white font-bold mb-2 ml-2">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}</h2>
                        <img class="w-full h-auto object-cover" src="{{ url($subcategory->image_url) }}">
                        <p class="hidden md:block  text-lg font-normal text-gray-500 dark:text-gray-400">{{ $subcategory->description ? __('categories.' . $subcategory->description) : '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
