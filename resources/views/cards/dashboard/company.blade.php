<div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    @if(is_null($company))
        <a role="link" aria-disabled="true">
            <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ __('dashboard.my_company') }}</h1>
            <img class="w-full h-auto object-cover" src="https://RightSupplier.fra1.cdn.digitaloceanspaces.com/dashboard/RightSupplier_company.png" alt="leads">
            @include('companies.forms.create')
        </a>
    @else
            <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ $company->name }}</h1>
            <div class="relative inline-block">
            <img class="w-full h-auto object-cover" src="{{ $user->getFirstMediaUrl('company_logos') ? $user->getFirstMediaUrl('company_logos') : 'https://RightSupplier.fra1.cdn.digitaloceanspaces.com/dashboard/RightSupplier_company.png'}}" alt="leads">
                <div
                    class="absolute inset-0 w-full h-full bg-black bg-opacity-50 opacity-0 hover:opacity-100 flex items-center justify-center space-x-2 text-white font-bold text-xl transition-opacity duration-300 ease-in-out">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4-4m0 0l-4 4m4-4v12" />
                    </svg>
                    <button data-modal-target="logo-modal" data-modal-toggle="logo-modal">{{ __('dashboard.upload_company_logo') }}</button>
                </div>
            </div>
            @include('companies.forms.edit')
    @endif
</div>
