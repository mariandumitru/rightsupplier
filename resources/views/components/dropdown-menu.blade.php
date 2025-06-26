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
                    class="font-semibold text-blue-600 dark:text-gray-300">{{ $initials }}</span>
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
