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

<nav class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 sticky top-0 z-50">
    <div class="max-w-screen-2xl flex flex-wrap items-center justify-between mx-auto p-4">
        <!-- Logo -->
        <a href="{{ $isAdmin ? route('admin.index') : ($authenticated ? route('pages.dashboard') : route('pages.home')) }}"
           class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="{{ url('images/logo.png') }}" class="h-10 md:h-12" alt="RightSupplier Logo" />
        </a>

        <!-- Main Menu (Desktop) -->
        <div class="items-center justify-center hidden w-full md:flex md:w-auto md:order-1" id="navbar-menu">
            <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 md:bg-white dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
                <li>
                    <a href="{{ route('categories.index') }}"
                       class="block py-2 px-3 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700">{{ __('nav.categories') }}</a>
                </li>
                <!-- ✅ ADDED BACK: "Buy Credits" link -->
                <li>
                    <a href="{{ route('pages.credits') }}"
                       class="block py-2 px-3 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700">{{ __('nav.buy_credits') }}</a>
                </li>
                <li>
                    <a href="{{ route('pricing') }}"
                       class="block py-2 px-3 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700">{{ __('nav.lead_cost') }}</a>
                </li>
                <li>
                    <a href="{{ route('how_it_works.buyers') }}"
                       class="block py-2 px-3 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700">{{ __('nav.how_it_works') }}</a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                       class="block py-2 px-3 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700">{{ __('nav.contact') }}</a>
                </li>
            </ul>
        </div>

        <!-- Action Buttons & User Menu -->
        <div class="flex items-center md:order-2 space-x-2 md:space-x-4 rtl:space-x-reverse">
            @if($authenticated)
                <!-- Authenticated User Actions -->
                @if($showSearchBar)
                    <form action="{{ route('search.global') }}" method="POST" class="relative hidden md:block">
                        @csrf
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                            </svg>
                            <span class="sr-only">Search icon</span>
                        </div>
                        <input type="text" name="keyword"
                               class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                               placeholder="{{ __('messages.search') }}...">
                    </form>
                @endif

                <livewire:notification-icon />

                <button type="button"
                        class="flex text-sm bg-gray-100 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600"
                        id="user-menu-button" aria-expanded="false" data-dropdown-toggle="user-dropdown"
                        data-dropdown-placement="bottom">
                    <span class="sr-only">Open user menu</span>
                    @if($profilePictureUrl)
                        <img class="w-9 h-9 rounded-full object-cover" src="{{ $profilePictureUrl }}" alt="user photo">
                    @else
                        <div
                            class="relative inline-flex items-center justify-center w-9 h-9 overflow-hidden bg-blue-100 rounded-full dark:bg-gray-600">
                            <span
                                class="font-semibold text-blue-600 dark:text-gray-300">{{ strtoupper($initials) }}</span>
                        </div>
                    @endif
                </button>
            @else
                <!-- Guest Actions -->
                <form action="{{ route('language.switch') }}" method="POST" class="hidden sm:block">
                    @csrf
                    <select name="language" onchange="this.form.submit()"
                            class="bg-transparent border-0 text-gray-500 dark:text-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-900">
                        @foreach($codeToFlagMap as $code => $flag)
                            <option value="{{ $code }}" {{ $sessionLanguage === $code ? 'selected' : '' }}>
                                {{ $flag . ' ' . strtoupper($code) }}
                            </option>
                        @endforeach
                    </select>
                </form>
            <div class="flex">
                <a href="{{ route('login') }}"
                   class="text-gray-800 dark:text-white hover:bg-gray-50 focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-4 py-2 dark:hover:bg-gray-700 focus:outline-none dark:focus:ring-gray-800">{{ __('auth.login') }}</a>
                <a href="{{ route('register') }}"
                   class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">{{ __('auth.register') }}</a>
            </div>
            @endif

            <!-- Hamburger Menu Button -->
            <button data-collapse-toggle="navbar-menu" type="button"
                    class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                    aria-controls="navbar-menu" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
        </div>

        <!-- Dropdown menu -->
        <div
            class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-lg shadow dark:bg-gray-700 dark:divide-gray-600"
            id="user-dropdown">
            @if($authenticated)
                <div class="px-4 py-3">
                    <span class="block text-sm text-gray-900 dark:text-white">{{ $user->getFullName() }}</span>
                    <span class="block text-sm text-gray-500 truncate dark:text-gray-400">{{ $user->email }}</span>
                </div>
                <ul class="py-2" aria-labelledby="user-menu-button">
                    <li>
                        <a href="{{ $isAdmin ? route('admin.index') : route('pages.dashboard') }}"
                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">
                            <svg class="w-4 h-4 me-2 text-gray-500" aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M3 12v3m0 0h3m-3 0L6 12M3 6v3m0 0h3m-3 0L6 6m12 6v3m0 0h-3m3 0l-3-3m3 6V6m0 0h-3m3 0l-3 3" />
                            </svg>
                            {{ __('dashboard.my_account') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('settings.index') }}"
                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">
                            <svg class="w-4 h-4 me-2 text-gray-500" aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M7.75 4H19M7.75 4a2.25 2.25 0 0 1-4.5 0m4.5 0a2.25 2.25 0 0 0-4.5 0M1 4h2.25m13.5 6H19m-2.25 0a2.25 2.25 0 0 1-4.5 0m4.5 0a2.25 2.25 0 0 0-4.5 0M1 10h11.25m-4.5 6H19M7.75 16a2.25 2.25 0 0 1-4.5 0m4.5 0a2.25 2.25 0 0 0-4.5 0M1 16h2.25" />
                            </svg>
                            {{ __('menu.settings') }}
                        </a>
                    </li>
                </ul>
                <div class="py-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">
                            <svg class="w-4 h-4 me-2 text-gray-500" aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M4 8h11m0 0-4-4m4 4-4 4m-5-4v3a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h1a3 3 0 0 1 3 3v1Z" />
                            </svg>
                            {{ __('Log Out') }}
                        </a>
                    </form>
                </div>
            @endif
        </div>
    </div>
</nav>
