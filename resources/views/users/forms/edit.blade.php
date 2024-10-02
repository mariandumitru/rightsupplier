<x-guest-layout>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto ">
            <div
                class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        {{ __('user.edit_user') }}
                    </h1>
                    <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('user.update') }}">
                        @csrf @method('PATCH')
                        <div>
                            <x-input-label for="first_name" value="{{__('messages.first_name')}}" />
                            <x-text-input id="first_name" type="text" name="first_name" value="{{ $user->first_name }}"
                                          autofocus autocomplete="name" class="w-full" />
                            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="last_name" value="{{__('messages.last_name')}}" />
                            <x-text-input id="last_name" type="text" name="last_name" value="{{ $user->last_name }}"
                                          autofocus autocomplete="last_name" class="w-full" />
                            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" type="email" name="email" value="{{ $user->email }}" autofocus
                                          autocomplete="email" class="w-full" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <x-primary-button>
                            {{ __('buttons.save') }}
                        </x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
