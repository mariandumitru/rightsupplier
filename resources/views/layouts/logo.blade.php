@if($isAdmin)
    <a href="{{ route('pages.dashboard') }}" class="flex items-center">
        <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png"
             class="w-24 h-24 md:w-60 md:h-60"
             alt="RightSupplier Logo"
        />
    </a>
@else
    <a href="{{ route('pages.home') }}" class="flex items-center">
        <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png"
             class="w-24 h-24 md:w-60 md:h-60"
             alt="RightSupplier Logo"
        />
    </a>
@endif
