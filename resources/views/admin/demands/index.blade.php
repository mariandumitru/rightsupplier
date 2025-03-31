<x-app-layout>
    <div class="text-center mb-16">
        <h1 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">Demands</h1>
    </div>
    @if($buyers->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No demands for the moment</p>
            </div>
        </section>
    @else
        @foreach($buyers as $buyer)
            <div class="bg-white">
                <div class="mx-auto max-w-2xl lg:max-w-7xl mb-10">
                    <h3 class="text-xl font-bold tracking-tight text-gray-900">Company: {{ $buyer->name}}</h3>
                    <h3 class="text-xl font-bold tracking-tight text-gray-900">Email: {{ $buyer->email}}</h3>
                    <h3 class="text-xl font-bold tracking-tight text-gray-900">Phone: {{ $buyer->phone}}</h3>
                    <div class="mt-6 grid grid-cols-2 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                        @foreach($buyer->demands as $demand)
                            <div class="mb-6">
                                <div class="aspect-h-1 aspect-w-1 w-full rounded-md bg-gray-200 lg:aspect-none lg:h-80">
                                    <img src="{{ url($demand->subcategory->image_url) }}"
                                         alt="{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }} image"
                                         class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                                </div>
                                <div class="mt-4 flex justify-between">
                                    <div>
                                        <h3 class="text-md font-bold text-gray-700">
                                            {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }}
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-500">{{ $demand->description ? : '' }}</p>
                                    </div>
                                    <p class="text-sm font-medium text-gray-900">{{ $demand->quantity ? 'Quantity: ' . $demand->quantity : '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
            <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">
                {{ $buyers->links() }}
            </div>
    @endif
</x-app-layout>
