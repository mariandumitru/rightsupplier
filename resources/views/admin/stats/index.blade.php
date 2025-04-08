<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6 ">
            <div class="mx-auto max-w-screen-sm text-center mb-8 lg:mb-16">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">RightSupplier statistics</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-8">
                @foreach($data['with'] as $key => $value)
                    <div class="bg-green-600 border border-gray-200 rounded-lg overflow-hidden">
                        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ $value[0] }}:</h1>
                        <p class="text-gray-900 dark:text-white text-xs m-2 p-2">
                            {{ $value[1] }}
                        </p>
                    </div>
                @endforeach
            </div>
            <hr class="h-1 my-8 bg-gray-800 border-0 rounded-sm dark:bg-gray-700">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-8">
                <div class="bg-red-600 border border-gray-200 rounded-lg overflow-hidden">
                    <h1 class="text-white dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ $data['without']['suppliersWithoutCompanyCount'][0] }}:</h1>
                    <p class="text-white dark:text-white text-xs m-2 p-2">
                        Count: {{ $data['without']['suppliersWithoutCompanyCount'][1] }}
                    </p>
                </div>

                <div class="bg-red-600 border border-gray-200 rounded-lg overflow-hidden">
                    <h1 class="text-white dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ $data['without']['clientsWithoutCompanyCount'][0] }}:</h1>
                    <p class="text-white dark:text-white text-xs m-2 p-2">
                        Count: {{ $data['without']['clientsWithoutCompanyCount'][1] }}
                    </p>
                </div>

                <div class="bg-red-600 border border-gray-200 rounded-lg overflow-hidden">
                    <a href="{{ route('admin.stats.showSuppliersWithoutOffers') }}">
                        <h1 class="text-white dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ $data['without']['suppliersWithoutOffers'][0] }}:</h1>
                        <p class="text-white dark:text-white text-xs m-2 p-2">
                            Count: {{ $data['without']['suppliersWithoutOffers'][1] }}
                        </p>
                    </a>
                </div>

                <div class="bg-red-600 border border-gray-200 rounded-lg overflow-hidden">
                    <a href="{{ route('admin.stats.showBuyersWithoutDemands') }}">
                        <h1 class="text-white dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ $data['without']['clientsWithoutDemands'][0] }}:</h1>
                        <p class="text-white dark:text-white text-xs m-2 p-2">
                            Count: {{ $data['without']['clientsWithoutDemands'][1] }}
                        </p>
                    </a>
                </div>

                <div class="bg-red-600 border border-gray-200 rounded-lg overflow-hidden">
                    <h1 class="text-white dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ $data['without']['suppliersWithoutLeads'][0] }}:</h1>
                    <p class="text-white dark:text-white text-xs m-2 p-2">
                        Count: {{ $data['without']['suppliersWithoutLeads'][1] }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
