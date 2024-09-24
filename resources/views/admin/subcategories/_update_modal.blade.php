<button data-modal-target="update-subcategory-modal-{{ $subcategory->name }}-{{ $subcategory->id }}"
        data-modal-toggle="update-subcategory-modal-{{ $subcategory->name }}-{{ $subcategory->id }}"
        class="block text-white bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 md:py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
        type="button">
    {{ __('messages.edit') }}
</button>
<div id="update-subcategory-modal-{{ $subcategory->name }}-{{ $subcategory->id }}" tabindex="-1"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8">
            <div
                class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <form class="space-y-4 md:space-y-6"
                          method="POST"
                          action="{{ route('subcategory.update') }}"
                          enctype="multipart/form-data"
                    >
                        @csrf @method('PATCH')
                        <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                            Edit {{ $subcategory->name }} subcategory
                        </h1>
                        <div class="mb-6">
                            <x-input-label for="role" value="Category" />
                            <select id="category_id" name="category_id"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $subcategory->category->id === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('categoryId') <span>{{ $message }}</span> @enderror
                        </div>
                        <input type="hidden" name="id" value="{{ $subcategory->id }}" />
                        <div class="mb-6">
                            <x-input-label for="name" value="Name" />
                            <x-text-input id="name" type="text" name="name"
                                          autofocus
                                          autocomplete="name"
                                          value="{{ $subcategory->name }}" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-input-label for="name_ro" value="Name in Romanian" />
                            <x-text-input id="name_ro" type="text" name="name_ro" value="" autofocus
                                          autocomplete="name_ro"
                                          value="{{ $subcategory->name_ro }}" />
                            <x-input-error :messages="$errors->get('name_ro')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-input-label for="description" value="Subcategory Description (optional)" />
                            <textarea id="description"
                                      name="description"
                                      rows="4"
                                      class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            >
                                {{ $subcategory->description }}
                            </textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-input-label for="description_ro" value="Subcategory Description RO(optional)" />
                            <textarea id="description_ro"
                                      name="description_ro"
                                      rows="4"
                                      class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            >
                                {{ $subcategory->description_ro }}
                            </textarea>
                            <x-input-error :messages="$errors->get('description_ro')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <label
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                for="subcategory_image"
                            >
                                Upload image
                            </label>
                            <input
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                id="subcategory_image"
                                name="subcategory_image"
                                type="file"
                            >
                            <x-input-error :messages="$errors->get('subcategory_image')" class="mt-2" />
                        </div>
                        <button type="submit"
                                data-modal-hide="update-subcategory-modal-{{ $subcategory->name }}-{{ $subcategory->id }}"
                                class="text-white bg-blue-500 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                            Save
                        </button>
                        <button data-modal-hide="update-subcategory-modal-{{ $subcategory->name }}-{{ $subcategory->id }}"
                                type="button"
                                class="text-red-500 bg-white hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">Cancel
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
