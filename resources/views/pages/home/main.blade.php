<x-guest-layout
    :metaTitle="$metaTitle"
    :metaDescription="$metaDescription"
    :metaKeywords="$metaKeywords"
>
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">

        <!-- Hero Carousel Section -->
        <section class="relative md:h-96">
            <div x-data="{ slide: 0, slides: 3, interval: 5000 }"
                 x-init="setInterval(() => slide = (slide + 1) % slides, interval)"
                 class="relative h-full">
                <div x-show="slide === 0" class="absolute w-full h-full bg-cover bg-center"
                     style="background-image: url('https://t4.ftcdn.net/jpg/04/88/18/13/240_F_488181320_BEwfft7Sqj1z0PS103Yd3nOex7HgQrE9.jpg');"></div>
                <div x-show="slide === 1" class="absolute w-full h-full bg-cover bg-center"
                     style="background-image: url('https://t4.ftcdn.net/jpg/00/82/18/35/240_F_82183529_6K56lrJflxV6mw5Y26Lju8f1ry72I6dE.jpg');"></div>
                <div x-show="slide === 2" class="absolute w-full h-full bg-cover bg-center"
                     style="background-image: url('https://t4.ftcdn.net/jpg/04/60/08/95/240_F_460089564_PvQe4Z8cLJTQzpHbYrlFOH0zsUr0r6ZO.jpg');"></div>
                <div class="absolute inset-0 bg-black opacity-50"></div>
                <div class="relative z-10 text-white text-center p-10">
                    <h1 class="md:text-6xl font-bold mb-6">{{ __('messages.rightsupplier_connects') }}</h1>
                    <p class="md:text-xl mb-8">{{ __('messages.list_demands') }}</p>
                    <p class="md:text-xl mb-8">{{ __('messages.discover_suppliers') }}</p>

                    @if(\Illuminate\Support\Facades\Auth::check())
                        <a href="{{ route('pages.dashboard') }}"
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full">
                            {{ __('messages.go_to_dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full">
                            {{ __('messages.get_started') }}
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto text-center">
                <h2 class="md:text-3xl font-bold mb-10">{{ __('messages.why_choose_platform') }}?</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="p-6">
                        <img
                            src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/homepage/buyers.webp"
                            alt="Feature 1" class="mb-6">
                        <h3 class="text-xl font-bold mb-4 text-left ml-4">{{ __('messages.hospitality_owners') }}</h3>
                        <ul role="list" class="mt-8 leading-6 text-gray-600">
                            <li class="flex gap-x-3 py-2 text-left">
                                <svg class="h-6 w-5 flex-none text-indigo-600" viewBox="0 0 20 20" fill="currentColor"
                                     aria-hidden="true">
                                    <path fill-rule="evenodd"
                                          d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                          clip-rule="evenodd" />
                                </svg>
                                {{ __('messages.save_time') }}
                            </li>
                            <li class="flex gap-x-3 py-2 text-left">
                                <svg class="h-6 w-5 flex-none text-indigo-600" viewBox="0 0 20 20" fill="currentColor"
                                     aria-hidden="true">
                                    <path fill-rule="evenodd"
                                          d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                          clip-rule="evenodd" />
                                </svg>
                                {{ __('messages.details_remain_private') }}
                            </li>
                        </ul>

                    </div>
                    <div class="p-6">
                        <img
                            src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/homepage/homepage_supply.webp"
                            alt="Feature 3" class="mb-6"
                        >
                        <h3 class="text-xl font-bold mb-4 text-left ml-4">{{ __('messages.suppliers') }}</h3>
                        <ul role="list" class="mt-8 leading-6 text-gray-600">
                            <li class="flex gap-x-3 py-2 text-left">
                                <svg class="h-6 w-5 flex-none text-indigo-600" viewBox="0 0 20 20" fill="currentColor"
                                     aria-hidden="true">
                                    <path fill-rule="evenodd"
                                          d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                          clip-rule="evenodd" />
                                </svg>
                                {{ __('messages.access_to_leads') }}
                            </li>
                            <li class="flex gap-x-3 py-2 text-left">
                                <svg class="h-6 w-5 flex-none text-indigo-600" viewBox="0 0 20 20" fill="currentColor"
                                     aria-hidden="true">
                                    <path fill-rule="evenodd"
                                          d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                          clip-rule="evenodd" />
                                </svg>
                                {{ __('messages.spend_less_time') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-16 bg-blue-600 text-white">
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
