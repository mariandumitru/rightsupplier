@if(\Illuminate\Support\Facades\Auth::check())
    @if(\Illuminate\Support\Facades\Auth::user()->isAdmin())
        <a href="{{ route('admin.index') }}" class="flex items-center">
            <img src="{{ url('images/logo.png') }}"
                 class="w-28 md:w-44 h-auto m-2"
                 alt="RightSupplier Logo"
            />
        </a>
    @else
        <a href="{{ route('pages.dashboard') }}" class="flex items-center">
            <img src="{{ url('images/logo.png') }}"
                 class="w-28 md:w-44 h-auto m-2"
                 alt="RightSupplier Logo"
            />
        </a>
    @endif
@else
    <a href="{{ route('pages.home') }}" class="flex items-center">
        <img src="{{ url('images/logo.png') }}"
             class="w-28 md:w-44 h-auto m-2"
             alt="RightSupplier Logo"
        />
    </a>
@endif
