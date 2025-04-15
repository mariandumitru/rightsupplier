@if(\Illuminate\Support\Facades\Auth::check())
    @if(\Illuminate\Support\Facades\Auth::user()->isAdmin())
        <a href="{{ route('admin.index') }}" class="flex items-center">
            <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png"
                 class="w-28 h-28 rounded-full m-2"
                 alt="RightSupplier Logo"
            />
        </a>
    @else
        <a href="{{ route('pages.dashboard') }}" class="flex items-center">
            <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png"
                 class="w-28 h-28 rounded-full m-2"
                 alt="RightSupplier Logo"
            />
        </a>
    @endif
@else
    <a href="{{ route('pages.home') }}" class="flex items-center">
        <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png"
             class="w-28 h-28 rounded-full m-2"
             alt="RightSupplier Logo"
        />
    </a>
@endif
