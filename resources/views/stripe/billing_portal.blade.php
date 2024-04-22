<div class="items-center bg-gray-50 rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700">
    @if(is_null($company))
        <a role="link" aria-disabled="true">
            <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ __('dashboard.my_bills') }}</h1>
            <img class="w-full h-auto object-cover"
                 src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/invoice.webp"
                 alt="my products and services image">
            <p class="hidden md:block text-lg font-normal text-gray-500 dark:text-gray-400 text-center py-4 px-4">{{ __('dashboard.view_invoices_after_company_details') }}</p>
        </a>
    @else
        <form method="POST" action="{{ route('billing.portal.session') }}">
            <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">
                @csrf
                <button type="submit">{{ __('dashboard.my_bills') }}</button>
            </h1>
            <img class="w-full h-auto object-cover"
                 src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/invoice.webp"
                 alt="my products and services image">
        </form>
    @endif
</div>
