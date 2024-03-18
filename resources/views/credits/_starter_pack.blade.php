<div
    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
    <h3 class="mb-2 text-2xl font-semibold">Starter Pack</h3>
    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.starter_pack_description') }}</p>
    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">{{ __('messages.invest') }} <span
            class="font-bold">€45</span> {{ __('messages.and_receive') }} <span
            class="font-bold">50 {{ __('messages.credits') }} </span> {{ __('messages.begin_acquisition_journey') }}
    </p>
    <p class="text-gray-500 font-bold my-4">
        {{ __('messages.starter_pack_example') }}
    </p>
    <div class="flex justify-center items-baseline my-4">
        <span class="text-2xl font-extrabold dark:text-gray-400">Є45 / 50 {{ __('messages.credits') }}</span>
    </div>
    <button
        class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
        type="button"
    >
        @if(\Illuminate\Support\Facades\Auth::check())
            <a href="{{ route('credits.checkout-80') }}">{{ __('messages.get_credits', ['credits' => 50, 'amount' => 45]) }}</a>
        @else
            <a href="{{ route('register') }}">{{ __('messages.register_get_bonus') }}</a>
        @endif
    </button>
</div>
