<button data-modal-target="create-client-account-modal"
        data-modal-toggle="create-client-account-modal"
        class="block text-white bg-green-500 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-2 md:px-5 md:py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-red-800"
        type="button">
    {{ __('demand.complete_demand') }}
</button>
<div id="create-client-account-modal" tabindex="-1"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <button type="button"
                    class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                    data-modal-hide="create-client-account-modal">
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
                <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">{{ __('demand.signup') }}</h3>

                <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('demand.store.from-temp') }}">
                    @csrf

                    <div>
                        <x-input-label for="email"
                                       value="Email"
                        />
                        <x-text-input id="email"
                                      type="email"
                                      name="email"
                                      value="{{ old('email') }}"
                                      autofocus
                                      autocomplete="email"
                                      class="w-full"
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div x-data="{ show: false }" class="relative">
                        <x-input-label for="password"
                                       value="{{ __('messages.password') }}"
                        />
                        <x-text-input id="password"
                                      x-bind:type="show ? 'text' : 'password'"
                                      name="password"
                                      value="{{ old('password') }}"
                                      class="block w-full px-4 py-2 border rounded-lg bg-gray-100 focus:outline-none"
                                      autofocus
                                      autocomplete="password"
                        />
                        <svg class="m-auto w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                             height="24" fill="none" viewBox="0 0 24 24">
                        </svg>
                        <!-- Toggle button with proper Flowbite icons -->
                        <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <!-- Eye icon when the password is hidden -->
                            <svg x-show="!show" class="m-auto w-6 h-6 text-gray-800 dark:text-white"
                                 aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-width="2"
                                      d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z" />
                                <path stroke="currentColor" stroke-width="2"
                                      d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg x-show="show" class="m-auto w-6 h-6 text-gray-800 dark:text-white"
                                 aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M3.933 13.909A4.357 4.357 0 0 1 3 12c0-1 4-6 9-6m7.6 3.8A5.068 5.068 0 0 1 21 12c0 1-3 6-9 6-.314 0-.62-.014-.918-.04M5 19 19 5m-4 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </button>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div x-data="{ show: false }" class="relative">
                        <x-input-label for="password_confirmation"
                                       value="{{ __('messages.password_confirmation') }}"
                        />
                        <x-text-input id="password_confirmation"
                                      x-bind:type="show ? 'text' : 'password'"
                                      name="password_confirmation"
                                      value="{{ old('password_confirmation') }}"
                                      class="block w-full px-4 py-2 border rounded-lg bg-gray-100 focus:outline-none"
                                      autofocus
                                      autocomplete="password_confirmation"
                        />

                        <svg class="m-auto w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                             height="24" fill="none" viewBox="0 0 24 24">
                        </svg>
                        <!-- Toggle button with proper Flowbite icons -->
                        <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <!-- Eye icon when the password is hidden -->
                            <svg x-show="!show" class="m-auto w-6 h-6 text-gray-800 dark:text-white"
                                 aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-width="2"
                                      d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z" />
                                <path stroke="currentColor" stroke-width="2"
                                      d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg x-show="show" class="m-auto w-6 h-6 text-gray-800 dark:text-white"
                                 aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M3.933 13.909A4.357 4.357 0 0 1 3 12c0-1 4-6 9-6m7.6 3.8A5.068 5.068 0 0 1 21 12c0 1-3 6-9 6-.314 0-.62-.014-.918-.04M5 19 19 5m-4 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </button>

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="name"
                                       value="Company Name"
                        />
                        <x-text-input id="name"
                                      type="text"
                                      name="name"
                                      value="{{ old('name', $nameFromEmail ?? '') }}"
                                      autofocus
                                      autocomplete="name"
                        />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="flex">
                        <div class="mb-6 mr-2 w-2/5">
                            <x-input-label for="phone_code" :value="__('company.phone_code')" />
                            <select id="phone_code" name="phone_code"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            >
                                <option value="{{ $firstCountry->phone_code }}" selected>
                                    {{ $firstCountry->emoji }}  {{ $firstCountry->phone_code }}
                                </option>
                                @foreach($countries as $country)
                                    <option
                                        value="{{ $country->phone_code }}" {{ old('phone_code') == $country->phone_code ? 'selected' : '' }}>
                                        {{ $country->emoji }}  {{ $country->phone_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-6 ml-2 w-3/5">
                            <x-input-label for="phone"
                                           value="{{ __('company.phone') }}"
                            />
                            <x-text-input id="phone"
                                          type="text"
                                          name="phone"
                                          value="{{ old('phone') }}"
                                          autofocus
                                          autocomplete="phone"
                            />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="website"
                                       value="{{ __('company.website') }}"
                        />
                        <x-text-input id="website"
                                      type="text"
                                      name="website"
                                      value="{{ old('website') }}"
                                      autofocus
                                      autocomplete="website"
                        />
                        <x-input-error :messages="$errors->get('website')" class="mt-2" />
                    </div>

                    <div class="mb-6 max-w-sm mx-auto">
                        <x-input-label for="description"
                                       value="{{__('messages.short_description') }} (optional)"
                        />
                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  autocomplete="description"
                                  class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="mb-6 max-w-sm mx-auto">
                        <x-input-label for="locations" value="{{ __('company.locations') }}"
                        />
                        <textarea id="locations"
                                  name="locations"
                                  rows="4"
                                  autocomplete="locations"
                                  class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ old('locations') }}</textarea>
                        <x-input-error :messages="$errors->get('locations')" class="mt-2" />
                    </div>

                    <livewire:country-dropdown-for-create />

                    <div class="mb-6">
                        <x-text-input id="address"
                                      type="text"
                                      name="address"
                                      value="{{ old('address') }}"
                                      autofocus
                                      autocomplete="address"
                                      placeholder="Address"
                        />
                        <x-input-error :messages="$errors->get('v')" class="mt-2" />
                    </div>

                    <button type="submit"
                            data-modal-hide="create-client-account-modal"
                            class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                        {{ __('messages.create_account') }}
                    </button>
                    <button data-modal-hide="create-client-account-modal"
                            type="button"
                            class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium p-5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                        {{ __('messages.cancel') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
