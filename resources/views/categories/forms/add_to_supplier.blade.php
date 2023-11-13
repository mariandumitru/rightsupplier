<x-app-layout>
    <form action="{{ route('add_categories_to_supplier') }}" method="POST">
        @csrf
        <div class="grid grid-cols-3 gap-4">
            @foreach ($allCategories as $category)
                <div class="card">
                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}">
                    <div class="mt-2">
                        <h3 class="text-lg font-semibold">{{ $category->name }}</h3>
                        <p>{{ $category->description }}</p>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="categories[]"
                               value="{{ $category->id }}" {{ in_array($category->id, $currentCategoriesIds) ? 'checked' : '' }}>
                    </div>
                </div>
            @endforeach
        </div>
        <button type="submit" class="mt-4 px-4 py-2 bg-blue-500 text-white rounded">Submit</button>
    </form>
</x-app-layout>
