<x-app-layout>
    @include('opportunities._header')

    @if($opportunities->isEmpty())
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">
                    {{ __('opportunity.no_opportunities') }}
                </p>
            </div>
        </section>
    @else
        <div class="overflow-x-auto px-4 lg:px-8 py-8">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs uppercase bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                    <tr>
                        <th scope="col" class="px-4 py-3">{{ __('opportunity.contact_person') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('opportunity.name') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('opportunity.locations') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('opportunity.email') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('opportunity.phone') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('opportunity.address') }}</th>
                        <th scope="col" class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($opportunities as $opportunity)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-4 py-3">{{ $opportunity->buyer->user->getFullName() }}</td>
                            <td class="px-4 py-3">{{ $opportunity->buyer->name }}</td>
                            <td class="px-4 py-3">{{ $opportunity->buyer->locations ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $opportunity->buyer->email }}</td>
                            <td class="px-4 py-3">{{ $opportunity->buyer->phone }}</td>
                            <td class="px-4 py-3">
                                @if($opportunity->buyer->address)
                                    {{ $opportunity->buyer->address->country }},
                                    {{ $opportunity->buyer->address->state }},
                                    {{ $opportunity->buyer->address->city }},
                                    {{ $opportunity->buyer->address->address }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button data-collapse-toggle="demands-{{ $opportunity->buyer->id }}"
                                        type="button"
                                        class="text-blue-600 hover:underline font-medium text-sm">
                                    {{ __('opportunity.view_demands') }}
                                </button>
                            </td>
                        </tr>

                        <tr id="demands-{{ $opportunity->buyer->id }}"
                            class="hidden bg-gray-50 dark:bg-gray-900">
                            <td colspan="7" class="px-4 py-4">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm text-gray-700 dark:text-gray-300">
                                        <thead>
                                            <tr class="text-xs uppercase bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200">
                                                <th class="px-4 py-2">{{ __('opportunity.subcategory') }}</th>
                                                <th class="px-4 py-2">{{ __('opportunity.comment') }}</th>
                                                <th class="px-4 py-2">{{ __('opportunity.min_quantity') }}</th>
                                                <th class="px-4 py-2">{{ __('opportunity.added_at') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
{{--                                            @foreach($opportunity as $opportunity)--}}
                                                <tr class="border-b border-gray-200 dark:border-gray-600">
                                                    <td class="px-4 py-2">
                                                        {{ App::isLocale('ro')
                                                            ? $opportunity->demand->subcategory->name_ro
                                                            : $opportunity->demand->subcategory->name }}
                                                    </td>
                                                    <td class="px-4 py-2 italic">{{ $opportunity->demand->description }}</td>
                                                    <td class="px-4 py-2">{{ $opportunity->demand->quantity ?? '-' }}</td>
                                                    <td class="px-4 py-2">
                                                        {{ $opportunity->created_at?->diffForHumans() }}
                                                    </td>
                                                </tr>
{{--                                            @endforeach--}}
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="py-8">
                {{ $opportunities->links() }}
            </div>
        </div>
    @endif
</x-app-layout>
