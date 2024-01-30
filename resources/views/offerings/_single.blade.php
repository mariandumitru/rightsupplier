<div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    <div class="p-4">
        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold mb-2">{{ $offering->name }}</h1>
        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold mb-2">Category: {{ $offering->name }}</h1>
        <img class="w-full h-auto object-cover" src="{{ $offering->image_url }}" alt="Category Image">
    </div>
    <p class="hidden md:block text-sm font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $offering->description }}</p>
    <div class="m-6">
        @include('offerings._delete_modal')
    </div>
</div>
