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
                    <h2 class="text-xl md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('dashboard.welcome_back', ['name' => $company ? $company->name : $user->first_name])  }}</h2>
                </div>
            </section>
            <div class="flex justify-center">
                <div class="grid grid-cols-2 md:grid-cols-4 col-start-2 gap-4 justify-items-center">
                    <div class="hidden md:block"></div>
                    <x-dashboard-card
                        title="{{ __('dashboard.my_company') }}"
                        description="{{ __('dashboard.company_description') }}"
                        linkUrl="{{ is_null($company) ? route('companies.create') : route('company.show', ['id' => $company->id]) }}"
                        linkText="{{ is_null($company) ? __('company.add_company_details') : __('dashboard.see_more') }}"
                    />
                    <x-dashboard-card
                        title="{{ __('dashboard.my_demands') }}"
                        description="{{ is_null($company) ? __('dashboard.no_company_demands') : __('dashboard.demands_description') }}"
                        linkUrl="{{ is_null($company) ? '#' : route('demands.index') }}"
                        linkText="{{ is_null($company) ? '' : __('dashboard.see_more') }}"
                    />
                    <div class="hidden md:block"></div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
