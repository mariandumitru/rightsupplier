<x-app-layout>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto ">
            <div
                class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        {{ __('messages.choose_role') }}
                    </h1>

                    <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('store.role') }}">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $userId }}">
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
                            <span class="font-medium text-indigo-500hover:underline">
                                {{ __('messages.privacy') }}
                            </span>.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
