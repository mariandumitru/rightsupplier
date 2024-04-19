<button data-modal-target="create-demand-modal-{{ __('messages.' . $subcategory->name) }}-{{ $subcategory->id }}"
        data-modal-toggle="create-demand-modal-{{ __('messages.' . $subcategory->name) }}-{{ $subcategory->id }}"
        class="block text-white bg-blue-500 hover:bg-blue-600 rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
        type="button">
    {{ __('categories.add_to_demands') }}
</button>
<div id="create-demand-modal-{{ __('messages.' . $subcategory->name) }}-{{ $subcategory->id }}" tabindex="-1"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8">
            <div
                class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('demand.store') }}">
                        @csrf
                        <input type="hidden" name="company_id" value="{{ $company->id }}" />
                        <input type="hidden" name="category_id" value="{{ $subcategory->category->id }}" />
                        <input type="hidden" name="subcategory_id" value="{{ $subcategory->id }}" />
                        <input type="hidden" name="keyword" value="{{ $keyword ?? null}}" />
                        <div class="mb-6">
                            <x-input-label for="description" value="{{__('demand.short_description') }}" />
                            <textarea id="description" name="description" rows="4"
                                      class="text-gray-900 block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="{{ __('demand.description_placeholder') }}"
                            ></textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
{{--                        <div class="mb-6">--}}
{{--                            <x-input-label for="quantity" value="{{ __('messages.quantity') }} (optional)" />--}}
{{--                            <x-text-input type="number" id="quantity" name="quantity"--}}
{{--                                          value="old('quantity')"--}}
{{--                                          class="w-full" />--}}
{{--                            <x-input-error :messages="$errors->get('quantity')" class="mt-2" />--}}
{{--                        </div>--}}

                        <button type="submit"
                                data-modal-hide="create-demand-modal-{{ __('messages.' . $subcategory->name) }}-{{ $subcategory->id }}"
                                class="text-white bg-blue-500 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                            {{ __('messages.add') }}
                        </button>
                        <button data-modal-hide="create-demand-modal-{{ __('messages.' . $subcategory->name) }}-{{ $subcategory->id }}" type="button" class="text-red-500 bg-white hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                            {{ __('messages.cancel') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</div>
