@php
    // Best practice recommendation: Move this logic to a Blade Component Class or a View Composer.
    use App\Models\Company;
    use App\Models\Country;
    use Illuminate\Support\Facades\Auth;

    // Consolidate user-related checks
    $user = Auth::user();
    $authenticated = Auth::check();
    $isAdmin = $authenticated && $user->isAdmin();
    $hasCompany = $authenticated && $user->company instanceof Company;
    $showSearchBar = $authenticated && $hasCompany;
    $initials = '';
    $profilePictureUrl = null;

    if ($authenticated) {
        $initials = mb_substr($user->first_name, 0, 1) . mb_substr($user->last_name, 0, 1);
        $profilePictureUrl = $user->getMedia('profile_pictures')->isNotEmpty() ? $user->getFirstMediaUrl('profile_pictures') : null;
    }

    // Language switcher logic
    // Note: Querying in the view can be inefficient. Consider caching this result.
    $codeToFlagMap = [
        'en' => Country::where('iso2', 'GB')->first()->emoji ?? '🇬🇧',
        'ro' => Country::where('iso2', 'RO')->first()->emoji ?? '🇷🇴',
    ];
    $sessionLanguage = session('language', request()->getPreferredLanguage(['en', 'ro']));
@endphp

<nav x-data="{ open: false, dropdownOpen: false }"
     class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 sticky top-0 z-50">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <a href="{{ $isAdmin ? route('admin.index') : ($authenticated ? route('pages.dashboard') : route('pages.home')) }}"
                   class="flex-shrink-0">
                    <img src="{{ url('images/logo.png') }}" class="h-10 md:h-12" alt="RightSupplier Logo" />
                </a>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="{{ route('categories.index') }}"
                           class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium">{{ __('nav.categories') }}</a>
                        <a href="{{ route('pages.credits') }}"
                           class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium">{{ __('nav.buy_credits') }}</a>
                        <a href="{{ route('pricing') }}"
                           class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium">{{ __('nav.lead_cost') }}</a>
                        <a href="{{ route('how_it_works.buyers') }}"
                           class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium">{{ __('nav.how_it_works') }}</a>
                        <a href="{{ route('contact') }}"
                           class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white px-3 py-2 rounded-md text-sm font-medium">{{ __('nav.contact') }}</a>
                    </div>
                </div>
            </div>

            <div class="hidden md:flex items-center space-x-4">
                @guest
                    <form action="{{ route('language.switch') }}" method="POST">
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
                    <a href="{{ route('login') }}"
                       class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white">{{ __('auth.login') }}</a>
                    <a href="{{ route('register') }}"
                       class="text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 px-4 py-2 rounded-lg">{{ __('auth.register') }}</a>
                @endguest

                @auth
                    @if($showSearchBar)
                        <form action="{{ route('search.global') }}" method="POST" class="relative">
                            @csrf
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                </svg>
                            </div>
                            <input type="text" name="keyword"
                                   class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                   placeholder="{{ __('messages.search') }}...">
                        </form>
                    @endif

                    <livewire:notification-icon class="mr-1" />

                    <div class="relative">
                        <button @click="dropdownOpen = !dropdownOpen" type="button"
                                class="flex text-sm bg-gray-100 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600">
                            <span class="sr-only">Open user menu</span>
                            @if($profilePictureUrl)
                                <img class="w-9 h-9 rounded-full object-cover" src="{{ $profilePictureUrl }}"
                                     alt="user photo">
                            @else
                                <div
                                    class="relative inline-flex items-center justify-center w-9 h-9 overflow-hidden bg-blue-100 rounded-full dark:bg-gray-600">
                                    <span
                                        class="font-semibold text-blue-600 dark:text-gray-300">{{ strtoupper($initials) }}</span>
                                </div>
                            @endif
                        </button>

                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-transition
                             class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white dark:bg-gray-700 py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                             style="display: none;">
                            <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-600">
                                <span
                                    class="block text-sm text-gray-900 dark:text-white">{{ $user->getFullName() }}</span>
                                <span
                                    class="block text-sm text-gray-500 truncate dark:text-gray-400">{{ $user->email }}</span>
                            </div>
                            <ul class="py-2" aria-labelledby="user-menu-button">
                                <li>
                                    <a href="{{ $isAdmin ? route('admin.index') : route('pages.dashboard') }}"
                                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">{{ __('dashboard.my_account') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('settings.index') }}"
                                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">{{ __('menu.settings') }}</a>
                                </li>
                            </ul>
                            <div class="py-1 border-t border-gray-200 dark:border-gray-600">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">{{ __('Log Out') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endauth
            </div>

            <div class="-mr-2 flex items-center md:hidden">
                @auth
                    <livewire:notification-icon />
                @endauth
                <button @click="open = ! open" type="button"
                        class="bg-white dark:bg-gray-900 inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-100 dark:focus:ring-offset-gray-800 focus:ring-indigo-500"
                        aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg :class="{'hidden': open, 'block': !open }" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg :class="{'hidden': !open, 'block': open }" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-transition class="md:hidden" id="mobile-menu" style="display: none;">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="{{ route('categories.index') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white block px-3 py-2 rounded-md text-base font-medium">{{ __('nav.categories') }}</a>
            <a href="{{ route('pages.credits') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white block px-3 py-2 rounded-md text-base font-medium">{{ __('nav.buy_credits') }}</a>
            <a href="{{ route('pricing') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white block px-3 py-2 rounded-md text-base font-medium">{{ __('nav.lead_cost') }}</a>
            <a href="{{ route('how_it_works.buyers') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white block px-3 py-2 rounded-md text-base font-medium">{{ __('nav.how_it_works') }}</a>
            <a href="{{ route('contact') }}"
               class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white block px-3 py-2 rounded-md text-base font-medium">{{ __('nav.contact') }}</a>
        </div>

        <div class="pt-4 pb-3 border-t border-gray-200 dark:border-gray-700">
            @guest
                <div class="px-2 space-y-2">
                    <a href="{{ route('login') }}"
                       class="block w-full text-left text-base font-medium text-gray-500 hover:text-gray-800 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800 px-3 py-2 rounded-md">{{ __('auth.login') }}</a>
                    <a href="{{ route('register') }}"
                       class="block w-full text-left text-base font-medium text-gray-500 hover:text-gray-800 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800 px-3 py-2 rounded-md">{{ __('auth.register') }}</a>
                    <div class="px-3 pt-2">
                        <form action="{{ route('language.switch') }}" method="POST">
                            @csrf
                            <select name="language" onchange="this.form.submit()"
                                    class="bg-gray-50 dark:bg-gray-800 border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                @foreach($codeToFlagMap as $code => $flag)
                                    <option value="{{ $code }}" {{ $sessionLanguage === $code ? 'selected' : '' }}>
                                        {{ $flag . ' ' . strtoupper($code) }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>
            @endguest

            @auth
                <div class="px-4 flex items-center">
                    <div>
                        @if($profilePictureUrl)
                            <img class="w-10 h-10 rounded-full object-cover" src="{{ $profilePictureUrl }}"
                                 alt="user photo">
                        @else
                            <div
                                class="relative inline-flex items-center justify-center w-10 h-10 overflow-hidden bg-blue-100 rounded-full dark:bg-gray-600">
                                <span
                                    class="font-semibold text-blue-600 dark:text-gray-300">{{ strtoupper($initials) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="ml-3">
                        <p class="text-base font-medium text-gray-800 dark:text-white">{{ $user->getFullName() }}</p>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="mt-3 px-2 space-y-1">
                    <a href="{{ $isAdmin ? route('admin.index') : route('pages.dashboard') }}"
                       class="block px-3 py-2 rounded-md text-base font-medium text-gray-500 dark:text-gray-400 hover:text-white hover:bg-gray-700">{{ __('dashboard.my_account') }}</a>
                    <a href="{{ route('settings.index') }}"
                       class="block px-3 py-2 rounded-md text-base font-medium text-gray-500 dark:text-gray-400 hover:text-white hover:bg-gray-700">{{ __('menu.settings') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left block px-3 py-2 rounded-md text-base font-medium text-gray-500 dark:text-gray-400 hover:text-white hover:bg-gray-700">{{ __('Log Out') }}</button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>
