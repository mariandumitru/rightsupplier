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

                    @if($companyId)
                        <input type="hidden" name="company_id" value="{{ $companyId }}">
                    @endif

                    <input type="hidden" name="category_id" value="{{ $categoryId }}">
                    <input type="hidden" name="type" value="{{ $type }}">

                    @if(!\Illuminate\Support\Facades\Auth::check())
                        <div>
                            <x-input-label for="email" value="{{ __('messages.email') }}" />
                            <x-text-input id="email" type="email" name="email" :value="old('email')"
                                          autocomplete="email" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                    @endif
                    <div>
                        <x-input-label for="name" value="{{ __('messages.name') }}" />
                        <x-text-input id="name" type="text" name="name" :value="old('name')" autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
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
