@php use Illuminate\Support\Facades\Auth; @endphp
<nav class="bg-white border-gray-200 dark:bg-gray-900">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto">
        @include('layouts.logo')

        @if(!Auth::check())
            <div class="items-center justify-between md:order-1">
                @include('components.language-switcher')
            </div>
        @endif

        @auth
            <livewire:notification-icon />
        @endauth

        @include('layouts.navigation._account_icon')

        @include('layouts.navigation._menu_links')

{{--        @include('users.forms.upload_profile_image_modal')--}}

{{--        @include('companies.forms.upload_logo_modal')--}}
    </div>
    <div class="w-4/5 md:w-1/4 items-center mx-auto">
        @if(Auth::check())
            @include('search.search-bar')
        @endif
    </div>
</nav>
