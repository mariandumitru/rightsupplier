<x-app-layout>
    <section class="bg-gray-50 py-12">
        <div class="max-w-2xl mx-auto bg-white p-8 rounded shadow">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">{{ __('billing_profile.billing_information') }}</h1>

            <form method="POST" action="{{ route('billing-profile.store') }}" class="space-y-6">
                @csrf
                <div>
                    <x-input-label for="entity_type" value="{{ __('billing_profile.entity_type') }}" />
                    <select id="entity_type" name="entity_type"
                            class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200">
                        <option value="">{{ __('billing_profile.select_entity') }}</option>
                        @foreach(\App\Enums\EntityType::all() as $type)
                            <option value="{{ $type }}" {{ old('entity_type') === $type ? 'selected' : '' }}>
                                {{ __('billing_profile.' . $type) }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('entity_type')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="registration_number" value="{{ __('billing_profile.registration_number') }}" />
                    <x-text-input id="registration_number" type="text" name="registration_number"
                                  value="{{ old('registration_number') }}" class="w-full" />
                    <x-input-error :messages="$errors->get('registration_number')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="vat_number" value="{{ __('billing_profile.vat_number') }}" />
                    <x-text-input id="vat_number" type="text" name="vat_number"
                                  value="{{ old('vat_number') }}" class="w-full" />
                    <x-input-error :messages="$errors->get('vat_number')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="company_name" value="{{ __('billing_profile.company_name') }}" />
                    <x-text-input id="company_name" type="text" name="company_name"
                                  value="{{ old('company_name') }}" class="w-full" />
                    <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="legal_representative"
                                   value="{{ __('billing_profile.legal_representative') }}" />
                    <x-text-input id="legal_representative" type="text" name="legal_representative"
                                  value="{{ old('legal_representative') }}" class="w-full" />
                    <x-input-error :messages="$errors->get('legal_representative')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="iban" value="{{ __('billing_profile.iban') }}" />
                    <x-text-input id="iban" type="text" name="iban"
                                  value="{{ old('iban') }}" class="w-full" />
                    <x-input-error :messages="$errors->get('iban')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="bank_name" value="{{ __('billing_profile.bank_name') }}" />
                    <x-text-input id="bank_name" type="text" name="bank_name"
                                  value="{{ old('bank_name') }}" class="w-full" />
                    <x-input-error :messages="$errors->get('bank_name')" class="mt-2" />
                </div>

                <x-primary-button class="mt-6">
                    {{ __('billing_profile.save') }}
                </x-primary-button>
            </form>
        </div>
    </section>
</x-app-layout>
