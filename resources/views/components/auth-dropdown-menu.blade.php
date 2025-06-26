<div class="px-4 flex items-center">
    <div>
        @if($profilePictureUrl)
            <img class="w-10 h-10 rounded-full object-cover" src="{{ $profilePictureUrl }}"
                 alt="user photo">
        @else
            <div
                class="relative inline-flex items-center justify-center w-10 h-10 overflow-hidden bg-blue-100 rounded-full dark:bg-gray-600">
                <span
                    class="font-semibold text-blue-600 dark:text-gray-300">{{ $initials }}</span>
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
