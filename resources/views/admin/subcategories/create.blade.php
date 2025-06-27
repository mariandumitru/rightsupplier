<x-app-layout>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8">
            <div
                class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <form class="space-y-4 md:space-y-6"
                          method="POST"
                          action="{{ route('subcategory.store') }}"
                          enctype="multipart/form-data"
                    >
                        @csrf
                        <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                            Add a new subcategory for {{ $category->name }}
                        </h1>
                        <input type="hidden" name="category_id" value="{{ $category->id }}" />
                        <div class="mb-6">
                            <x-input-label for="name" value="Name" />
                            <x-text-input id="name" type="text" name="name"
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
                            <x-input-label for="description_ro" value="Subcategory Description RO(optional)" />
                            <textarea id="description_ro" name="description_ro" rows="4"
                                      class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            ></textarea>
                            <x-input-error :messages="$errors->get('description_ro')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <label
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                                for="image_url"
                            >
                                UPpload file
                            </label>
                            <input
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                id="image_url"
                                name="image_url"
                                type="file"
                            >
                            <x-input-error :messages="$errors->get('image_url')" class="mt-2" />
                        </div>
                        <button
                            type="submit"
                            class="text-white bg-blue-500 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2"
                        >
                            Create
                        </button>

                        <a href="{{ route('admin.categories.index') }}"
                           class="text-white bg-orange-500 hover:bg-orange-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2"
                        >
                            Add later
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
