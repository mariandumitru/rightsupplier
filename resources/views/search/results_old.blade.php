<x-app-layout>
    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center mb-10">
        <h1 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">Search results for <span
                class="italic font-bold">"{{ $keyword }}"</span></h1>
        <p class="text-2xl text-blue-500"><a href="{{ route('categories.index') }}">Go to all categories</a></p>
    </div>
    <section class="bg-white dark:bg-gray-900">
        @foreach($groupedSubcategories as $categoryId => $subcategories)
            @php $category = \App\Models\Category::find($categoryId); @endphp
            <section class="bg-white dark:bg-gray-900">
                <div class="mx-auto max-w-screen-md">
                    <a href="{{ route('category.show', ['id' => $categoryId]) }}">
                        <h1 class="mb-4 text-2xl tracking-tight font-bold text-blue-500 dark:text-white">{{ $category->name }}</h1>
                    </a>
                    <p class="mb-4 tracking-tight font-bold text-gray-900 dark:text-white">{{ $category->description }}</p>
                </div>
            </section>
            <div class="py-4 px-4 mx-auto max-w-screen-xl lg:py-16">
                <div class="grid md:grid-cols-4 gap-8">
                    @foreach($subcategories as $subcategory)
                        <div
                            class="dark:border-gray-700 rounded-lg p-8 md:p-12 bg-cover bg-center" style="background-image: url({{ $subcategory->image_url ?? 'https://t3.ftcdn.net/jpg/03/93/62/70/240_F_393627094_dXnC5nK40Oh0XlFTujQ48FnCikXeskAL.jpg'}});">
                            <h2 class="text-gray-900 dark:text-white text-xl font-extrabold mb-2">{{ $subcategory->name }}</h2>
                        </div>
                        <div class="mb-6 flex">
                            <div class="mr-3">
                                @if(in_array($subcategory->id, $demandsSubcategoriesIds))
                                    <a role="link" aria-disabled="true"
                                       class="italic block text-white bg-gray-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                        Already in your demands list
                                    </a>
                                @else
                                    @include('demands._create_modal', ['subcategory' => $subcategory, 'keyword' => $keyword])
                                @endif
                            </div>
                            <div class="ml-3">
                                @if(in_array($subcategory->id, $offeringsSubcategoriesIds))
                                    <a role="link" aria-disabled="true"
                                       class="italic block text-white bg-gray-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                        Already in your offerings list
                                    </a>
                                @else
                                    @include('offerings._create_modal', ['subcategory' => $subcategory, 'keyword' => $keyword])
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>
</x-app-layout>
