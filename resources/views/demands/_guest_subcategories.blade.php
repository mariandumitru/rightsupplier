<div
    class="text-center bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
    <h2 class="text-gray-900 dark:text-white text-xs md:text-xl font-bold">
        {{ App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}
    </h2>
    <img class="w-full h-auto object-cover" src="{{ url($subcategory->image_url) }}">
    <div class="m-0.5 md:m-6">
        @include('demands._create_modal', ['subcategory' => $subcategory])
    </div>
</div>
