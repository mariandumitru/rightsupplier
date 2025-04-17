<x-guest-layout>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto ">
            <div
                class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        {{ __('messages.create_account') }}
                    </h1>
                    {{--                    todo temporary commented auth with google because of digitalocean blocking smtp issues --}}
                    {{--                    <a href="{{ route('google.redirect') }}" class="btn btn-primary m-2">--}}
                    {{--                        <div class="flex">--}}
                    {{--                            <div class="nsm7Bb-HzV7m-LgbsSe-Bz112c mr-1">--}}
                    {{--                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"--}}
                    {{--                                     class="LgbsSe-Bz112c" width="24" height="24">--}}
                    {{--                                    <g>--}}
                    {{--                                        <path fill="#EA4335"--}}
                    {{--                                              d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"></path>--}}
                    {{--                                        <path fill="#4285F4"--}}
                    {{--                                              d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"></path>--}}
                    {{--                                        <path fill="#FBBC05"--}}
                    {{--                                              d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"></path>--}}
                    {{--                                        <path fill="#34A853"--}}
                    {{--                                              d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"></path>--}}
                    {{--                                        <path fill="none" d="M0 0h48v48H0z"></path>--}}
                    {{--                                    </g>--}}
                    {{--                                </svg>--}}
                    {{--                            </div>--}}
                    {{--                            <div class="ml-1">--}}
                    {{--                                <p class="text-sm font-light text-gray-500">--}}
                    {{--                                    {{ __('auth.auth_google') }}--}}
                    {{--                                </p>--}}
                    {{--                            </div>--}}
                    {{--                        </div>--}}
                    {{--                    </a>--}}
                    <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('register') }}">
                        @csrf
                        <input type="text" name="favourite_restaurant" class="hidden">
                        <div class="mb-6">
                            <x-input-label for="role" :value="__('messages.role')" />
                            <select id="role" name="role"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            >
                                <option selected>{{ __('messages.choose_role') }}</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>
                                        {{ __('messages.' . $role) }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="first_name"
                                           value="{{__('messages.first_name')}}"
                            />
                            <x-text-input id="first_name"
                                          type="text"
                                          name="first_name"
                                          value="{{ old('first_name') }}"
                                          autofocus
                                          autocomplete="name"
                                          class="w-full"
                            />
                            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="last_name"
                                           value="{{__('messages.last_name')}}"
                            />
                            <x-text-input id="last_name"
                                          type="text"
                                          name="last_name"
                                          value="{{ old('last_name') }}"
                                          autofocus
                                          autocomplete="last_name"
                                          class="w-full"
                            />
                            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                        </div>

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

                        <x-primary-button>
                            {{ __('messages.create_account') }}
                        </x-primary-button>
                    </form>
                    <p class="text-sm font-light text-gray-500">
                        {{ __('messages.already_have_account') }}? <a href="{{ route('login') }}"
                                                                      class=" font-medium text-indigo-500hover:underline">{{ __('messages.login') }}</a>
                    </p>
                    <p class="text-gray-500 text-sm">{{ __('messages.click_accept_right_supplier') }}
                        <a href="{{ route('terms.conditions') }}" class="font-medium text-indigo-500 hover:underline">
                            {{ __('messages.terms_and_conditions') }}
                        </a>
                        {{ __('messages.and') }}
                        <a href="{{ route('privacy') }}" class="font-medium text-indigo-500 hover:underline">
                            {{ __('messages.privacy') }}
                        </a>.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
