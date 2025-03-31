@php use App\Services\Demand\DemandServiceInterface; @endphp

<button data-modal-target="create-demand-modal-{{ __('messages.' . $subcategory->name) }}-{{ $subcategory->id }}"
        data-modal-toggle="create-demand-modal-{{ __('messages.' . $subcategory->name) }}-{{ $subcategory->id }}"
        class="block text-white bg-green-500 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-2 md:px-5 md:py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800"
        type="button">
    {{ __('demand.add') }}
</button>
<div id="create-demand-modal-{{ __('messages.' . $subcategory->name) }}-{{ $subcategory->id }}" tabindex="-1"
     class="hidden fixed inset-0 z-50 flex items-center justify-center overflow-y-auto">
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8">
            <div class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0 max-h-[90vh] overflow-y-auto">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8 max-h-[90vh] overflow-y-auto">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        {{ App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name }}
                    </h1>
                    <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('demand.store') }}">
                        @csrf
                        <input type="hidden" name="company_id" value="{{ $company?->id }}" />
                        <input type="hidden" name="category_id" value="{{ $subcategory->category->id }}" />
                        <input type="hidden" name="subcategory_id" value="{{ $subcategory->id }}" />
                        <input type="hidden" name="keyword" value="{{ $keyword ?? null}}" />
                        <div class="mb-3">
                            <div class="flex">
                                <x-input-label for="description" value="{{ __('demand.short_description')}}" />
                                <x-input-label for="description" value="* ({{ __('demand.required') }})"
                                               class="text-red-500 ml-5 text-xs" />
                            </div>
                            <textarea id="description" name="description" rows="4"
                                      class="text-gray-900 block p-2.5 w-full text-sm bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            ></textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <p class="text-gray-500 text-xs italic mt-5">{{ __('demand.optional_fields') }}</p>
                        <hr class="text-gray-300" />
                        <div class="flex">
                            <div class="mb-3 mr-1">
                                <x-input-label for="quantity" :value="__('demand.quantity')" />
                                <x-text-input type="number"
                                              min="1"
                                              id="quantity"
                                              name="quantity"
                                              class="w-full"
                                />
                                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                            </div>

                            <div class="mb-3 ml-1">
                                <x-input-label for="budget" :value="__('demand.max_budget')" />
                                <x-text-input type="number"
                                              min="1"
                                              id="budget"
                                              name="budget"
                                              class="w-full"
                                />
                                <x-input-error :messages="$errors->get('budget')" class="mt-2" />
                            </div>
                        </div>

{{--                        <div class="flex">--}}
{{--                            <div class="mb-3 mr-1 w-1/2">--}}
{{--                                <x-input-label for="urgency_level" :value="__('demand.urgency_level')" />--}}
{{--                                <select id="urgency_level" name="urgency_level"--}}
{{--                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">--}}
{{--                                    @foreach(DemandServiceInterface::URGENCIES as $urgency)--}}
{{--                                        <option--}}
{{--                                            value="{{ $urgency }}" {{ $urgency == DemandServiceInterface::LOW_PRIORITY ? 'selected' : '' }}>{{ __('demand.' . $urgency) }}</option>--}}
{{--                                    @endforeach--}}
{{--                                </select>--}}
{{--                                <x-input-error :messages=" $errors->get('urgency_level')" class="mt-2" />--}}
{{--                            </div>--}}

{{--                            <div class="mb-3 ml-1 w-1/2">--}}
{{--                                <x-input-label for="order_frequency" :value="__('demand.order_frequency')" />--}}
{{--                                <select id="order_frequency" name="order_frequency"--}}
{{--                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">--}}
{{--                                    @foreach(DemandServiceInterface::ORDER_FREQUENCIES as $frequency)--}}
{{--                                        <option--}}
{{--                                            value="{{ $frequency }}" {{ $frequency == DemandServiceInterface::ORDER_FREQUENCY_MONTHLY ? 'selected' : '' }}>{{ __('demand.' . $frequency) }}</option>--}}
{{--                                    @endforeach--}}
{{--                                </select>--}}
{{--                                <x-input-error :messages=" $errors->get('order_frequency')" class="mt-2" />--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                        <div class="mb-3">--}}
{{--                            <x-input-label for="certifications" value="{{__('demand.certifications') }}" />--}}
{{--                            <textarea id="certifications" name="certifications" rows="4"--}}
{{--                                      class="text-gray-900 block p-2.5 w-full text-sm bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"--}}
{{--                            ></textarea>--}}
{{--                            <x-input-error :messages="$errors->get('certifications')" class="mt-2" />--}}
{{--                        </div>--}}

{{--                        <div class="mb-3">--}}
{{--                            <x-input-label for="specifications" value="{{__('demand.specifications') }}" />--}}
{{--                            <textarea id="specifications" name="specifications" rows="4"--}}
{{--                                      class="text-gray-900 block p-2.5 w-full text-sm bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"--}}
{{--                            ></textarea>--}}
{{--                            <x-input-error :messages="$errors->get('specifications')" class="mt-2" />--}}
{{--                        </div>--}}
                        <button type="submit"
                                data-modal-hide="create-demand-modal-{{ __('messages.' . $subcategory->name) }}-{{ $subcategory->id }}"
                                class="text-white bg-blue-500 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                            {{ __('demand.add') }}
                        </button>
                        <button
                            data-modal-hide="create-demand-modal-{{ __('messages.' . $subcategory->name) }}-{{ $subcategory->id }}"
                            type="button"
                            class="text-red-500 bg-white hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                            {{ __('messages.cancel') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
