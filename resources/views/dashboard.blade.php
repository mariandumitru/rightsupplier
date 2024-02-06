<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6 ">

            @if(!empty($error))
                <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
                    <section class="bg-white dark:bg-gray-900">
                        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                            <h2 class="mb-4 text-3xl tracking-tight font-bold text-danger">{{ $error }}</h2>
                        </div>
                    </section>
                </div>
            @endif
            <div class="grid gap-8 mb-6 lg:mb-16 md:grid-cols-2">
                @include('cards.dashboard.company',['company' => $company])

                @if($hasBuyerRole)

                    @include('cards.dashboard.demands',['company' => $company])
                @endif

                @if($hasSellerRole)
                    @include('cards.dashboard.offerings',['company' => $company])

                    @include('cards.dashboard.leads',['company' => $company])

                    @include('cards.dashboard.add_credits',['company' => $company])

                    @include('cards.dashboard.purchases',['company' => $company])
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
