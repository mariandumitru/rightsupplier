<x-app-layout>
    <div class="mb-10 relative overflow-x-auto shadow-md sm:rounded-lg">
        <section class="bg-white dark:bg-gray-900">
            <div class="px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('invoices.invoices') }}</p>
            </div>
        </section>
        @if(count($invoices) === 0)
            <div class="px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No invoices for the moment</p>
            </div>
        @else
            <table class="w-3/4 mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Actions
                        </th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-6 py-4">
                                {{ $invoice->name }}
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ $invoice->getUrl() }}" download
                                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center"
                                   target="_blank">
                                    <svg class="fill-current w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path d="M13 8V2H7v6H2l8 8 8-8h-5zM0 18h20v2H0v-2z" />
                                    </svg>
                                    <span>{{ __('buttons.download') }}</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>
