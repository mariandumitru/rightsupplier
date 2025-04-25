<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-4 px-4 mx-auto max-w-screen-xl lg:py-10">
            @if(!empty($error))
                <div class="py-4 px-4 mx-auto max-w-screen-xl lg:py-10">
                    <section class="bg-white dark:bg-gray-900">
                        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                            <h2 class="mb-4 text-3xl tracking-tight font-bold text-danger">{{ $error }}</h2>
                        </div>
                    </section>
                </div>
            @endif
            <section class="bg-white dark:bg-gray-900">
                <div class="py-2 lg:py-4 px-4 mx-auto max-w-screen-md text-center">
                    <h2 class="text-xl md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('dashboard.company_dashboard', ['name' => $company ? $company->name : $user->first_name])  }}</h2>
                    <h3 class="mb-4 text-lg md:text-xl tracking-tight font-bold text-gray-600 dark:text-white">{{ __('credit.available_credits')  }}: {{ $company->credits }}</h3>
                </div>
            </section>
            @if($hasBuyerRole)
                <div class="flex justify-center w">
                    <div class="grid grid-cols-2 gap-4 justify-items-center">
                        @include('dashboard.company',['company' => $company])
                        @include('dashboard.demands',['company' => $company])
                    </div>
                </div>
            @endif

            @if($hasSellerRole)
                <div class="flex justify-center">
                    <div class="grid grid-cols-3 md:grid-cols-4 gap-4 md:gap-8 justify-items-center">
                        @include('dashboard.company',['company' => $company])

                        @include('dashboard.offerings',['company' => $company])

                        @include('dashboard.leads',['company' => $company])

                        @include('dashboard.add_credits',['company' => $company])

                        @include('dashboard.bonus_credits',['company' => $company])

                        @include('dashboard.transactions',['company' => $company])

                        @include('stripe.billing_portal', ['imagePath' => 'https://t4.ftcdn.net/jpg/05/97/91/83/240_F_597918379_Qz6aOWjXmiyduFxbwKcjYBLHPlY8FMKO.jpg',])
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
