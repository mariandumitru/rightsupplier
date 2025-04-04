<x-app-layout>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8">
            <div
                class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                @if (session('error'))
                    <div
                        class="flex items-center p-4 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800"
                        role="alert">
                        <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                        </svg>
                        <span class="sr-only">Info</span>
                        <div>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <form class="space-y-4 md:space-y-6"
                          method="POST"
                          action="{{ route('store-from-pending-subcategory') }}"
                          enctype="multipart/form-data"
                    >
                        @csrf
                        <input type="hidden" name="company_id" value="{{ $pendingSubcategory->company->id }}" />
                        <input type="hidden" name="type" value="{{ $pendingSubcategory->type }}" />
                        <input type="hidden" name="pending_subcategory_id" value="{{ $pendingSubcategory->id }}" />
                        <input type="hidden" name="quantity" value="{{ $pendingSubcategory->quantity }}" />
                        <input type="hidden" name="budget" value="{{ $pendingSubcategory->budget }}" />
                        <input type="hidden" name="certifications"
                               value="{{ $pendingSubcategory->certifications ?? null}}" />
                        <input type="hidden" name="specifications"
                               value="{{ $pendingSubcategory->specifications ?? null}}" />
                        <input type="hidden" name="urgency_level" value="{{ $pendingSubcategory->urgency_level }}" />
                        <input type="hidden" name="order_frequency"
                               value="{{ $pendingSubcategory->order_frequency }}" />

                        <div class="mb-6">
                            <x-input-label for="role" value="Category" />
                            <select id="category_id" name="category_id"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('categoryId') <span>{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-6">
                            <x-input-label for="name" value="Name" />
                            <x-text-input id="name" type="text" name="name" value="{{ $pendingSubcategory->name }}"
                                          autofocus
                                          autocomplete="name"
                                          placeholder="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-input-label for="name_ro" value="Name in Romanian" />
                            <x-text-input id="name_ro" type="text" name="name_ro" value="" autofocus
                                          autocomplete="name_ro"
                                          placeholder="name_ro" />
                            <x-input-error :messages="$errors->get('name_ro')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-input-label for="description" value="Subcategory Description (optional)" />
                            <textarea id="description" name="description" rows="4"
                                      class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            ></textarea>
                            <x-input-error :messages="$errors->get('type_description')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-input-label for="type_description"
                                           value="Description added by user for demand or offer" />
                            <textarea id="type_description" name="type_description" rows="4"
                                      class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            >{{ $pendingSubcategory->description }}</textarea>
                            <x-input-error :messages="$errors->get('type_description')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <label
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                for="image_url"
                            >
                                Upload file
                            </label>
                            <input
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                id="image_url"
                                name="image_url"
                                type="file"
                            >
                            <x-input-error :messages="$errors->get('image_url')" class="mt-2" />
                        </div>
                        <button type="submit"
                                class="text-white bg-blue-500 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                            Create
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
