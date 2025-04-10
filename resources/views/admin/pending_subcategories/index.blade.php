<x-app-layout>
    <div class="mb-10 relative overflow-x-auto shadow-md sm:rounded-lg">
        <section class="bg-white dark:bg-gray-900">
            <div class="px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">Pending subcategories</p>
            </div>
        </section>
        @if($subcategories->count() === 0)
            <div class="px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No pending subcategories for the moment</p>
            </div>
        @else
            <table class="w-3/4 mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Company
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Description
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Type
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Date
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subcategories as $subcategory)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-6 py-4">
                                {{ $subcategory?->company->name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $subcategory->name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $subcategory->description ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $subcategory->type }}
                            </td>
                            <td class="px-6 py-4">
                                {{ \Carbon\Carbon::parse($subcategory->created_at)->format('d-m-Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('create-from-pending-subcategory', ['pendingSubcategoryId' => $subcategory->id]) }}"
                                   class="text-white bg-blue-500 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                                    Create subcategory
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
                        {{ $subcategories->links() }}
                    </div>
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>
