<div class="flex items-center">
    <a href="{{ $isAdmin ? route('admin.index') : ($authenticated ? route('pages.dashboard') : route('pages.home')) }}"
       class="flex-shrink-0">
        <img src="{{ url('images/logo_2.png') }}" class="h-10 md:h-16 w-auto" alt="RightSupplier Logo" />
    </a>
    <div class="hidden md:block ml-40">
        <div class="ml-10 flex items-baseline space-x-4">
            @foreach($links as $route => $label)
                <a href="{{ route($route) }}"
                   class="@if(request()->routeIs($route)) text-indigo-600 dark:text-blue-400 font-bold @else text-gray-500 hover:text-gray-700 dark:hover:text-white @endif px-3 py-2 rounded-md font-bold">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
</div>
