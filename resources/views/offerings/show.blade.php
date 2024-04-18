<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h2 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name }}</h2>
                    <h2 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('categories.' . $category->description) }}</h2>
                </div>
            </section>
            <section class="bg-white dark:bg-gray-900">

                            <div class="grid md:grid-cols-3 gap-8">
                                @foreach($offering->subcategories as $subcategory)
                                    <div
                                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                                        <input type="checkbox" name="subcategories_ids[]" value="{{ $subcategory->id }}"
                                               class="rounded mb-2" />
                                        <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ __('messages.' . $subcategory->name) }}</h2>
                                        <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                                            <img src="{{ $subcategory->image_url }}">
                                        </div>
                                        <p class="text-lg font-normal text-gray-500 dark:text-gray-400">{{ $subcategory->description ?  __('categories.' . $subcategory->description) : '' }}</p>
                                    </div>
                                @endforeach
                                <x-input-error :messages="$errors->get('subcategories')" class="mt-2" />
                            </div>
                                <div class="mb-6">
                                    <x-input-label for="description" :value="__('Description')" />
                                    <x-text-input id="description" type="text" name="description"
                                                  :value="old('description')"
                                                  class="w-full" />
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>
                                <div class="mb-6 flex">
                                    <div>
                                        <x-input-label for="quantity" :value="__('Quantity (optional)')" />
                                        <x-text-input type="number" id="quantity" name="quantity"
                                                      value="old('quantity')"
                                                      class="w-full" />
                                        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                                    </div>

                                </div>
    </section>
</x-app-layout>
