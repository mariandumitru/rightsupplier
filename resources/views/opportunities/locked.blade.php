<x-app-layout>
    @include('opportunities._header')

    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">
                {{ __('messages.explore_opportunities') }}
            </h2>
            <h2 class="mb-4 text-xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">
                {{ __('credit.available_credits') }}: {{ $company->credits }}
            </h2>
        </div>
    </section>

    @if($opportunities->isEmpty())
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">
                    {{ __('messages.no_opportunities') }}
                </p>
            </div>
        </section>
    @else
        <div class="overflow-x-auto px-4 lg:px-8 py-8">
            <table class="w-full text-sm text-left text-gray-700 dark:text-gray-300">
                <thead class="text-xs uppercase bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                    <tr>
                        <th class="px-4 py-3">{{ __('opportunity.subcategory') }}</th>
                        <th class="px-4 py-3">{{ __('opportunity.subcategories_count') }}</th>
                        <th class="px-4 py-3">{{ __('opportunity.price') }}</th>
                        <th class="px-4 py-3">{{ __('opportunity.address') }}</th>
                        <th class="px-4 py-3">{{ __('opportunity.actions') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($opportunities as $opportunity)
                        @php
                            $subcategory = $opportunity->demand->subcategory;
                            $name = App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name;
                        @endphp
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-4 py-3">{{ $name }}</td>
                            <td class="px-4 py-3">€{{ $opportunity->price }} {{ __('lead.or') }} {{ $opportunity->creditsCost }} {{ strtolower(__('lead.credits')) }}</td>
                            <td class="px-4 py-3">
                                @if($opportunity->buyer?->address)
                                    {{ $opportunity->buyer->address->country }},
                                    {{ $opportunity->buyer->address->state }},
                                    {{ $opportunity->buyer->address->city }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex space-x-2">
                                    <a href="{{ route('lead.checkout', ['leadId' => $opportunity->id]) }}"
                                       class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded text-xs px-3 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                        {{ __('lead.purchase_lead_eur', ['amount' => $opportunity->price]) }}
                                    </a>
                                    <button data-modal-target="purchaseWithCreditsModal-{{ $opportunity->id }}"
                                            data-modal-toggle="purchaseWithCreditsModal-{{ $opportunity->id }}"
                                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded text-xs px-3 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                        {{ __('lead.purchase_lead_credits', ['amount' => $opportunity->creditsCost]) }}
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button data-collapse-toggle="demands-{{ $opportunity->id }}" type="button"
                                        class="text-blue-600 hover:underline font-medium text-sm">
                                    {{ __('lead.view_demand') }}
                                </button>
                            </td>
                        </tr>

                        <tr id="demands-{{ $opportunity->id }}" class="hidden bg-gray-50 dark:bg-gray-900">
                            <td colspan="5" class="px-4 py-4">
                                <table class="w-full text-sm text-gray-700 dark:text-gray-300">
                                    <thead>
                                        <tr class="text-xs uppercase bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200">
                                            <th class="px-4 py-2">{{ __('lead.subcategory') }}</th>
                                            <th class="px-4 py-2">{{ __('lead.comment') }}</th>
                                            <th class="px-4 py-2">{{ __('lead.min_quantity') }}</th>
                                            <th class="px-4 py-2">{{ __('lead.added_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-b border-gray-200 dark:border-gray-600">
                                            <td class="px-4 py-2">{{ $name }}</td>
                                            <td class="px-4 py-2 italic">{{ $opportunity->demand->description }}</td>
                                            <td class="px-4 py-2">{{ $opportunity->demand->quantity ?? '-' }}</td>
                                            <td class="px-4 py-2">
                                                {{ $opportunity->demand->updated_at?->diffForHumans() ?? $opportunity->demand->created_at?->diffForHumans() }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>

                        @include('leads._purchase_with_credits_modal', ['lead' => $opportunity])
                    @endforeach
                </tbody>
            </table>

            <div class="py-8">
                {{ $opportunities->links() }}
            </div>
        </div>
    @endif

    <div id="3d-secure-modal" class="hidden">
        <div class="p-4 w-full max-w-md">
            <div class="bg-white rounded-lg shadow">
                <div class="p-4">
                    <p>{{ __('lead.complete_additional_auth') }}</p>
                    <div id="3d-secure-errors" role="alert" class="text-red-500 mt-2"></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
