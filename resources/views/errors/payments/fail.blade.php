<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            @if ($errors->any())
                <div class="mx-auto max-w-screen-sm text-center">
                    <h1 class="mb-4 text-2xl tracking-tight font-extrabold lg:text-2xl text-primary-600 dark:text-primary-500">Oops! {{ __('payment.fail') }}</h1>
                    <p class="mb-4 text-3xl tracking-tight font-bold text-red-500 md:text-4xl dark:text-white">{{ __('payment.reason') }}: {{ $error }}</p>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>



<x-guest-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-sm text-center">
                <h1 class="mb-4 text-7xl tracking-tight font-extrabold lg:text-9xl text-blue-500 dark:text-primary-500">Oops!</h1>
                <p class="mb-4 text-3xl tracking-tight font-bold text-gray-900 md:text-4xl dark:text-white">Something went wrong.</p>
                <p class="mb-4 text-lg font-light text-gray-500 dark:text-gray-400">We're on it and will have it fixed soon. Please try again later!</p>
                <a href="{{ route('pages.home') }}"
                   class="inline-flex text-white bg-blue-500 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-primary-900 my-4">Back to Homepage</a>
            </div>
        </div>
    </section>
</x-guest-layout>
