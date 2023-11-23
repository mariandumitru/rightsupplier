<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">Explore your opportunities</h2>
        </div>
    </section>
    @if($companiesWithCategories->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No opportunities for the moment.</p>
            </div>
        </section>
    @else
        <div class="bg-white">
            @foreach($companiesWithCategories as $data)
                <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-12 lg:max-w-7xl lg:px-8">
                    @if($data['isUnlocked'])
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900">Name: {{ $data['buyer']->name }}</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">Email: {{ $data['buyer']->email }}, Phone: {{ $data['buyer']->phone }}</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">Address: {{ $data['buyer']->address->country }}, {{ $data['buyer']->address->state }}, {{ $data['buyer']->address->city }}, {{ $data['buyer']->address->address }}</h2>
                    @else
                        <x-primary-button class="mb-6">
                            {{ __('Unlock lead for EUR 10') }}
                        </x-primary-button>
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900">Name: *****</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">Email: *****, Phone: *****</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">Address: *****</h2>
                    @endif
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                        @foreach($data['demands'] as $demand)
                            <div class="group relative">
                                <div
                                    class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-md bg-gray-200 lg:aspect-none group-hover:opacity-75 lg:h-80">
                                    <img
                                        src="{{ $demand->category->image_url }}"
                                        alt="Front of men&#039;s Basic Tee in black."
                                        class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                                </div>
                                <div class="mt-4 flex justify-between">
                                    <div>
                                        <h3 class="font-bold text-gray-700">
                                            {{ $demand->category->name }}
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-500">{{ $demand->description }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
