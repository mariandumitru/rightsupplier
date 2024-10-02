<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            @if(!empty($error))
                <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
                    <section class="bg-white dark:bg-gray-900">
                        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                            <h2 class="mb-4 text-3xl tracking-tight font-bold text-danger">{{ $error }}</h2>
                        </div>
                    </section>
                </div>
            @endif
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                    <h2 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('dashboard.company_dashboard', ['name' => $company ? $company->name : $user->first_name])  }}</h2>
                </div>
            </section>

                <p>{{ $company->user->password }}</p>
            <div class="flex justify-center">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10 md:gap-8 justify-items-center">
                    @include('dashboard.company',['company' => $company])
                    @if($hasBuyerRole)

                        @include('dashboard.demands',['company' => $company])
                    @endif

                    @if($hasSellerRole)
                        @include('dashboard.offerings',['company' => $company])

                        @include('dashboard.leads',['company' => $company])

                        @include('dashboard.add_credits',['company' => $company])

                        @include('dashboard.transactions',['company' => $company])

                        @include('stripe.billing_portal', ['imagePath' => 'https://t4.ftcdn.net/jpg/05/97/91/83/240_F_597918379_Qz6aOWjXmiyduFxbwKcjYBLHPlY8FMKO.jpg',])
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
