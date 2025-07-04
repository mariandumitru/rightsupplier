<x-app-layout>
    @include('leads._header')
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">
                {{ __('messages.explore_opportunities') }}
            </h2>
            <h2 class="mb-4 text-xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">
                {{ __('credit.available_credits') }}: {{ $company->credits }}
            </h2>
        </div>
    </section>

    @if($leads->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">
                    {{ __('messages.no_opportunities') }}
                </p>
            </div>
        </section>
    @else
        <livewire:locked-leads-table />
    @endif

    <div id="3d-secure-modal" class="hidden">
        <div class="p-4 w-full max-w-md">
            <div class="bg-white rounded-lg shadow">
                <div class="p-4">
                    <p>{{ __('lead.complete_additional_auth') }}</p>
                    <div id="3d-secure-errors" role="alert" class="text-red-500 mt-2"></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
