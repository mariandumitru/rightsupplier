@if($isAdmin)
    <a href="{{ route('pages.dashboard') }}" class="flex items-center">
        <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png"
             class="w-48 h-48 md:w-72 md:h-72"
             alt="RightSupplier Logo"
        />
    </a>
@else
    <a href="{{ route('pages.home') }}" class="flex items-center">
        <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png"
             class="w-48 h-48 md:w-72 md:h-72"
             alt="RightSupplier Logo"
        />
    </a>
@endif
