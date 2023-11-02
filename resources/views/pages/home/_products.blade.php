<div
    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
    <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ $item->title }}</h2>
    <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
        <img src="{{ url('/images/homepage/ingredients.jpeg') }}">
    </div>
    <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">{{ $item->description ?? ''}}.</p>
</div>
