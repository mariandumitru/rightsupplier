<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">{{ __('messages.explore_opportunities') }}</h2>
            <h2 class="mb-4 text-xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">{{ __('messages.available_credits') }}: {{ $company->credits }}</h2>
        </div>
    </section>
    @if($companiesWithCategories->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('messages.no_opportunities') }}</p>
            </div>
        </section>
    @else
        <div class="bg-white">
            @foreach($companiesWithCategories as $data)
                @include('leads._leads')
                @include('leads._payment_modal')
                @include('leads._purchase_with_credits_modal')
            @endforeach
        </div>
    @endif

    <div id="3d-secure-modal" class="hidden">
        <!-- Modal content -->
        <div class="p-4 w-full max-w-md">
            <div class="bg-white rounded-lg shadow">
                <div class="p-4">
                    <p>Please complete the additional authentication required to finalize your payment.</p>
                    <div id="3d-secure-errors" role="alert" class="text-red-500 mt-2"></div>
                </div>
            </div>
        </div>
    </div>

    @include('leads._stripe_script')
</x-app-layout>
