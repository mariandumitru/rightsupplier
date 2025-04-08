<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-5 px-5 mx-auto max-w-screen-xl lg:py-16">
            <div class="mb-10 relative overflow-x-auto shadow-md sm:rounded-lg">
                <section class="bg-white dark:bg-gray-900">
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">Buyers</p>
                    </div>
                </section>
                @if($suppliers->count() === 0)
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No sellers for the moment</p>
                    </div>
                @else
                    <table class="w-3/4 mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-5 py-3">
                                    Company name
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Contact person
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Phone
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($suppliers as $supplierCompany)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="px-5 py-4">
                                        {{ $supplierCompany->name }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $supplierCompany->user->getFullName() }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <a href="tel:{{ $supplierCompany->phone ?? ''}}">{{ $supplierCompany->phone ?? ''}}</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
