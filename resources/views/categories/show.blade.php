<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h2 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ $category->name }}</h2>
                    <h2 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ $category->description }}</h2>
                </div>
            </section>
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <p class="text-2xl text-blue-500"><a href="{{ route('categories.index') }}">Go to all categories</a></p>
                </div>
            </section>


            @if(request('is_demand') == 1)
                <form action="{{ route('demand.store') }}" method="POST">
                    @else
                        <form action="{{ route('offerings.store') }}" method="POST">
                            @endif
                            @csrf
                            <div class="grid md:grid-cols-3 gap-8">
                                @foreach($category->subcategories as $subcategory)
                                    <div
                                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-8 md:p-12">
                                        <input type="checkbox" name="subcategories_ids[]" value="{{ $subcategory->id }}"
                                               class="rounded mb-2" />
                                        <h2 class="text-gray-900 dark:text-white text-3xl font-extrabold mb-2">{{ $subcategory->name }}</h2>
                                        <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                                            <img src="{{ $subcategory->image_url }}">
                                        </div>
                                        <p class="text-lg font-normal text-gray-500 dark:text-gray-400">{{ $subcategory->description }}</p>
                                    </div>
                                @endforeach
                                <x-input-error :messages="$errors->get('subcategories')" class="mt-2" />
                            </div>
                            @if(request('is_demand') == 1)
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

                                    <div>
                                        <select name="establishment_status"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                            <option>Select the status of your establishment</option>
                                            @foreach(\App\Services\Company\CompanyServiceInterface::ESTABLISHMENT_STATUSES_LABELS_MAP as $key => $label)
                                                <option value="{{ $key }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('establishment_status')" class="mt-2" />
                                    </div>
                                </div>
                            @endif

                            <button type="submit" class="mt-4 px-4 py-2 bg-blue-500 text-white rounded w-3/5">Submit
                            </button>
                        </form>
        </div>
    </section>
    @include('categories._create_subcategory')
</x-app-layout>
