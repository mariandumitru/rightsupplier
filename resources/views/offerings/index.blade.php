<x-app-layout>
    @if($offerings->count() === 0)
        <div class="py-4 px-4 mx-auto max-w-screen-md">
            <p class="mb-4 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('offer.offerings_list_empty') }}.</p>
            <p class="mb-4 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                <a href="{{ route('offering_categories') }}" class="text-blue-500 font-bold">
                    {{ __('messages.click_here') }}
                </a>
                {{ __('messages.and_add_more') }}.
            </p>
        </div>
    @else
        <div class="py-4 px-4 mx-auto max-w-screen-md">
            <p class="mb-4 text-center text-gray-500 dark:text-gray-400">
                <a href="{{ route('offering_categories') }}" class="text-blue-500 font-bold">
                    {{ __('messages.click_here') }}
                </a> {{ __('messages.and_add_more') }}.
            </p>
        </div>
        @include('offerings._table')
    @endif
</x-app-layout>
