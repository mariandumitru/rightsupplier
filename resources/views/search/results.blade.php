<x-app-layout>
    @if($categories->count() === 0)
        <div class="text-center mb-16">
            <h1 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">No results found for <span
                        class="italic font-bold">"{{ $keyword }}"</span></h1>
            <p class="text-2xl text-blue-500"><a
                        href="{{ route('categories.index') }}">{{ __('categories.go_to_all_categories') }}</a></p>
        </div>
    @else
        <div class="text-center mb-16">
            <h1 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">Search results for <span
                        class="italic font-bold">"{{ $keyword }}"</span></h1>
            <p class="text-2xl text-blue-500"><a
                        href="{{ route('categories.index') }}">{{ __('categories.go_to_all_categories') }}</a></p>
        </div>
        @foreach($subCategories as $categoryId => $subcategoryCollection)
            <div class="bg-white">

                <div class="mx-auto max-w-2xl lg:max-w-7xl mb-10">
                    @php $category = \App\Models\Category::find($categoryId); @endphp
                    <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-center">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name }}</h1>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                        @foreach($subcategoryCollection as $subcategory)
                            <div class="mb-6">
                                <div class="aspect-h-1 aspect-w-1 w-full rounded-md bg-gray-200 lg:aspect-none lg:h-80">
                                    <img src="{{ url($subcategory->image_url) }}"
                                         alt="{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->category->name_ro : $subcategory->category->name }} image"
                                         class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                                </div>
                                <div class="mt-4 flex justify-between">
                                    <div>
                                        <p class="mt-1 text-sm text-gray-500">
                                            {{ __('categories.category') }}:{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->category->name_ro : $subcategory->category->name }}
                                        </p>
                                        <h3 class="text-md font-bold text-gray-700">
                                            {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-500">{{ \Illuminate\Support\Facades\App::isLocale('ro')  ? $subcategory->description_ro : $subcategory->description }}</p>
                                    </div>
                                </div>

                                @include('search._buttons', ['isSeller' => $isSeller, 'isBuyer' => $isBuyer, 'company' => $company])

                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        @endforeach
    @endif
</x-app-layout>
