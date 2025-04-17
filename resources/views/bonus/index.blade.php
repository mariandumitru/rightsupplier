<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-5 px-5 mx-auto max-w-screen-xl lg:py-16">
            <div class="mb-10 relative overflow-x-auto shadow-md sm:rounded-lg">
                <section class="bg-white dark:bg-gray-900">
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('bonus.total_from_bonuses') }}: {{ $total }}</p>
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-gray-900 dark:text-gray-400 sm:text-xl">{{ __('bonus.win_credits') }}</p>
                    </div>
                </section>
                @if($bonuses->count() === 0)
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No bonuses for the moment</p>
                    </div>
                @else
                    <table class="w-3/4 mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-5 py-3">
                                    {{ __('bonus.date') }}
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    {{ __('bonus.description') }}
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    {{ __('bonus.credits_spent') }}
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    {{ __('bonus.bonus_earned') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bonuses as $bonus)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="px-5 py-4">
                                        {{ $bonus->created_at->format('d-m-Y') }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $bonus->reason }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $bonus->credits_spent }}
                                    </td>
                                    <td class="px-5 py-4">
                                        +{{ $bonus->bonus_earned }}
                                    </td>
                                </tr>
                            @endforeach
                            <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">
                                {{ $bonuses->links() }}
                            </div>
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
