<section class="bg-gray-50">
    <div class="flex flex-col items-center justify-center px-6 py-8">
        <div
            class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
            <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                    {{ __('messages.create_new_subcategory') }}
                </h1>
                <x-auth-session-status class="mb-4" :status="session('status')" />
                <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('pending-subcategory.store') }}">
                    @csrf
                    <input type="hidden" name="company_id" value="{{ $companyId }}">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div>
                        <x-input-label for="name" value="{{ __('messages.name') }}" />
                        <x-text-input id="name" type="text" name="name" :value="old('name')" autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="description" value="{{ __('messages.description') }} (optional)" />
                        <x-text-input id="description" type="text" name="description" :value="old('description')" autocomplete="description" />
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
