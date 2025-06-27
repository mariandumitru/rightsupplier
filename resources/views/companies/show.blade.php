<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="container grid gap-8 px-6 py-12 mx-auto lg:grid-cols-3">
            <div>
                <p class="font-medium text-blue-500 dark:text-blue-400">{{ __('company.my_company') }}</p>

                <h1 class="mt-2 text-2xl font-semibold text-gray-800 md:text-3xl dark:text-white">
                    {{ __('messages.name') }}: {{ $company->name }}
                </h1>

                <p class="mt-3 text-gray-500 dark:text-gray-400 break-all">
                    {{ __('company.description') }}: {{ $company->description }}
                </p>
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <a href="{{ route('pages.dashboard') }}"
                       class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        <svg class="w-6 h-6 text-white dark:text-white" aria-hidden="true"
                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 5H1m0 0 4 4M1 5l4-4" />
                        </svg>
                        <span class="ml-3">{{ __('dashboard.back_to_dashboard') }}</span>
                    </a>
                </div>

                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <a href="{{ route('companies.edit', ['id' => $company->id]) }}"
                       class="m-2 mr-4 text-white bg-orange-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        {{ __('company.edit_company_details') }}
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-12 lg:col-span-2 sm:grid-cols-2 ">
                <div class="p-4 rounded-lg bg-blue-50 md:p-6 dark:bg-gray-800">
                    <span class="inline-block p-3 text-blue-500 rounded-lg bg-blue-100/80 dark:bg-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                             stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                    </span>

                    <h2 class="mt-4 text-base font-medium text-gray-800 dark:text-white">{{ __('company.email') }}</h2>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ __('company.email_reason') }}</p>
                    <p class="mt-2 text-sm text-blue-500 dark:text-blue-400">{{ $company->email }}</p>
                </div>

                @if($company->user->isClient())
                    <div class="p-4 rounded-lg bg-blue-50 md:p-6 dark:bg-gray-800">
                        <span class="inline-block p-3 text-blue-500 rounded-lg bg-blue-100/80 dark:bg-gray-700">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                        </span>

                        <h2 class="mt-4 text-base font-medium text-gray-800 dark:text-white">{{ __('company.my_locations') }}</h2>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ __('company.locations_reason') }}</p>
                        <p class="mt-2 text-sm text-blue-500 dark:text-blue-400 break-all">{{ $company->locations }}</p>
                    </div>
                @endif
                @if(!is_null($company->user->billingProfile))
                    <div class="bg-blue-50 border border-gray-200 rounded-lg shadow p-6 space-y-4 ">
                        <h2 class="text-xl font-semibold text-gray-800">
                            {{ __('billing_profile.billing_information') }}
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-700">
                            <div>
                                <span class="font-medium">{{ __('billing_profile.entity_type') }}:</span>
                                {{ __('billing_profile.' . $company->user->billingProfile?->entity_type) }}
                            </div>

                            <div>
                                <span class="font-medium">{{ __('billing_profile.registration_number') }}:</span>
                                {{ $company->user->billingProfile?->registration_number }}
                            </div>

                            <div>
                                <span class="font-medium">{{ __('billing_profile.vat_number') }}:</span>
                                {{ $company->user->billingProfile?->vat_number }}
                            </div>

                            <div>
                                <span class="font-medium">{{ __('billing_profile.company_name') }}:</span>
                                {{ $company->user->billingProfile?->company_name }}
                            </div>

                            <div>
                                <span class="font-medium">{{ __('billing_profile.legal_representative') }}:</span>
                                {{ $company->user->billingProfile?->legal_representative }}
                            </div>

                            <div>
                                <span class="font-medium">{{ __('billing_profile.iban') }}:</span>
                                {{ $company->user->billingProfile?->iban }}
                            </div>

                            <div>
                                <span class="font-medium">{{ __('billing_profile.bank_name') }}:</span>
                                {{ $company->user->billingProfile?->bank_name }}
                            </div>
                        </div>
                    </div>
                @endif

                <div class="p-4 rounded-lg bg-blue-50 md:p-6 dark:bg-gray-800">
                    <span class="inline-block p-3 text-blue-500 rounded-lg bg-blue-100/80 dark:bg-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                             stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                    </span>

                    <h2 class="mt-4 text-base font-medium text-gray-800 dark:text-white">{{ __('company.address') }}</h2>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ __('company.address_reason') }}</p>
                    <p class="mt-2 text-sm text-blue-500 dark:text-blue-400 break-all">{{ $company?->address?->getFull() }}</p>
                </div>

                <div class="p-4 rounded-lg bg-blue-50 md:p-6 dark:bg-gray-800">
                    <span class="inline-block p-3 text-blue-500 rounded-lg bg-blue-100/80 dark:bg-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                             stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                    </span>

                    <h2 class="mt-4 text-base font-medium text-gray-800 dark:text-white">{{ __('company.phone') }}</h2>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ __('company.phone_reason') }}</p>
                    <p class="mt-2 text-sm text-blue-500 dark:text-blue-400">
                        <a href="tel:{{ $company->phone }}">{{ $company->phone }}</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
