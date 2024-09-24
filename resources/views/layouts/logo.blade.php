@if($isAdmin)
    <a href="{{ route('pages.dashboard') }}" class="flex items-center">
        <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png" width="300" height="300"
             alt="RightSupplier Logo" />
    </a>
@else
    <a href="{{ route('pages.home') }}" class="flex items-center">
        <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png" width="300" height="300"
             alt="RightSupplier Logo" />
    </a>
@endif
