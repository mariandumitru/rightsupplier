@php
    use Illuminate\Support\Facades\Auth;
@endphp
<x-app-layout>
    <section class="bg-gray-50 m-10">
        <div class="flex flex-col items-center justify-center">
            <div class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        {{ __('user.edit_user') }}
                    </h1>

                    <form method="POST" action="{{ route('company.update') }}" class="space-y-4 md:space-y-6">
                        @method('PATCH')
                        @csrf
                        <input type="hidden" name="company_id" value="{{ Auth::user()->company->id }}" />

                        <div class="flex">
                            <div class="mb-6 mr-2">
                                <x-input-label for="email" :value="__('company.email')" />
                                <x-text-input id="email" type="email" name="email"
                                              value="{{ Auth::user()->email }}" autofocus
                                              autocomplete="email"
                                              placeholder="you@company.com" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                            <div class="mb-6 ml-2">
                                <x-input-label for="name" :value="__('company.name')" />
                                <x-text-input id="name" type="text" name="name" value="{{ $company->name }}" autofocus
                                              autocomplete="name"
                                              placeholder="Your company name" />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex">
                            <div class="mb-6 mr-2">
                                <x-input-label for="phone" :value="__('company.phone')" />
                                <x-text-input id="phone" type="text" name="phone" value="{{ $company->phone }}"
                                              autofocus
                                              autocomplete="phone"
                                              placeholder="phone" />
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                            </div>

                            <div class="mb-6 ml-2">
                                <x-input-label for="website" :value="__('company.website')" />
                                <x-text-input id="website" type="text" name="website" value="{{ $company->website }}"
                                              autofocus
                                              autocomplete="website" />
                                <x-input-error :messages="$errors->get('website')" class="mt-2" />
                            </div>
                        </div>

                        <div class="mb-6 max-w-sm mx-auto">
                            <x-input-label for="description" :value="__('company.description')" />
                            <textarea id="description" name="description" rows="4"
                                      class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">{{ $company->description }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="mb-6 max-w-sm mx-auto">
                            <x-input-label for="locations" :value="__('company.locations')" />
                            <textarea id="locations" rows="4" name="locations"
                                      class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                      placeholder="Location A, Location B ...">{{ $company->locations }}</textarea>
                            <x-input-error :messages="$errors->get('locations')" class="mt-2" />
                        </div>

                        <livewire:country-dropdown-for-update />

                        <div class="mb-6">
                            <x-input-label for="address" :value="__('company.address')" />
                            <x-text-input id="address" type="text" name="address"
                                          value="{{ $company?->address?->address }}"
                                          autofocus
                                          autocomplete="address" />
                            <x-input-error :messages="$errors->get('v')" class="mt-2" />
                        </div>
                        <x-primary-button class="mb-10">
                            {{ __('messages.save') }}
                        </x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
