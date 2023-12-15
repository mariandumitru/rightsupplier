<x-app-layout>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-3/4 mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Lead
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Opportunities
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Sum
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Unit
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Purchase Date
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                    <td class="px-6 py-4">
                        {{ $purchase->lead }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $purchase->categories }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $purchase->sum }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $purchase->unit }}
                    </td>
                    <td class="px-6 py-4">
                        {{ \Carbon\Carbon::parse($purchase->purchased_at)->format('Y-m-d H:i:s') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app-layout>
