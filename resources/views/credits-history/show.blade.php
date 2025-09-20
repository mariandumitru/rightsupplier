<x-app-layout>
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <header class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-lg md:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    {{ __('credits_history.credits_history') }}
                </h1>
            </div>
            <a href="{{ route('pages.dashboard') }}"
               class="inline-flex items-center gap-2 text-white bg-gray-700 hover:bg-gray-800 font-semibold rounded-lg text-sm px-1 md:px-4 py-1 md:py-2">
                ← {{ __('dashboard.back_to_dashboard') }}
            </a>
        </header>

        <livewire:credits-history-list :userId="$user->id" />
    </div>
</x-app-layout>
