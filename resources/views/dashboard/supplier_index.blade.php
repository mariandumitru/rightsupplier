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
                <div class="py-2 lg:py-4 px-2 md:px-4 mx-auto max-w-screen-md text-center">
                    <h2 class="text-lg md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('dashboard.welcome_back', ['name' => $user->first_name])  }}</h2>
                    @if(!is_null($company))
                        <h3 class="mb-4 text-sm md:text-xl tracking-tight font-bold text-gray-600 dark:text-white">{{ __('credit.available_credits')  }}: {{ $company->credits ?? 0 }}</h3>
                    @endif
                </div>
            </section>
            <div class="flex justify-center">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 justify-items-center">
                    <x-dashboard-card
                            title="{{ __('dashboard.my_company') }}"
                            description="{{ __('dashboard.company_description') }}"
                            linkUrl="{{ is_null($company) ? route('companies.create') : route('company.show', ['id' => $company->id]) }}"
                            linkText="{{ is_null($company) ? __('company.add_company_details') : __('dashboard.see_more') }}"
                    />

                    <x-dashboard-card
                            title="{{ __('dashboard.my_products_and_services') }}"
                            description="{{ is_null($company) ? __('dashboard.no_company_offerings') : __('dashboard.offerings_description') }}"
                            linkUrl="{{ is_null($company) ? '#' : route('offerings.index') }}"
                            linkText="{{ is_null($company) ? '' : __('dashboard.see_more') }}"
                    />

                    <x-dashboard-card
                            title="{{ __('dashboard.my_leads') }}"
                            description="{{ is_null($company) ? __('dashboard.no_company_leads') : __('dashboard.leads_description') }}"
                            linkUrl="{{ is_null($company) ? '#' : route('leads.locked.index') }}"
                            linkText="{{ is_null($company) ? '' : __('dashboard.see_more') }}"
                    />

                    <x-dashboard-card
                            title="{{ __('dashboard.top_up_credit') }}"
                            description="{{ is_null($company) ? __('dashboard.no_company_credits_bonus') : __('dashboard.top_up_credit_description') }}"
                            linkUrl="{{ is_null($company) ? '#' : route('pages.credits') }}"
                            linkText="{{ is_null($company) ? __('dashboard.no_company_leads') : __('dashboard.see_more') }}"
                    />

                    @if($company)
                        <x-dashboard-card
                                title="{{ __('dashboard.credits_history') }}"
                                description="{{  __('dashboard.credits_history_description') }}"
                                linkUrl="{{ route('user.credits-history') }}"
                                linkText="{{ __('dashboard.see_more') }}"
                        />

                        <x-dashboard-card
                                title="{{ __('dashboard.my_transactions') }}"
                                description="{{  __('dashboard.my_transactions_description') }}"
                                linkUrl="{{ route('user.transactions-history') }}"
                                linkText="{{ __('dashboard.see_more') }}"
                        />
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
