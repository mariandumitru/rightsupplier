<div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-12 lg:max-w-7xl lg:px-8">
    @if($data['isUnlocked'])
        <h2 class="text-2xl font-bold tracking-tight text-gray-900">{{ __('messages.name') }}: {{ $data['buyer']->name }}</h2>
        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('messages.description') }}: {{ $data['buyer']->description }}</h2>
        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('messages.email') }}: {{ $data['buyer']->email }}, Phone: {{ $data['buyer']->phone }}</h2>
        <h2 class="text-xl font-bold tracking-tight text-gray-500">{{ __('messages.address') }}: {{ $data['buyer']->address->country }}, {{ $data['buyer']->address->state }}, {{ $data['buyer']->address->city }}, {{ $data['buyer']->address->address }}</h2>
    @else

        <div class="flex">
            <button data-modal-target="paymentModal" data-modal-toggle="paymentModal"
                    class="block mr-2 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                    type="button">
                {{ __('lead.purchase_lead_eur', ['amount' => $data['price']]) }}
            </button>
            <button data-modal-target="purchaseWithCreditsModal" data-modal-toggle="purchaseWithCreditsModal"
                    class="block ml-2 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                    type="button">
                {{ __('lead.purchase_lead_credits', ['amount' => $data['creditsCost']]) }}
            </button>
        </div>

        @include('leads._prices_help')
        <h2 class="text-2xl font-bold tracking-tight text-gray-900">Name: *****</h2>
        <h2 class="text-xl font-bold tracking-tight text-gray-500">Description: {{ $data['buyer']->description }}</h2>
        <h2 class="text-xl font-bold tracking-tight text-gray-500">Email: *****, Phone: *****</h2>
        <h2 class="text-xl font-bold tracking-tight text-gray-500">Address: {{ $data['buyer']->address->country }}, {{ $data['buyer']->address->state }}, *****</h2>
    @endif
    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
        @foreach($data['demands'] as $demand)
            <div class="group relative">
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
