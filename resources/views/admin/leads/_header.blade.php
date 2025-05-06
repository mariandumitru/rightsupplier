@php
    $isLocked = request()->routeIs('leads-per-seller.locked.index');
@endphp
<section class="bg-white dark:bg-gray-900">
    <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
        <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">
            {{ $company->name }}'s leads
        </h2>
    </div>
</section>
<div class="py-4 px-4 mx-auto max-w-screen-md">
    <p class="mb-4 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
        <a href="{{ route('admin.users.suppliers') }}" class="text-blue-500 font-bold">
            Back to suppliers list
        </a>
    </p>
</div>

<div class="flex justify-center items-center gap-4 py-4 text-sm font-semibold">
    <a href="{{ route('leads-per-seller.locked.index', ['company' => $company]) }}"
       class="flex items-center gap-1 px-3 py-1 rounded-full transition
              {{ $isLocked ? 'bg-blue-600 text-white' : 'text-gray-700 hover:text-blue-700 dark:text-gray-300 dark:hover:text-white' }}">
        <svg class="w-6 h-6 {{ $isLocked ? 'text-white' : 'text-gray-800' }} dark:text-white" aria-hidden="true"
             xmlns="http://www.w3.org/2000/svg" width="24"
             height="24" fill="currentColor" viewBox="0 0 24 24">
            <path fill-rule="evenodd"
                  d="M8 10V7a4 4 0 1 1 8 0v3h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h1Zm2-3a2 2 0 1 1 4 0v3h-4V7Zm2 6a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0v-3a1 1 0 0 1 1-1Z"
                  clip-rule="evenodd" />
        </svg>

        {{ __('lead.locked') }}
    </a>
    |
    <a href="{{ route('leads-per-seller.unlocked.index', ['company' => $company]) }}"
       class="flex items-center gap-1 px-3 py-1 rounded-full transition
              {{ !$isLocked ? 'bg-blue-600 text-white' : 'text-gray-700 hover:text-blue-700 dark:text-gray-300 dark:hover:text-white' }}">
        <svg class="w-6 h-6 {{ !$isLocked ? 'text-white' : 'text-gray-800' }}" aria-hidden="true"
             xmlns="http://www.w3.org/2000/svg"
             width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
            <path fill-rule="evenodd"
                  d="M15 7a2 2 0 1 1 4 0v4a1 1 0 1 0 2 0V7a4 4 0 0 0-8 0v3H5a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7a2 2 0 0 0-2-2V7Zm-5 6a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0v-3a1 1 0 0 1 1-1Z"
                  clip-rule="evenodd" />
        </svg>

        {{ __('lead.unlocked') }}
    </a>
</div>
