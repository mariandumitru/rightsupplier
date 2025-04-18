@php
    $isLocked = request()->routeIs('leads.locked.index');
@endphp

<div class="flex justify-center items-center gap-4 py-4 bg-gray-100 dark:bg-gray-800 text-sm font-semibold">
    <a href="{{ route('leads.locked.index') }}"
       class="flex items-center gap-1 px-3 py-1 rounded-full transition
              {{ $isLocked ? 'bg-blue-600 text-white' : 'text-gray-700 hover:text-blue-700 dark:text-gray-300 dark:hover:text-white' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 11c.667 0 2 .4 2 2v1.5a.5.5 0 01-.5.5h-5a.5.5 0 01-.5-.5V13c0-1.6 1.333-2 2-2zm0-7a3 3 0 013 3v3H9V7a3 3 0 013-3z"/>
        </svg>
        {{ __('lead.locked_leads') }}
    </a>

    <a href="{{ route('leads.unlocked.index') }}"
       class="flex items-center gap-1 px-3 py-1 rounded-full transition
              {{ !$isLocked ? 'bg-blue-600 text-white' : 'text-gray-700 hover:text-blue-700 dark:text-gray-300 dark:hover:text-white' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 11c.667 0 2 .4 2 2v1.5a.5.5 0 01-.5.5h-5a.5.5 0 01-.5-.5V13c0-1.6 1.333-2 2-2zm0-7a3 3 0 013 3v1m-6 0V7a3 3 0 013-3"/>
        </svg>
        {{ __('lead.unlocked_leads') }}
    </a>
</div>
