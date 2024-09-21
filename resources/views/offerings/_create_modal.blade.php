<button data-modal-target="create-offering-modal-{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}-{{ $subcategory->id }}"
        data-modal-toggle="create-offering-modal-{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}-{{ $subcategory->id }}"
        class="block text-white bg-green-500 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-2 md:px-5 md:py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800"
        type="button">
    {{ __('offer.add') }}
</button>
<div id="create-offering-modal-{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}-{{ $subcategory->id }}" tabindex="-1"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <button type="button"
                    class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                    data-modal-hide="create-offering-modal-{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}-{{ $subcategory->id }}">
                <svg class="w-3 h-3" aria-hidden="true"
                     xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="2"
                          d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="p-4 md:p-5 text-center">
                <svg
                    class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200"
                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="2"
                          d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <form action="{{ route('offerings.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="company_id" value="{{ $company->id }}" />
                    <input type="hidden" name="category_id" value="{{ $subcategory->category->id }}" />
                    <input type="hidden" name="subcategories_ids[]" value="{{ $subcategory->id }}" class="rounded mb-2" />
                    <input type="hidden" name="keyword" value="{{ $keyword }}" class="rounded mb-2" />

                    <button type="submit"
                            data-modal-hide="create-offering-modal-{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}-{{ $subcategory->id }}"
                            class="text-white bg-green-400 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                        Add to offerings
                    </button>
                    <button data-modal-hide="create-offering-modal-{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}-{{ $subcategory->id }}"
                            type="button"
                            class="text-white bg-red-400 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">Cancel
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
