<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    @if (session('message'))
                        <div
                            class="flex items-center p-4 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800"
                            role="alert">
                            <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                            </svg>
                            <span class="sr-only">Info</span>
                            <div>
                                {{ __('categories.pending_subcategory_success') }}
                            </div>
                        </div>
                    @endif
                    <h1 class="mb-4 text-3xl text-center tracking-tight font-extrabold text-gray-900 dark:text-white">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name }}</h1>
                    <div class="flex">
                        <a href="{{ route('admin.categories.index') }}"
                           class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 md:font-medium rounded-lg md:text-sm px-1 md:px-5 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        >
                            {{ __('categories.go_to_all_categories') }}
                        </a>
                        <a href="{{ route('subcategory.create', ['categoryId' => $category->id]) }}"
                           class="mr-4 text-white bg-green-500 focus:ring-4 focus:outline-none focus:ring-green-300 md:font-medium rounded-lg md:text-sm px-1 md:px-5 md:py-2.5 text-center inline-flex items-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800"
                        >
                            Add a new subcategory for {{ $category->name }}
                        </a>
                    </div>
                </div>
            </section>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-2 md:gap-8">
                @foreach($category->subcategories as $subcategory)
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <h2 class="text-gray-900 dark:text-white font-bold mb-2 ml-2">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}</h2>
                        <img class="w-full h-auto object-cover" src="{{ url($subcategory->image_url) }}">
                        <p class="hidden md:block  text-lg font-normal text-gray-500 dark:text-gray-400">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->description_ro : $subcategory->description }}</p>
                        <div class="flex">
                            <div class="m-1 md:m-3">
                                @include('admin.subcategories._update_modal')
                            </div>
                            <div class="m-1 md:m-3">
                                @include('admin.subcategories._delete_modal')
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
