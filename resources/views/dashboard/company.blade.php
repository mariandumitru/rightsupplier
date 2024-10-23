<div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    @if(is_null($company))
        <h1 class="text-gray-400 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">
            {{ __('dashboard.my_company') }}
        </h1>

        <img class="w-full h-auto object-cover"
             src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/company.webp"
             alt="company"
        >
        <a href="{{ route('companies.create') }}"
           class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            {{ __('company.add_company_details') }}
        </a>
    @else
        <a href="{{ route('company.show', ['id' => $company->id]) }}">
            <h1 class="text-indigo-500 hover:text-indigo-700 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">
                {{ __('dashboard.my_company') }}
            </h1>
        </a>

        <a href="{{ route('company.show', ['id' => $company->id]) }}">
            <img class="w-full h-auto object-cover relative z-0 rounded-lg transition-all duration-300 hover:scale-110"
                 src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/company.webp"
                 alt="company"
            >
        </a>
        <a href="{{ route('companies.edit', ['id' => $company->id]) }}"
           class="m-2 mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            {{ __('company.edit_company_details') }}
        </a>
    @endif
</div>
