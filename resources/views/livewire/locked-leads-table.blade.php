<div class="overflow-x-auto px-4 lg:px-8 py-8">
    <table class="w-full text-sm text-left text-gray-700 dark:text-gray-300">
        <thead class="text-xs uppercase bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
            <tr>
                <th class="px-4 py-3">{{ __('lead.subcategories') }}</th>
                <th class="px-4 py-3">{{ __('lead.subcategories_count') }}</th>
                <th class="px-4 py-3">{{ __('lead.price') }}</th>
                <th class="px-4 py-3">{{ __('lead.address') }}</th>
                <th class="px-4 py-3">{{ __('lead.actions') }}</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($leads as $lead)
                @php
                    $subcategories = $lead->demands->pluck('subcategory')->unique();
                    $names = $subcategories->map(function ($subcategory) {
                        return $subcategory->displayName();
                    })->implode(' - ');
                @endphp
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                    <td class="px-4 py-3">{{ $names }}</td>
                    <td class="px-4 py-3">{{ $lead->demands->count() }}</td>
                    <td class="px-4 py-3">€{{ $lead->price }} {{ __('lead.or') }} {{ $lead->price }} {{ strtolower( __('lead.credits')) }}</td>
                    <td class="px-4 py-3">
                        @if($lead->buyer?->address)
                            {{ $lead->buyer?->address?->country }},
                            {{ $lead->buyer?->address?->state }},
                            {{ $lead->buyer?->address?->city }},
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex space-x-2">
                            @if(!$company->user->billingProfile)
                                <button
                                    wire:click="openBillingProfileModal({{ $user->id }}, {{ $lead->id }})"
                                    type="button"
                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded text-xs px-3 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                                >
                                    {{ __('lead.purchase_lead_eur', ['amount' => $lead->price]) }}
                                </button>
                            @else
                                <a href="{{ route('lead.checkout', ['lead' => $lead]) }}"
                                   class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded text-xs px-3 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                    {{ __('lead.purchase_lead_eur', ['amount' => $lead->price]) }}
                                </a>
                            @endif
                            @if($company->credits > $lead->price)
                                <button data-modal-target="purchaseWithCreditsModal-{{ $lead->id }}"
                                        data-modal-toggle="purchaseWithCreditsModal-{{ $lead->id }}"
                                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded text-xs px-3 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                    {{ __('lead.purchase_lead_credits', ['amount' => $lead->price]) }}
                                </button>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <button data-collapse-toggle="demands-{{ $lead->id }}" type="button"
                                class="text-blue-600 hover:underline font-medium text-sm">
                            {{ __('lead.view_demands') }}
                        </button>
                    </td>
                </tr>

                <tr id="demands-{{ $lead->id }}" class="hidden bg-gray-50 dark:bg-gray-900">
                    <td colspan="6" class="px-4 py-4">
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
                                @foreach($lead->demands as $demand)
                                    <tr class="border-b border-gray-200 dark:border-gray-600">
                                        <td class="px-4 py-2">
                                            {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }}
                                        </td>
                                        <td class="px-4 py-2 italic">{{ $demand->description }}</td>
                                        <td class="px-4 py-2">{{ $demand->quantity ?? '-' }}</td>
                                        <td class="px-4 py-2">
                                            {{ $demand->updated_at?->diffForHumans() ?? $demand->created_at?->diffForHumans() }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>

                @include('leads._purchase_with_credits_modal', ['lead' => $lead])
            @endforeach
        </tbody>
    </table>

    @if($billingProfileFor)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40" aria-hidden="true"
             wire:click="closeBillingProfileModal"></div>
        <div class="fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full h-full">
            <div class="relative p-4 w-full max-w-xl">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-md font-semibold text-gray-900 dark:text-white">
                            {{ __('billing_profile.headline') }}
                        </h3>

                        <button type="button" wire:click="closeBillingProfileModal"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                            <svg class="w-3 h-3" aria-hidden="true" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="m1 1 6 6m0 0l6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <div class="p-4 md:p-5 max-h-[80vh] overflow-y-auto">
                        <form
                            wire:submit.prevent="{{ $billingProfileFor->billingProfile ? 'updateBillingProfile' : 'saveBillingProfile' }}"
                            class="space-y-6">

                            @if(!$billingProfileAutofilled)
                                <div class="space-y-4">
                                    <div>
                                        <label for="vat_number"
                                               class="block text-sm font-semibold mb-2">{{ __('billing_profile.vat_number') }} - {{ __('billing_profile.sub_headline') }}</label>
                                        <input id="vat_number" type="text"
                                               wire:model.defer="billingProfileFields.vat_number"
                                               class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-700" />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-sm font-semibold mb-2">{{ __('billing_profile.company_name') }}</label>
                                        <input type="text"
                                               class="w-full p-3 rounded-lg border bg-gray-100 dark:bg-gray-800"
                                               value="{{ $billingProfileFor->company->name ?? '' }}" disabled>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-sm font-semibold mb-2">{{ __('billing_profile.legal_representative') }}</label>
                                        <input type="text"
                                               class="w-full p-3 rounded-lg border bg-gray-100 dark:bg-gray-800"
                                               value="{{ $billingProfileFor->getFullName() }}" disabled>
                                    </div>
                                    <div class="flex justify-between mt-6 gap-2">
                                        <button type="button"
                                                class="inline-flex items-center px-6 py-2 bg-orange-400 hover:bg-orange-500 text-white font-semibold rounded-lg shadow-sm focus:outline-none"
                                                wire:click="autofillBillingProfile">
                                            {{ __('billing_profile.autofill') }}
                                        </button>
                                        <button type="button" wire:click="closeBillingProfileModal"
                                                class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                                            {{ __('billing_profile.cancel') }}
                                        </button>
                                    </div>
                                </div>
                            @else
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($billingProfileFieldsOrder as [$field, $label])
                                        <div>
                                            <label for="billingProfileFields_{{ $field }}"
                                                   class="block text-sm font-semibold mb-2">{{ __('billing_profile.' . $field) }}</label>
                                            <input id="billingProfileFields_{{ $field }}" type="text"
                                                   wire:model.defer="billingProfileFields.{{ $field }}"
                                                   class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-700" />
                                        </div>
                                    @endforeach
                                </div>
                                <div class="flex justify-between mt-6 gap-2">
                                    <button type="submit"
                                            class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm focus:outline-none">
                                        {{ __('billing_profile.save_and_continue') }}
                                    </button>
                                    <button type="button" wire:click="closeBillingProfileModal"
                                            class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                                        {{ __('billing_profile.cancel') }}
                                    </button>
                                </div>
                            @endif

                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="py-8">
        {{ $leads->links() }}
    </div>
</div>
