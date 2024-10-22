@php
    use App\Models\Address;
@endphp

<div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    @if(is_null($company))
        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ __('dashboard.my_company') }}</h1>
        <img class="w-full h-auto object-cover"
             src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/company.webp" alt="company">
        <a href="{{ route('companies.create') }}"
           class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            {{ __('company.add_company_details') }}
        </a>
    @else
        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ $company->name }}</h1>

        <div
            class="w-full max-w-md p-4 bg-white border border-gray-200 rounded-lg shadow sm:p-8 dark:bg-gray-800 dark:border-gray-700">
            <div class="flow-root">
                <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
                    <li class="py-3 sm:py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                            </div>
                            <div class="flex-1 min-w-0 ms-4">
                                <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                    {{ __('messages.email') }}
                                </p>
                            </div>
                            <div class="inline-flex items-center">
                                <p class="text-sm font-small text-gray-500">
                                    {{ $company->email }}
                                </p>
                            </div>
                        </div>
                    </li>
                    <li class="py-3 sm:py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                            </div>
                            <div class="flex-1 min-w-0 ms-4">
                                <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                    {{ __('messages.phone') }}
                                </p>
                            </div>
                            <div class="inline-flex items-center">
                                <p class="text-sm font-small text-gray-500">
                                    {{ $company->phone }}
                                </p>
                            </div>
                        </div>
                    </li>
                    <li class="py-3 sm:py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                            </div>
                            <div class="flex-1 min-w-0 ms-4">
                                <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                    {{ __('messages.description') }}
                                </p>
                            </div>
                            <div class="inline-flex items-center">
                                <p class="text-sm font-small text-gray-500">
                                    {{ mb_substr($company->description, 0, 30) }}...
                                </p>
                            </div>
                        </div>
                    </li>
                    <li class="py-3 sm:py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                            </div>
                            <div class="flex-1 min-w-0 ms-4">
                                <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                    {{ __('company.website') }}
                                </p>
                            </div>
                            <div class="inline-flex items-center">
                                @if(!is_null($company->website))
                                    <p class="text-sm font-small text-gray-500">
                                        {{ $company->website}}
                                    </p>
                                @else
                                    <p class="text-sm font-small text-red-500 italic">
                                        {{ __('company.website_not_added')}}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </li>
                    <li class="py-3 sm:py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                            </div>
                            <div class="flex-1 min-w-0 ms-4">
                                <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                    {{ __('messages.locations') }}
                                </p>
                            </div>
                            <div class="inline-flex items-center">
                                <p class="text-sm font-small text-gray-500">
                                    {{ $company->locations }}
                                </p>
                            </div>
                        </div>
                    </li>
                    <li class="py-3 sm:py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                            </div>
                            <div class="flex-1 min-w-0 ms-4">
                                <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                    {{ __('address.address') }}
                                </p>
                            </div>
                            @if($company->address instanceof Address)
                                <div class="inline-flex items-center">
                                    <ul class="text-sm font-small text-gray-500">
                                        <li>{{ $company->address->country }}</li>
                                        <li>{{ $company->address->state }}</li>
                                        <li>{{ $company->address->city }}</li>
                                        <li>{{ $company->address->address }}</li>
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <a href="{{ route('companies.edit', ['id' => $company->id]) }}"
           class="m-2 mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            {{ __('company.edit_company_details') }}
        </a>
    @endif
</div>
