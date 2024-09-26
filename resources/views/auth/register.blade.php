<x-guest-layout>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto ">
            <div
                class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        {{ __('messages.create_account') }}
                    </h1>

                    <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-6">
                            <x-input-label for="role" :value="__('messages.role')" />
                            <select id="role" name="role"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                <option selected>{{ __('messages.choose_role') }}</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role }}">{{ __('messages.' . $role) }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="first_name" value="{{__('messages.first_name')}}" />
                            <x-text-input id="first_name" type="text" name="first_name" :value="old('first_name')"
                                          autofocus autocomplete="name" class="w-full" />
                            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="last_name" value="{{__('messages.last_name')}}" />
                            <x-text-input id="last_name" type="text" name="last_name" :value="old('last_name')"
                                          autofocus autocomplete="last_name" class="w-full" />
                            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="email" value="{{__('messages.company_email')}}" />
                            <x-text-input id="email" type="email" name="email" :value="old('email')" autofocus
                                          autocomplete="email" class="w-full" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="password" value="{{__('messages.password')}}" />
                            <x-text-input id="password" type="password" name="password" :value="old('password')"
                                          autofocus autocomplete="password" class="w-full" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="password_confirmation" value="{{__('messages.password_confirmation')}}" />
                            <x-text-input id="password_confirmation" type="password" name="password_confirmation"
                                          :value="old('password_confirmation')" autofocus
                                          autocomplete="password_confirmation" class="w-full" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            <p class="text-sm text-orange-300 mt-5">
                                {{ __('messages.choose_password') }}
                            </p>
                        </div>
                        <x-primary-button>
                            {{ __('messages.create_account') }}
                        </x-primary-button>
                        <p class="text-sm font-light text-gray-500">
                            {{ __('messages.already_have_account') }}? <a href="{{ route('login') }}" class=" font-medium text-indigo-500
                                                        hover:underline">{{ __('messages.login') }}</a>
                        </p>
                        <p class="text-gray-500 text-sm">{{ __('messages.click_accept_right_supplier') }}
                            <span class="font-medium text-indigo-500 hover:underline">
                                {{ __('messages.terms_and_conditions') }}
                            </span>
                            {{ __('messages.and') }}
                            <span class="font-medium text-indigo-500
                                                        hover:underline">{{ __('messages.privacy') }}</span>.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
