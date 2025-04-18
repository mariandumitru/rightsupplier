<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">{{ __('messages.explore_opportunities') }}</h2>
            <h2 class="mb-4 text-xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">{{ __('credit.available_credits') }}: {{ $company->credits }}</h2>
        </div>
    </section>
    @if($leads->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('messages.no_opportunities') }}</p>
            </div>
        </section>
    @else
        <div class="bg-white">
            @foreach($leads as $lead)
                <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-12 lg:max-w-7xl lg:px-8">
                    @if($lead->status === 'unlocked')
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900">{{ __('lead.contact_person') }}: {{ $lead->buyer->user->getFullName() }}</h2>
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900">{{ __('lead.name') }}: {{ $lead->buyer->name }}</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.locations') }}: {{ $lead->buyer->locations }}</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.description') }}: {{ $lead->buyer->description }}</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.email') }}: {{ $lead->buyer->email }}, Phone: {{ $lead->buyer->phone }}</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.address') }}: {{ $lead->buyer?->address?->country }}, {{ $lead->buyer?->address?->state }}, {{ $lead->buyer?->address->city }}, {{ $lead->buyer?->address->address }}</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.address') }}: {{ $lead->buyer?->address?->country }}, {{ $lead->buyer?->address?->state }}, {{ $lead->buyer?->address->city }}, {{ $lead->buyer?->address->address }}</h2>
                    @else
                        <div class="flex">
                            <a href="{{ route('lead.checkout', ['leadId' => $lead->id]) }}"
                               class="block mr-2 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                               type="button">
                                {{ __('lead.purchase_lead_eur', ['amount' => $lead->price]) }}
                            </a>
                            <button data-modal-target="purchaseWithCreditsModal-{{ $lead->id }}"
                                    data-modal-toggle="purchaseWithCreditsModal-{{ $lead->id }}"
                                    class="block ml-2 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                                    type="button">
                                {{ __('lead.purchase_lead_credits', ['amount' => $lead->creditCost]) }}
                            </button>
                        </div>

                        @include('leads._prices_help')
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900">{{ __('lead.contact_person') }}: *****</h2>
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900">{{ __('lead.name') }}: *****</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.locations') }}: *****</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.description') }}: {{ $lead->buyer->description }}</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.email') }}: *****, Phone: *****</h2>
                        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.address') }}: {{ $lead->buyer?->address?->country }}, {{ $lead->buyer?->address?->state }}, *****</h2>
                    @endif
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                        @foreach($lead->demands as $demand)
                            <div class="group relative">
                                <div class="mt-4 flex justify-between">
                                    <div>
                                        <h3 class="font-bold text-gray-700">
                                            {{ __('lead.added_at') }}: {{ $demand->updated_at?->diffForHumans() ?? $demand->created_at?->diffForHumans() }}
                                        </h3>
                                    </div>
                                </div>
                                <div
                                    class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-md bg-gray-200 lg:aspect-none group-hover:opacity-75 lg:h-80">
                                    <img
                                        src="{{ $demand->subcategory->image_url }}"
                                        alt="{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name}} image"
                                        class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                                </div>
                                <div class="mt-4 flex justify-between">
                                    <div>
                                        <h3 class="font-bold text-gray-700">
                                            {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name}}
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-500">{{ __('lead.comment') }}: <span
                                                class="italic">{{ $demand->description }}</span></p>
                                        <p class="mt-1 text-sm text-gray-500">{{ $demand->quantity ? __('lead.min_quantity') . $demand->quantity : '' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @include('leads._purchase_with_credits_modal', ['lead' => $lead])
            @endforeach
            <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">
                {{ $leads->links() }}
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
