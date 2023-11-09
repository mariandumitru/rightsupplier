<x-app-layout>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto ">
            <div
                class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        Create and account
                    </h1>

                    <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('user.update') }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-6">
                            @include('user.forms._products_and_services_categories_checkboxes')
                        </div>
                        <div class="mb-6">
                            <x-text-input id="email" type="email" name="email" value="{{ $user->email }}" autofocus
                                          autocomplete="email"
                                          placeholder="email" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-text-input id="name" type="text" name="name" value="{{ $user->name }}" autofocus
                                          autocomplete="name"
                                          placeholder="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-text-input id="phone" type="text" name="phone" value="{{ $user->phone }}" autofocus
                                          autocomplete="phone"
                                          placeholder="phone" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-text-input id="description" type="text" name="description"
                                          value="{{ $user->description }}" autofocus autocomplete="description"
                                          placeholder="Short description of your products or services" />
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-text-input id="website" type="text" name="website" value="{{ $user->website }}" autofocus
                                          autocomplete="website" placeholder="Website or social media page URL" />
                            <x-input-error :messages="$errors->get('website')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-text-input id="tax_id" type="text" name="tax_id" value="{{ $user->tax_id }}" autofocus
                                          autocomplete="tax_id" placeholder="Tax ID" />
                            <x-input-error :messages="$errors->get('tax_id')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-text-input id="vat_id" type="text" name="vat_id" value="{{ $user->vat_id }}" autofocus
                                          autocomplete="vat_id" placeholder="VAT ID" />
                            <x-input-error :messages="$errors->get('vat_id')" class="mt-2" />
                        </div>
                        <div class="mb-6">
                            <x-text-input id="address" type="text" name="address" value="{{ $user->address }}" autofocus
                                          autocomplete="address" placeholder="Street, building ..." />
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>
                        <livewire:country-dropdown />
                        <x-primary-button>
                            {{ __('Update') }}
                        </x-primary-button>
                        <p class="text-sm font-light text-gray-500">
                            Already have an account? <a href="{{ route('login') }}" class=" font-medium text-indigo-500
                                                        hover:underline"> Login here</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
