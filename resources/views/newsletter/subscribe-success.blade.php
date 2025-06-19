<x-guest-layout>
    <div class="bg-gray-50 dark:bg-gray-900/50">
        <div class="flex flex-col items-center justify-center px-6 py-24 mx-auto min-h-[60vh] lg:py-0">
            <div class="w-full max-w-md text-center">
                <!-- Success Icon -->
                <div class="flex justify-center mb-6">
                    <div
                        class="w-20 h-20 rounded-full bg-green-100 dark:bg-green-900/50 text-green-600 dark:text-green-400 flex items-center justify-center">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>

                <!-- Session Message Display -->
                @if(session('success'))
                    <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-4">
                        {{-- The main heading is now derived from the session success message --}}
                        {{ session('success') }}
                    </h1>
                @endif

                <!-- Back to Home Button -->
                <div class="mt-10">
                    <a href="{{ route('pages.home') }}"
                       class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-3 text-base font-medium text-center text-white bg-blue-600 rounded-xl hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                        <!-- Removed the translation helper and used a simple text string -->
                        ← Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
