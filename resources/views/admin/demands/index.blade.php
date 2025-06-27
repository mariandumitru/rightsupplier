<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
            <a href="{{ route('pages.dashboard') }}"
               class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                <svg class="w-6 h-6 text-white dark:text-white" aria-hidden="true"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 5H1m0 0 4 4M1 5l4-4" />
                </svg>
                <span class="ml-3">Back to clients list</span>
            </a>
        </div>
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <div class="mb-10 md:mb-16">
                <h1 class="text-md md:text-2xl font-bold tracking-tight text-indigo-500">Company: <span
                        class="text-md md:text-xl font-bold tracking-tight text-grey-900">{{ $company->name }}</span>
                </h1>
                <h1 class="text-md md:text-2xl font-bold tracking-tight text-indigo-500">Phone: <span
                        class="text-md md:text-xl font-bold tracking-tight">
                        <a href="tel:{{ $company->phone ?? ''}}">{{ $company->phone ?? ' - '}}</a>
                    </span>
                </h1>
                <h1 class="text-md md:text-2xl font-bold tracking-tight text-indigo-500">Email: <span
                        class="text-md md:text-xl font-bold tracking-tight">{{ $company->email }}</span>
                </h1>
                <h1 class="text-md md:text-2xl font-bold tracking-tight text-indigo-500">City: <span
                        class="text-md md:text-xl font-bold tracking-tight">{{ $company->address?->city ?? ' - ' }}</span>
                </h1>
                <h1 class="text-md md:text-2xl font-bold tracking-tight text-indigo-500">County: <span
                        class="text-md md:text-xl font-bold tracking-tight">{{ $company->address?->state ?? ' - ' }}</span>
                </h1>
            </div>
            @if($demandsGrouped->count() === 0)
                <section class="bg-white dark:bg-gray-900">
                    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('demand.list_empty') }}</p>
                    </div>
                </section>
            @else
                @foreach($demandsGrouped as $categoryId => $categoryDemands)
                    @php $category = \App\Models\Category::find($categoryId); @endphp
                    <div class="bg-white p-5">
                        <div class="mx-auto max-w-2xl lg:max-w-7xl mb-10">
                            <a href="{{ route('demands.create', ['categorySlug' => $category->slug]) }}">
                                <h1 class="text-md md:text-2xl font-bold tracking-tight text-indigo-500">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}</h1>
                            </a>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-8">
                                @foreach($categoryDemands as $demand)
                                    <div
                                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                                        <div class="md:mt-4 flex justify-between">
                                            <div>
                                                <h3 class="text-xs md:text-md md:font-bold text-gray-700 dark:text-white">
                                                    {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }}
                                                </h3>
                                                <p class="hidden sm:block mt-1 text-gray-500 dark:text-white">Description: {{ $demand->description ? : '' }}</p>
                                                <p class="hidden sm:block mt-1 text-gray-500 dark:text-white">{{ $demand->quantity ? __('demand.quantity') . ': ' . $demand->quantity : '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <hr />
                @endforeach
                <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">
                    {{ $demandsGrouped->links() }}
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
