<x-app-layout>
    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
        <h1 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">Search results for <span
                class="italic font-bold">"{{ $keyword }}"</span></h1>
        <p class="text-2xl text-blue-500"><a href="{{ route('categories.index') }}">Go to all categories</a></p>
    </div>
    <section class="bg-white dark:bg-gray-900">
        @foreach($groupedSubcategories as $categoryId => $subcategories)
            @php $category = \App\Models\Category::find($categoryId); @endphp
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                    <a href="{{ route('category.show', ['id' => $categoryId]) }}">
                        <h2 class="mb-4 text-2xl tracking-tight font-bold text-gray-900 dark:text-white">{{ $category->name }}</h2>
                        <p class="mb-4 tracking-tight font-bold text-gray-900 dark:text-white">{{ $category->description }}</p>
                    </a>
                </div>
            </section>
            <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($subcategories as $subcategory)
                        <div
                            class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                            <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ $subcategory->name }}</h2>
                            <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                                <img src="{{ $subcategory->image_url ?? ''}}">
                            </div>
                            <p class="text-lg font-normal text-gray-500 dark:text-gray-400">{{ $subcategory->description }}</p>
                            <div class="mb-6 flex">
                                <div class="mr-3">
                                    @include('demands._create_modal', ['subcategory' => $subcategory])
                                </div>
                                <div class="ml-3">
                                    @include('offerings._create_modal', ['subcategory' => $subcategory])
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>
</x-app-layout>
