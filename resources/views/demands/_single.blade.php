<div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    <div class="p-4">
        <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold mb-2">{{ $demand->subcategory->name }}</h1>
        <h2 class="hidden text-gray-900 dark:text-white font-extrabold mb-2">{{ $demand->subcategory->category->name }}</h2>
        <img class="w-full h-auto object-cover" src="{{ $demand->subcategory->image_url }}">
    </div>
    <p class="hidden md:block text-sm font-normal text-gray-500 dark:text-gray-400 mb-4">Description: {{ $demand->description }}</p>
    <p class="text-lg font-normal text-gray-500 dark:text-gray-400 mb-4"> {{ $demand->quantity ? 'Quantity:' . $demand->quantity : '' }}</p>
    <div class="flex">
        <div class="m-3">
            @include('demands._update_modal')
        </div>
        <div class="m-3">
            @include('demands._delete_modal')
        </div>
    </div>
</div>
