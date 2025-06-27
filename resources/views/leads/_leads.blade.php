<div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-12 lg:max-w-7xl lg:px-8">
    @if($lead->status === 'unlocked')
        <h2 class="text-2xl font-bold tracking-tight text-gray-900">{{ __('lead.contact_person') }}: {{ $lead->buyer->user->getFullName() }}</h2>
        <h2 class="text-2xl font-bold tracking-tight text-gray-900">{{ __('lead.name') }}: {{ $lead->buyer->name }}</h2>
        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.locations') }}: {{ $lead->buyer->locations }}</h2>
        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('lead.description') }}: {{ $lead->buyer->description }}</h2>
        <h2 class="text-xl font-bold tracking-tight text-gray-500">
            {{ __('lead.email') }}: {{ $lead->buyer->email }}, Phone: <a
                href="tel:{{ $lead->buyer->phone ?? '' }}">{{ $lead->buyer->phone }}</a>
        </h2>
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
