@php
    $isClient = request()->routeIs('how_it_works.buyers');
@endphp

<div class="flex justify-center mt-8">
    <div class="inline-flex items-center bg-gray-200 dark:bg-gray-700 rounded-xl p-1">
        <a href="{{ route('how_it_works.buyers') }}"
           class="px-5 py-2 text-sm font-semibold rounded-lg transition-colors duration-200
                  {{ $isClient ? 'bg-white text-blue-600 shadow' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
            {{ __('common.for_clients') }}
        </a>
        <a href="{{ route('how_it_works.sellers') }}"
           class="px-5 py-2 text-sm font-semibold rounded-lg transition-colors duration-200
                  {{ !$isClient ? 'bg-white text-blue-600 shadow' : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white' }}">
            {{ __('common.for_suppliers') }}
        </a>
    </div>
</div>
