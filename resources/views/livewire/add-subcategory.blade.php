<x-app-layout>
    <div class="container mx-auto mt-4">
        <form wire:submit.prevent="addSubcategory">
            <div>
                <label for="name">Subcategory Name:</label>
                <input type="text" wire:model="name">
                @error('name') <span>{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="description">Description:</label>
                <textarea wire:model="description"></textarea>
                @error('description') <span>{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="price">Price:</label>
                <input type="number" step="0.01" wire:model="price">
                @error('price') <span>{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="category">Category:</label>
                <select wire:model="categoryId">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ __('messages.' . $category->name) }}</option>
                    @endforeach
                </select>
                @error('categoryId') <span>{{ $message }}</span> @enderror
            </div>

            <button type="submit">Add Subcategory</button>
        </form>
    </div>
</x-app-layout>
