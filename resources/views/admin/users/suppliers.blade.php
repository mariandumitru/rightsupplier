<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-5 px-5 mx-auto max-w-screen-xl lg:py-16">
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
                    <table class="w-full mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-5 py-3">
                                    Company
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Contact
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Email
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Phone
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Address
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Offerings
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Unlocked leads
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    Credits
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
                            @foreach($sellers as $seller)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="px-5 py-4">
                                        {{ $seller->company ? $seller->company->name : ' - '}}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $seller->getFullName() }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $seller->company ? $seller->company->email : ''}}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($seller->company)
                                            <a href="tel:{{ $seller->company->phone ?? ''}}"
                                               class="text-blue-500 font-bold">{{ $seller->company->phone ?? ''}}</a>
                                        @else
                                            ' - '
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($seller->company instanceof \App\Models\Company && $seller->company->address instanceof \App\Models\Address)
                                            {{ $seller->company->address->city }}, {{ $seller->company->address->country }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($seller->company && $seller->company->offerings->count() > 0)
                                            <a href="{{ route('offerings-per-seller.index', ['company' => $seller->company]) }}"
                                               class="text-blue-500 font-bold">
                                                {{ $seller->company->offerings->count() }}
                                            </a>
                                        @else
                                            0
                                        @endif
                                    </td>
                                    @php
                                        $bgColour = 'bg-red-200';

                                        if ($seller->company && $seller->company->leads->count() > 0 && $seller->company->unlockedLeads()->count() > 0) {

                                            $bgColour = $seller->company->leads->count() / ($seller->company->unlockedLeads()->count()) == 1 ? 'bg-green-200' : 'bg-orange-200';
                                        }
                                    @endphp
                                    <td class="px-5 py-4 font-bold {{ $bgColour }}">
                                        @if($seller->company && $seller->company->leads->count())
                                            <a href="{{ route('leads-per-seller.locked.index', ['company' => $seller->company]) }}"
                                               class="text-blue-500 font-bold">
                                                {{ sprintf('%d / %d', $seller->company->unlockedLeads()->count(), $seller->company->leads->count()) }}
                                            </a>
                                        @else
                                            0
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $seller->company ? $seller->company->credits : 0 }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <form action="{{ route('impersonate.start', ['user' => $seller]) }}"
                                              method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="text-white bg-blue-400 hover:bg-blue-600 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-600 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                                                Login as {{ $seller->first_name }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-5 py-4">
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
