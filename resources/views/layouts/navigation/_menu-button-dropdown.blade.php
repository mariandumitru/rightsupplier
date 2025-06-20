@php
    use Illuminate\Support\Facades\Auth;
    if(Auth::check()) {
        $user     = Auth::user();
        $companyName = $user->company ? $user->company->name : '';
        $availableCredit = $user->company ? $user->company->credits : 0;
    }
@endphp

<div
    class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-lg shadow dark:bg-gray-700 dark:divide-gray-600"
    id="user-dropdown">
    @if(Auth::check())
        <div class="px-4 py-3">
            <span class="block text-sm font-bold text-gray-900 dark:text-white">{{ $user->getFullName() }}</span>
        </div>
    @endif

    @if(Auth::check())
        @include('layouts.navigation._auth-menu')
    @else
        @include('layouts.navigation._guest-menu')
    @endif
</div>
