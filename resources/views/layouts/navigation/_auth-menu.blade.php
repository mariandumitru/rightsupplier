<ul class="py-2" aria-labelledby="user-menu-button">
    <li>
        <a href="{{ \Illuminate\Support\Facades\Auth::user()->isAdmin() ? route('admin.index') : route('pages.dashboard') }}"
           class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-400  dark:text-gray-200 hover:text-white">
            {{ __('dashboard.my_account') }}
        </a>
    </li>
    <li>
        <a href="{{ route('settings.index') }}"
           class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-400  dark:text-gray-200 hover:text-white">
            {{ __('menu.settings') }}
        </a>
    </li>
    <li><hr class="font-semibold" /></li>
    <li>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                {{ __('Log Out') }}
            </x-dropdown-link>
        </form>
    </li>
    <li>
        @include('users.forms.toggle_role')
    </li>
</ul>
