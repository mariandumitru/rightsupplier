<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-5 px-5 mx-auto max-w-screen-xl lg:py-16">
            <div class="mb-10 relative overflow-x-auto shadow-md sm:rounded-lg">
                <section class="bg-white dark:bg-gray-900">
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">Buyers</p>
                    </div>
                </section>
                @if($clients->count() === 0)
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
                            @foreach($clients as $client)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="px-5 py-4">
                                        {{ $client->getFullName() }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $client->email }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $client->company ? $client->company->email : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $client->company ? $client->company->name : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $client->company ? $client->company->phone : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($client->company instanceof \App\Models\Company && $client->company->address instanceof \App\Models\Address)
                                            {{ $client->company ? $client->company->address->city : ''}},
                                            {{ $client->company ? $client->company->address->country : ''}}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="flex">
                                        @if($client->company)
                                            <a href="{{ route('admin.categories.index', ['is_demand' => true, 'company_id' => $client->company->id]) }}"
                                               class="text-indigo-500 font-bold mr-2"
                                            >
                                                Add demands
                                            </a>
                                        @else
                                            <span class="text-red-500 font-bold">Company missing</span>
                                        @endif

                                        @include('admin.users._delete_modal', ['user' => $client])
                                    </td>
                                </tr>
                            @endforeach
                            <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">
                                {{ $clients->links() }}
                            </div>
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
