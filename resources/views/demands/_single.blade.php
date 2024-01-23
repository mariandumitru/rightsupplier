<div
    class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
    <h1 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">Name: {{ $demand->subcategory->name }}</h1>
    <h2 class="text-gray-900 dark:text-white font-extrabold mb-2">Category: {{ $demand->subcategory->category->name }}</h2>
    <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
        <img src="{{ $demand->subcategory->image_url }}">
    </div>
    <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">Description: {{ $demand->description }}</p>
    <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4">Quantity: {{ $demand->quantity ?? null }}</p>
    @include('demands._delete_modal')
</div>
