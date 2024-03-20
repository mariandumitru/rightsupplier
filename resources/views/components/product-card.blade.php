<div class="border p-4 rounded">
    <h3 class="text-xl mb-2">{{ __('messages.' . $subcategory->name) }}</h3>
    <p>{{ $subcategory->description ?  __('categories.' . $subcategory->description) : '' }}</p>
    // Add other details if necessary
</div>
