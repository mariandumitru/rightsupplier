@php
    use App\Services\User\UserServiceInterface;
@endphp
<x-app-layout>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center">
            <div class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        {{ __('company.add_company_details') }}
                    </h1>
                    <form method="POST" action="{{ route('company.store') }}" class="space-y-4 md:space-y-6">
                        @csrf
                        <div class="mb-6">
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" type="email" name="email"
                                          value="{{ old('email', Auth::user()->email) }}"
                                          autofocus
                                          autocomplete="email"
                                          placeholder="you@company.com" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="name"
                                           value="{{ __('company.name') }} {{ $user->hasRole(UserServiceInterface::ROLE_BUYER) ? '(optional)' : '' }}"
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

                        <x-primary-button class="mb-10">
                            {{ __('buttons.save') }}
                        </x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
