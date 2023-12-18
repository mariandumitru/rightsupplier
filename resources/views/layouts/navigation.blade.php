<nav class="bg-white border-gray-200 dark:bg-gray-900">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-200">
        @include('components.logo')
        @include('search.search-bar')
        @include('components.user-menu')
        @include('components.navigation-list')
    </div>
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-200">
        @include('components.language-switcher')
    </div>
</nav>
