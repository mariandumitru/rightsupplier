@php
    use App\Models\Company;
    use App\Models\Country;
    use Illuminate\Support\Facades\Auth;

    // Consolidate user-related checks
    $user = Auth::user();
    $authenticated = Auth::check();
    $isAdmin = $authenticated && $user->isAdmin();
    $hasCompany = $authenticated && $user->company instanceof Company;
    $showSearchBar = $authenticated && $hasCompany;

    if ($authenticated) {
        $initials = mb_substr($user->first_name, 0, 1) . mb_substr($user->last_name, 0, 1);
        $profilePictureUrl = $user->getMedia('profile_pictures')->isNotEmpty() ? $user->getFirstMediaUrl('profile_pictures') : null;
    }

    // Language switcher logic
    $codeToFlagMap = [
        'en' => Country::where('iso2', 'GB')->first()->emoji ?? '🇬🇧',
        'ro' => Country::where('iso2', 'RO')->first()->emoji ?? '🇷🇴',
    ];
    $sessionLanguage = session('language', request()->getPreferredLanguage(['en', 'ro']));
@endphp

<nav
    class="sticky top-0 z-50 bg-white/80 dark:bg-gray-900/80 border-b border-gray-200 dark:border-gray-800 shadow-md backdrop-blur-xl">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-4 py-2 md:py-4">
        <!-- Logo -->
        <a href="{{ $isAdmin ? route('admin.index') : ($authenticated ? route('pages.dashboard') : route('pages.home')) }}"
           class="flex items-center space-x-5 rtl:space-x-reverse">
            <img src="{{ url('images/logo.png') }}"
                 class="h-10 md:h-12 w-auto max-w-[170px] min-w-[56px] object-contain transition-all duration-200"
                 style="aspect-ratio: 5/2;"
                 alt="RightSupplier Logo" />
        </a>

        <!-- Main Menu (Desktop) -->
        <div class="hidden md:flex items-center space-x-2 lg:space-x-6">
            <ul class="flex items-center gap-2 lg:gap-4 font-medium">
                <li>
                    <a href="{{ route('categories.index') }}"
                       class="px-2 py-2 rounded-full text-gray-900 dark:text-white hover:bg-blue-50 dark:hover:bg-blue-900/40 hover:text-blue-700 dark:hover:text-blue-400 transition-all duration-150 font-semibold tracking-wide">
                        {{ __('nav.categories') }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('pages.credits') }}"
                       class="px-2 py-2 rounded-full text-gray-900 dark:text-white hover:bg-blue-50 dark:hover:bg-blue-900/40 hover:text-blue-700 dark:hover:text-blue-400 transition-all duration-150 font-semibold tracking-wide">
                        {{ __('nav.buy_credits') }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('pricing') }}"
                       class="px-2 py-2 rounded-full text-gray-900 dark:text-white hover:bg-blue-50 dark:hover:bg-blue-900/40 hover:text-blue-700 dark:hover:text-blue-400 transition-all duration-150 font-semibold tracking-wide">
                        {{ __('nav.lead_cost') }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('how_it_works.buyers') }}"
                       class="px-2 py-2 rounded-full text-gray-900 dark:text-white hover:bg-blue-50 dark:hover:bg-blue-900/40 hover:text-blue-700 dark:hover:text-blue-400 transition-all duration-150 font-semibold tracking-wide">
                        {{ __('nav.how_it_works') }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                       class="px-2 py-2 rounded-full text-gray-900 dark:text-white hover:bg-blue-50 dark:hover:bg-blue-900/40 hover:text-blue-700 dark:hover:text-blue-400 transition-all duration-150 font-semibold tracking-wide">
                        {{ __('nav.contact') }}
                    </a>
                </li>
            </ul>
        </div>

        <!-- Actions/User (desktop & mobile) -->
        <div class="flex items-center gap-2 md:gap-4">
            @if($authenticated)
                @if($showSearchBar)
                    <form action="{{ route('search.global') }}" method="POST" class="relative hidden lg:block">
                        @csrf
                        <div class="absolute inset-y-0 start-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                            </svg>
                            <span class="sr-only">Search icon</span>
                        </div>
                        <input type="text" name="keyword"
                               class="block w-full min-w-[220px] p-2 pl-10 text-sm text-gray-900 border border-gray-200 rounded-full bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                               placeholder="{{ __('messages.search') }}...">
                    </form>
                @endif

                <livewire:notification-icon />

                <button type="button"
                        class="flex text-sm bg-blue-50 dark:bg-gray-800 rounded-full focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900 transition-all duration-150 border border-transparent hover:border-blue-300 dark:hover:border-blue-700"
                        id="user-menu-button" aria-expanded="false" data-dropdown-toggle="user-dropdown"
                        data-dropdown-placement="bottom">
                    <span class="sr-only">Open user menu</span>
                    @if($profilePictureUrl)
                        <img class="w-10 h-10 rounded-full object-cover" src="{{ $profilePictureUrl }}"
                             alt="user photo">
                    @else
                        <div
                            class="relative inline-flex items-center justify-center w-10 h-10 overflow-hidden bg-blue-200 rounded-full dark:bg-gray-700">
                            <span
                                class="font-semibold text-blue-700 dark:text-gray-300 text-lg">{{ strtoupper($initials) }}</span>
                        </div>
                    @endif
                </button>
            @else
                <!-- Desktop Language Switcher -->
                <form action="{{ route('language.switch') }}" method="POST" class="hidden sm:block">
                    @csrf
                    <select name="language" onchange="this.form.submit()"
                            class="bg-transparent border-0 text-gray-500 dark:text-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2.5">
                        @foreach($codeToFlagMap as $code => $flag)
                            <option value="{{ $code }}" {{ $sessionLanguage === $code ? 'selected' : '' }}>
                                {{ $flag . ' ' . strtoupper($code) }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <!-- Desktop Auth -->
                <a href="{{ route('login') }}"
                   class="hidden sm:block text-gray-800 dark:text-white font-semibold px-5 py-2 rounded-full hover:bg-blue-50 dark:hover:bg-blue-900/50 transition-all duration-150">
                    {{ __('auth.login') }}
                </a>
                <a href="{{ route('register') }}"
                   class="hidden sm:block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-full shadow-xl transition-all duration-200 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800">
                    {{ __('auth.register') }}
                </a>
            @endif

            <!-- Hamburger (Mobile) -->
            <button data-collapse-toggle="navbar-menu" type="button"
                    class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-full md:hidden hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:focus:ring-gray-600 transition-all duration-150"
                    aria-controls="navbar-menu" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-6 h-6" aria-hidden="true" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 8h16M4 16h16" />
                </svg>
            </button>

                <!-- MOBILE: Auth Buttons, always visible on mobile, clean, modern -->
                @if(!$authenticated)
                    <div class="flex items-center gap-1 sm:hidden ml-2">
                        <a href="{{ route('login') }}"
                           class="text-gray-800 dark:text-white font-semibold text-sm px-4 py-2 rounded-full hover:bg-blue-50 dark:hover:bg-blue-900/50 transition-all duration-150 whitespace-nowrap">
                            {{ __('auth.login') }}
                        </a>
                        <a href="{{ route('register') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-4 py-2 rounded-full shadow transition-all duration-200 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800 whitespace-nowrap">
                            {{ __('auth.register') }}
                        </a>
                    </div>
                @endif

        </div>

        <!-- Dropdown menu -->
        <div
            class="z-50 hidden my-4 text-base list-none bg-white/95 dark:bg-gray-800/95 divide-y divide-gray-100 rounded-2xl shadow-lg dark:divide-gray-700"
            id="user-dropdown">
            @if($authenticated)
                <div class="px-4 py-3">
                    <span
                        class="block text-sm text-gray-900 dark:text-white font-bold">{{ $user->getFullName() }}</span>
                    <span class="block text-sm text-gray-500 truncate dark:text-gray-400">{{ $user->email }}</span>
                </div>
                <ul class="py-2" aria-labelledby="user-menu-button">
                    <li>
                        <a href="{{ $isAdmin ? route('admin.index') : route('pages.dashboard') }}"
                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 dark:hover:bg-blue-900/40 dark:text-gray-200 dark:hover:text-white rounded-xl transition-all duration-150">
                            {{ __('dashboard.my_account') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('settings.index') }}"
                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 dark:hover:bg-blue-900/40 dark:text-gray-200 dark:hover:text-white rounded-xl transition-all duration-150">
                            {{ __('menu.settings') }}
                        </a>
                    </li>
                </ul>
                <div class="py-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 dark:hover:bg-blue-900/40 dark:text-gray-200 dark:hover:text-white rounded-xl transition-all duration-150">
                            {{ __('Log Out') }}
                        </a>
                    </form>
                </div>
            @endif
        </div>
    </div>
    <!-- Mobile Menu -->
    <div class="md:hidden" id="navbar-menu">
        <ul class="flex flex-col gap-1 font-medium p-4 mt-2 border border-gray-200 dark:border-gray-700 bg-white/95 dark:bg-gray-900/90 rounded-2xl shadow-xl">
            <li>
                <a href="{{ route('categories.index') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/40 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-150">{{ __('nav.categories') }}</a>
            </li>
            <li>
                <a href="{{ route('pages.credits') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/40 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-150">{{ __('nav.buy_credits') }}</a>
            </li>
            <li>
                <a href="{{ route('pricing') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/40 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-150">{{ __('nav.lead_cost') }}</a>
            </li>
            <li>
                <a href="{{ route('how_it_works.buyers') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/40 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-150">{{ __('nav.how_it_works') }}</a>
            </li>
            <li>
                <a href="{{ route('contact') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/40 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-150">{{ __('nav.contact') }}</a>
            </li>
        </ul>
    </div>
</nav>
