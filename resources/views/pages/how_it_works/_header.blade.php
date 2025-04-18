@php
    $isClient = request()->routeIs('how_it_works.buyers');
@endphp

<div class="flex justify-center items-center gap-4 py-4 text-lg font-semibold">
    <a href="{{ route('how_it_works.buyers') }}"
       class="flex items-center gap-1 px-3 py-1 rounded-lg transition
              {{ $isClient ? 'bg-blue-600 text-white' : 'text-gray-700 hover:text-blue-700 dark:text-gray-300 dark:hover:text-white' }}">
        {{ __('common.for_clients') }}
    </a>
    |
    <a href="{{ route('how_it_works.sellers') }}"
       class="flex items-center gap-1 px-3 py-1 rounded-full transition
              {{ !$isClient ? 'bg-blue-600 text-white' : 'text-gray-700 hover:text-blue-700 dark:text-gray-300 dark:hover:text-white' }}">
        {{ __('common.for_suppliers') }}
    </a>
</div>
