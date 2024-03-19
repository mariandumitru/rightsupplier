<x-guest-layout>
    @include('pages.home._hero')

    <div class="px-4 mx-auto max-w-screen-xl">
        <section class="bg-white dark:bg-gray-900">
            <div class="px-4 mx-auto max-w-screen-xl">
                <div class="grid grid-cols-2 md:grid-cols-2 gap-2 md:gap-8">
                    @include('pages.home._suppliers_advantages')
                    @include('pages.home._buyers_advantages')
                </div>
            </div>
        </section>

        <section class="py-16 bg-blue-600 text-white rounded-lg mt-10">
            <div class="container mx-auto text-center">
                <h2 class="text-3xl font-bold mb-10">{{__('messages.transform_horeca_business')}}?</h2>
                <p class="text-xl mb-8">{{ __('messages.join_our_platform') }}</p>
                @if(\Illuminate\Support\Facades\Auth::check())
                    <a href="{{ route('pages.dashboard') }}"
                       class="bg-white hover:bg-gray-200 text-blue-600 font-bold py-2 px-4 rounded-full">
                        {{ __('messages.go_to_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="bg-white hover:bg-gray-200 text-blue-600 font-bold py-2 px-4 rounded-full">
                        {{ __('messages.get_started') }}
                    </a>
                @endif
            </div>
        </section>
    </div>
</x-guest-layout>
