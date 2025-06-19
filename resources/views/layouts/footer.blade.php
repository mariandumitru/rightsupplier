@php
    // This block is just for context and is not part of the footer itself.
    use App\Models\Company;
    use App\Models\Country;
    use Illuminate\Support\Facades\Auth;
@endphp

<footer class="bg-gray-50 dark:bg-gray-900">
    <div class="mx-auto w-full max-w-screen-2xl p-8 lg:p-12">
        <div class="grid grid-cols-1 gap-12 md:grid-cols-12 lg:gap-16">
            <!-- Branding & Newsletter Section -->
            <div class="md:col-span-12 lg:col-span-4">
                <a href="{{ route('pages.home') }}" class="flex items-center mb-6">
                    <img src="{{ url('images/logo.png') }}" class="h-8 me-3" alt="RightSupplier Logo" />
                    <span
                            class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">RightSupplier</span>
                </a>
                <p class="text-gray-600 dark:text-gray-400 mb-6">{{ __('footer.headline') }}</p>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">{{ __('newsletter.stay_up_to_date') }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">{{ __('newsletter.get_latest_news') }}</p>
                <form action="{{ route('store.newsletter.subscriber') }}" method="POST">
                    @csrf
                    <div class="flex items-center gap-2">
                        <input type="email" name="email" placeholder="{{ __('newsletter.enter_your_email') }}"
                               class="w-full px-4 py-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                        <button type="submit"
                                class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Subscribe
                        </button>
                    </div>
                </form>
            </div>

            <!-- Links Grid -->
            <div class="grid grid-cols-2 gap-8 md:col-span-12 lg:col-span-8 lg:grid-cols-4">
                <div>
                    <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">{{ __('footer.company') }}</h2>
                    <ul class="text-gray-500 dark:text-gray-400 font-medium space-y-4">
                        <li><a href="{{ route('about') }}" class="hover:underline">{{ __('footer.about') }}</a></li>
                        <li><a href="https://blog.rightsupplier.eu/" target="_blank"
                               class="hover:underline">{{ __('footer.blog') }}</a></li>
                        <li><a href="{{ route('categories.index') }}"
                               class="hover:underline">{{ __('categories.nav_title') }}</a></li>
                        <li>
                            <p class="cursor-not-allowed text-gray-400 dark:text-gray-500">{{ __('footer.careers') }}</p>
                        </li>
                    </ul>
                </div>
                <div>
                    <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">{{ __('footer.help_center') }}</h2>
                    <ul class="text-gray-500 dark:text-gray-400 font-medium space-y-4">
                        <li><a href="{{ route('contact') }}" class="hover:underline">{{ __('footer.contact') }}</a></li>
                        <li><a href="{{ route('how_it_works.sellers') }}" class="hover:underline"
                               target="_blank">{{ __('footer.how_it_works_suppliers') }}</a></li>
                        <li><a href="{{ route('how_it_works.buyers') }}" class="hover:underline"
                               target="_blank">{{ __('footer.how_it_works_owners') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">{{ __('footer.legal') }}</h2>
                    <ul class="text-gray-500 dark:text-gray-400 font-medium space-y-4">
                        <li><a href="{{ route('terms.conditions') }}"
                               class="hover:underline">{{ __('footer.terms_conditions') }}</a></li>
                        <li><a href="{{ route('privacy') }}"
                               class="hover:underline">{{ __('footer.privacy_policy') }}</a></li>
                        <li><a href="{{ route('cookie') }}" class="hover:underline">{{ __('footer.cookie_policy') }}</a>
                        </li>
                        <li><a href="{{ route('general.policies') }}"
                               class="hover:underline">{{ __('footer.general_policies') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Connect</h2>
                    <ul class="text-gray-500 dark:text-gray-400 font-medium space-y-4">
                        <li>
                            <a href="https://www.facebook.com/profile.php?id=61565143203769" target="_blank"
                               class="inline-flex items-center hover:underline">
                                <svg class="w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                     fill="currentColor" viewBox="0 0 8 19">
                                    <path fill-rule="evenodd"
                                          d="M6.135 3H8V0H6.135a4.147 4.147 0 0 0-4.142 4.142V6H0v3h2v9.938h3V9h2.021l.592-3H5V3.591A.6.6 0 0 1 5.592 3h.543Z"
                                          clip-rule="evenodd" />
                                </svg>
                                Facebook
                            </a>
                        </li>
                        <li>
                            <a href="https://www.linkedin.com/company/rightsupplier" target="_blank"
                               class="inline-flex items-center hover:underline">
                                <svg class="w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                     fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M10 .25A9.75 9.75 0 1 0 19.75 10 9.76 9.76 0 0 0 10 .25ZM7.5 15H5V7.5h2.5V15ZM6.25 6.5A1.25 1.25 0 1 1 7.5 5.25 1.25 1.25 0 0 1 6.25 6.5ZM15 15h-2.5v-4.17c0-1-1.12-1.83-2.5-1.83S7.5 9.83 7.5 10.83V15H5V7.5h2.5v1.09c.44-.79 1.5-1.34 2.5-1.34 2.76 0 5 1.93 5 4.5v4.25Z"
                                          clip-rule="evenodd" />
                                </svg>
                                LinkedIn
                            </a>
                        </li>
                        <li class="inline-flex items-center text-gray-400 dark:text-gray-500 cursor-not-allowed">
                            <svg class="w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                 fill="currentColor" viewBox="0 0 20 17">
                                <path fill-rule="evenodd"
                                      d="M20 1.892a8.178 8.178 0 0 1-2.355.635 4.074 4.074 0 0 0 1.8-2.235 8.344 8.344 0 0 1-2.605.98A4.134 4.134 0 0 0 13.85 0a4.068 4.068 0 0 0-4.1 4.038 4 4 0 0 0 .105.919A11.705 11.705 0 0 1 1.4.734a4.006 4.006 0 0 0 1.268 5.392 4.165 4.165 0 0 1-1.859-.5v.05A4.057 4.057 0 0 0 4.1 9.635a4.19 4.19 0 0 1-1.856.07 4.108 4.108 0 0 0 3.831 2.807A8.36 8.36 0 0 1 0 14.184 11.732 11.732 0 0 0 6.291 16 11.502 11.502 0 0 0 17.964 4.5c0-.177 0-.355-.012-.53A8.348 8.348 0 0 0 20 1.892Z"
                                      clip-rule="evenodd" />
                            </svg>
                            Twitter
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <hr class="my-6 border-gray-200 sm:mx-auto dark:border-gray-700 lg:my-8" />

        <div class="text-center">
            <span class="text-sm text-gray-500 dark:text-gray-400">© {{ date('Y') }} <a href="{{ route('pages.home') }}"
                                                                                        class="hover:underline">RightSupplier™</a>. All Rights Reserved.</span>
        </div>
    </div>
</footer>
