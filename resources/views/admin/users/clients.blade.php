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
                                    Contact
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Demands count
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Email
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Company phone
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Address
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Login as
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Delete
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clients as $client)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="px-5 py-4">
                                        @if($client->company)
                                            <a href="{{ route('admin.demands.index', ['companyId' => $client->company->id]) }}"
                                               class="text-indigo-500">
                                                {{ $client->company->name }}
                                            </a>
                                        @else
                                            <span class="text-red-500">company details missing</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $client->getFullName() }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $client->company ? $client->company->demands->count() : 0}}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $client->email }},
                                        <br /> {{ $client->company ? $client->company->email : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($client->company)
                                            <a href="tel:{{ $client->company->phone ?? ''}}"
                                               class="text-blue-500 font-bold">{{ $client->company->phone ?? ''}}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($client->company instanceof \App\Models\Company && $client->company->address instanceof \App\Models\Address)
                                            {{ $client->company ? $client->company->address?->city : ''}}, <br />
                                            {{ $client->company ? $client->company->address?->state : ''}}
                                            {{ $client->company ? $client->company->address?->address : ''}}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <form action="{{ route('impersonate.start', ['user' => $client]) }}"
                                              method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="text-white bg-blue-400 hover:bg-blue-600 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-600 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                                                {{ $client->first_name }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-5 py-4">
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
