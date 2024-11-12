<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-5 px-5 mx-auto max-w-screen-xl lg:py-16">
            <div class="mb-10 relative overflow-x-auto shadow-md sm:rounded-lg">
                <section class="bg-white dark:bg-gray-900">
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">Buyers</p>
                    </div>
                </section>
                @if($buyers->count() === 0)
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No sellers for the moment</p>
                    </div>
                @else
                    <table class="w-3/4 mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-5 py-3">
                                    Name
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Email
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Company email
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Company name
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Company phone
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Address
                                </th>
                                <th>
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($buyers as $buyer)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="px-5 py-4">
                                        {{ $buyer->getFullName() }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $buyer->email }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $buyer->company ? $buyer->company->email : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $buyer->company ? $buyer->company->name : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $buyer->company ? $buyer->company->phone : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($buyer->company instanceof \App\Models\Company && $buyer->company->address instanceof \App\Models\Address)
                                            {{ $buyer->company ? $buyer->company->address->city : ''}},
                                            {{ $buyer->company ? $buyer->company->address->country : ''}}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="flex">
                                        @if($buyer->company)
                                            <a href="{{ route('admin.categories.index', ['is_demand' => true, 'company_id' => $buyer->company->id]) }}"
                                               class="text-indigo-500 font-bold mr-2"
                                            >
                                                Add demands
                                            </a>
                                        @else
                                            <span class="text-red-500 font-bold">Company missing</span>
                                        @endif

                                        @include('admin.users._delete_modal', ['user' => $buyer])
                                    </td>
                                </tr>
                            @endforeach
                            <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">
                                {{ $buyers->links() }}
                            </div>
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                <section class="bg-white dark:bg-gray-900">
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">Sellers</p>
                    </div>
                </section>
                @if($sellers->count() === 0)
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No sellers for the moment</p>
                    </div>
                @else
                    <table class="w-3/4 mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-5 py-3">
                                    Name
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Email
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Company email
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Company name
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Company phone
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Adress
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sellers as $seller)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="px-5 py-4">
                                        {{ $seller->getFullName() }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $seller->email }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $seller->company ? $seller->company->email : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $seller->company ? $seller->company->name : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $seller->company ? $seller->company->phone : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($seller->company instanceof \App\Models\Company && $seller->company->address instanceof \App\Models\Address)
                                            {{ $seller->company->address->city }}, {{ $seller->company->address->country }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 mr-2 flex">
                                        @if($seller->company)
                                            <a href="{{ route('admin.categories.index', ['is_offer' => true, 'company_id' => $seller->company->id]) }}"
                                               class="text-indigo-500 font-bold">Add offer</a>
                                        @else
                                            <span class="text-red-500 font-bold">Company missing</span>
                                        @endif
                                        @include('admin.users._delete_modal', ['user' => $seller])
                                    </td>
                                </tr>
                            @endforeach
                            <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">
                                {{ $sellers->links() }}
                            </div>
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
