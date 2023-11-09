<x-guest-layout>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto ">
            <div
                class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        Create and account
                    </h1>

                    <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('register') }}">
                        @csrf
                        <div>
                            <select id="user_type" name="user_type"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                <option selected>Choose your account type</option>
                                @foreach(\App\Models\User::TYPES as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('user_type')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" type="text" name="name" :value="old('name')"
                                          autofocus autocomplete="name" class="w-full" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" type="email" name="email" :value="old('email')" autofocus
                                          autocomplete="email" class="w-full" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="password" :value="__('Password')" />
                            <x-text-input id="password" type="password" name="password" :value="old('password')"
                                          autofocus autocomplete="password" class="w-full" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="password_confirmation" :value="__('Confirm password')" />
                            <x-text-input id="password_confirmation" type="password" name="password_confirmation"
                                          :value="old('password_confirmation')" autofocus
                                          autocomplete="password_confirmation" class="w-full" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>
                        <x-primary-button>
                            {{ __('Create an account') }}
                        </x-primary-button>
                        <p class="text-sm font-light text-gray-500">
                            Already have an account? <a href="{{ route('login') }}" class=" font-medium text-indigo-500
                                                        hover:underline"> Login here</a>
                        </p>
                        <p class="text-gray-500 text-sm">By clicking <span
                                class="text-gray-700 font-bold">Create an account</span> you agree to the HoreConnect <a
                                href="#" class=" font-medium text-indigo-500
                                                        hover:underline"> Terms and Conditions</a>, <a href="#" class=" font-medium text-indigo-500
                                                        hover:underline">Privacy Policy</a> and <a href="#" class=" font-medium text-indigo-500
                                                        hover:underline">Licensing</a>.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
