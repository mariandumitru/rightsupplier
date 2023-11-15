<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">Explore your opportunities</h2>
        </div>
    </section>
    @if($buyers->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No opportunities for the moment.</p>
            </div>
        </section>
    @else
        <div class="bg-white">
            @foreach($buyers as $buyer)
                <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
                    <h2 class="text-2xl font-bold tracking-tight text-gray-900">{{ $buyer->name }}</h2>
                    <h2 class="text-xl font-bold tracking-tight text-gray-500">Email: {{ $buyer->email }}, Phone: {{ $buyer->phone }}</h2>
                    <h2 class="text-xl font-bold tracking-tight text-gray-500">Address: {{ $buyer->address->country }}, {{ $buyer->address->state }}, {{ $buyer->address->city }}, {{ $buyer->address->address }}</h2>

                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                        @foreach($buyer->requestedCategories as $category)
                            @if(in_array($category->id, $offeredCategoryIds))
                                <div class="group relative">
                                    <div
                                        class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-md bg-gray-200 lg:aspect-none group-hover:opacity-75 lg:h-80">
                                        <img
                                            src="{{ $category->image_url }}"
                                            alt="Front of men&#039;s Basic Tee in black."
                                            class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                                    </div>
                                    <div class="mt-4 flex justify-between">
                                        <div>
                                            <h3 class="font-bold text-gray-700">
                                                {{ $category->name }}
                                            </h3>
                                            <p class="mt-1 text-sm text-gray-500">{{ $category->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
