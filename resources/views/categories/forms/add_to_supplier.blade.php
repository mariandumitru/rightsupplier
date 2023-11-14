<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h2 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">Select all the categories that you are offering and then click the <span class="pr-1 pl-1 bg-blue-500 text-white rounded">Submit</span> button.</h2>
                </div>
            </section>

            <form action="{{ route('add_categories_to_supplier') }}" method="POST">
            <div class="grid md:grid-cols-3 gap-8">
                        @csrf
                    @foreach($allCategories as $category)
                        <div
                            class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                            <input type="checkbox" name="categories[]"
                                   value="{{ $category->id }}" {{ in_array($category->id, $currentCategoriesIds) ? 'checked' : '' }} class="rounded mb-2">
                            <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ $category->name }}</h2>
                            <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                                <img src="{{ $category->image_url }}">
                            </div>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400">{{ $category->description }}</p>
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="mt-4 px-4 py-2 bg-blue-500 text-white rounded w-3/5">Submit</button>
            </form>
        </div>
    </section>
</x-app-layout>
