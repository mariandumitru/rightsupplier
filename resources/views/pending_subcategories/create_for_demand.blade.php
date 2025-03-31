@php use App\Services\Demand\DemandServiceInterface; @endphp
<section class="bg-gray-50">
    <div class="flex flex-col items-center justify-center px-6 py-8">
        <div
            class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
            <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                <h1 class="font-bold leading-tight tracking-tight text-gray-900">
                    {{ __('categories.create_new_subcategory') }}
                </h1>
                @if (session('message'))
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
                            {{ __('categories.pending_subcategory_success') }}
                        </div>
                    </div>
                @endif
                <x-auth-session-status class="mb-4" :status="session('status')" />
                <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('pending-subcategory.store') }}">
                    @csrf
                    <input type="hidden" name="company_id" value="{{ $companyId }}">
                    <input type="hidden" name="category_id" value="{{ $categoryId }}">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div>
                        <x-input-label for="name" value="{{ __('messages.name') }}" />
                        <x-text-input id="name" type="text" name="name" :value="old('name')" autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
{{--                    <div class="flex">--}}
{{--                        <div class="mb-3 mr-1">--}}
{{--                            <x-input-label for="quantity"--}}
{{--                                           value="{{ __('demand.quantity') }}" />--}}
{{--                            <x-text-input type="number"--}}
{{--                                          id="quantity"--}}
{{--                                          name="quantity"--}}
{{--                                          class="w-full"--}}
{{--                            />--}}
{{--                            <x-input-error :messages="$errors->get('quantity')" class="mt-2" />--}}
{{--                        </div>--}}
{{--                        <div class="mb-3 ml-1">--}}
{{--                            <x-input-label for="budget" :value="__('demand.max_budget')" />--}}
{{--                            <x-text-input type="number"--}}
{{--                                          id="budget"--}}
{{--                                          name="budget"--}}
{{--                                          class="w-full"--}}
{{--                            />--}}
{{--                            <x-input-error :messages="$errors->get('budget')" class="mt-2" />--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="flex">--}}
{{--                        <div class="mb-3 mr-1 w-1/2">--}}
{{--                            <x-input-label for="urgency_level" :value="__('demand.urgency_level')" />--}}
{{--                            <select id="urgency_level" name="urgency_level"--}}
{{--                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">--}}
{{--                                @foreach(DemandServiceInterface::URGENCIES as $urgency)--}}
{{--                                    <option--}}
{{--                                        value="{{ $urgency }}" {{ $urgency == DemandServiceInterface::LOW_PRIORITY ? 'selected' : '' }}>{{ __('demand.' . $urgency) }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                            <x-input-error :messages=" $errors->get('urgency_level')" class="mt-2" />--}}
{{--                        </div>--}}
{{--                        <div class="mb-3 ml-1 w-1/2">--}}
{{--                            <x-input-label for="order_frequency" :value="__('demand.order_frequency')" />--}}
{{--                            <select id="order_frequency" name="order_frequency"--}}
{{--                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">--}}
{{--                                @foreach(DemandServiceInterface::ORDER_FREQUENCIES as $frequency)--}}
{{--                                    <option--}}
{{--                                        value="{{ $frequency }}" {{ $frequency == DemandServiceInterface::ORDER_FREQUENCY_MONTHLY ? 'selected' : '' }}>{{ __('demand.' . $frequency) }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                            <x-input-error :messages=" $errors->get('order_frequency')" class="mt-2" />--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="flex">--}}
{{--                        <div class="mb-3 mr-1">--}}
{{--                            <x-input-label for="certifications" value="{{__('demand.certifications') }} (optional)" />--}}
{{--                            <textarea id="certifications" name="certifications" rows="4"--}}
{{--                                      class="text-gray-900 block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"--}}
{{--                            ></textarea>--}}
{{--                            <x-input-error :messages="$errors->get('certifications')" class="mt-2" />--}}
{{--                        </div>--}}
{{--                        <div class="mb-3">--}}
{{--                            <x-input-label for="specifications" value="{{__('demand.specifications') }} (optional)" />--}}
{{--                            <textarea id="specifications" name="specifications" rows="4"--}}
{{--                                      class="text-gray-900 block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"--}}
{{--                            ></textarea>--}}
{{--                            <x-input-error :messages="$errors->get('specifications')" class="mt-2" />--}}
{{--                        </div>--}}
{{--                    </div>--}}
                    <div class="mb-3">
                        <x-input-label for="description" value="{{__('demand.short_description') }}" />
                        <textarea id="description" name="description" rows="4"
                                  class="text-gray-900 block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="{{ __('demand.description_placeholder') }}"
                        ></textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>
                    <x-primary-button class="ml-4">
                        {{ __('messages.create') }}
                    </x-primary-button>
                </form>
            </div>
        </div>
    </div>
</section>
