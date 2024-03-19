{{--<h3 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white mb-2">--}}
{{--    {{ __('dashboard.my_company') }}--}}
{{--</h3>--}}
{{--<p class="text-gray-500 dark:text-gray-400"><span class="font-bold">{{ __('messages.name') }}:</span> {{ $company->name }}</p>--}}
{{--<p class="text-gray-500 dark:text-gray-400"><span class="font-bold">{{ __('messages.email') }}:</span> {{ $company->email }}</p>--}}
{{--<p class="text-gray-500 dark:text-gray-400"><span class="font-bold">{{ __('messages.phone') }}:</span> {{ $company->phone }}</p>--}}
{{--<p class="text-gray-500 dark:text-gray-400"><span class="font-bold">{{ __('messages.rs_user') }}:</span> {{ $user->getFullName() }}</p>--}}

<!-- Modal toggle -->
<button data-modal-target="edit-company" data-modal-toggle="edit-company"
        class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
        type="button">
    {{ __('dashboard.update_company') }}
</button>

<!-- Main modal -->
<div id="edit-company" tabindex="-1" aria-hidden="true"
     class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                    {{ __('dashboard.add_company') }}
                </h3>
                <button type="button"
                        class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="edit-company"
                >
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            <div class="relative overflow-x-auto shadow-md sm:rounded-lg flex justify-center items-center">

                <form method="POST" action="{{ route('company.update') }}" class="w-4/5 ">
                    @method('PATCH')
                    @csrf
                    <input type="hidden" name="company_id" value="{{ Auth::user()->company->id }}" />
                    <div class="mb-6">
                        <x-input-label for="email" :value="__('Company Email')" />
                        <x-text-input id="email" type="email" name="email"
                                      value="{{ \Illuminate\Support\Facades\Auth::user()->email }}" autofocus
                                      autocomplete="email"
                                      placeholder="you@company.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div class="mb-6">
                        <x-input-label for="name" :value="__('Company Name')" />
                        <x-text-input id="name" type="text" name="name" value="{{ $company->name }}" autofocus
                                      autocomplete="name"
                                      placeholder="Your company name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div class="mb-6">
                        <x-input-label for="phone" :value="__('Company Phone')" />
                        <x-text-input id="phone" type="text" name="phone" value="{{ $company->phone }}" autofocus
                                      autocomplete="phone"
                                      placeholder="phone" />
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <div class="mb-6 max-w-sm mx-auto">
                        <x-input-label for="description" :value="__('Short description (optional)')" />
                        <textarea id="description" rows="4"
                                  class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            {{ $company->description }}
                        </textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="mb-6 max-w-sm mx-auto">
                        <x-input-label for="locations" :value="__('Add your locations names (optional)')" />
                        <textarea id="locations" rows="4"
                                  class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                  placeholder="Location A, Location B ...">
                            {{ $company->locations }}
                        </textarea>
                        <x-input-error :messages="$errors->get('locations')" class="mt-2" />
                    </div>
                    <div class="mb-6">
                        <x-input-label for="website" :value="__('Add your website including https://www')" />
                        <x-text-input id="website" type="text" name="website" value="{{ $company->website }}" autofocus
                                      autocomplete="website" placeholder="Website or social media page URL" />
                        <x-input-error :messages="$errors->get('website')" class="mt-2" />
                    </div>
                    <livewire:country-dropdown />
                    <div class="mb-6">
                        <x-text-input id="address" type="text" name="address" value="{{ $company->address->address }}"
                                      autofocus
                                      autocomplete="address" placeholder="Address" />
                        <x-input-error :messages="$errors->get('v')" class="mt-2" />
                    </div>
                    <x-primary-button class="mb-10">
                        {{ __('Update company') }}
                    </x-primary-button>
                </form>
            </div>
        </div>
    </div>
</div>
