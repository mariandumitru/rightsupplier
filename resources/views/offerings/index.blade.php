<x-app-layout>
    <div class="text-center mb-16">
        <h1 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">View all your products and services categories</h1>
    </div>
    @foreach($offerings as $categoryId => $categoryOfferings)
        @php $category = \App\Models\Category::find($categoryId); @endphp
        <div class="bg-white">
            <div class="mx-auto max-w-2xl lg:max-w-7xl mb-10">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $category->name }}</h1>
                <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                    @foreach($categoryOfferings as $offering)
                        <div class="mb-6">
                            <div class="aspect-h-1 aspect-w-1 w-full rounded-md bg-gray-200 lg:aspect-none lg:h-80">
                                <img src="{{ url($offering->subcategory->image_url) }}" alt="{{ $offering->subcategory->name }} image"
                                     class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                            </div>
                            <div class="mt-4 flex justify-between">
                                <div>
                                    <h3 class="text-md font-bold text-gray-700">
                                        {{ $offering->subcategory->name }}
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-500">{{ $offering->subcategory->description }}</p>
                                </div>
                            </div>
                                <div class="mb-3">
                                    @include('offerings._delete_modal')
                                </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
</x-app-layout>
