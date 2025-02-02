<x-guest-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
            <h1 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">{{ __('contact.title') }}</h1>
            <p class="mb-8 lg:mb-16 font-light text-center text-gray-500 dark:text-gray-400 sm:text-xl">{{ __('contact.subtitle') }}</p>

            <form action="{{ route('contact-message.store') }}" class="space-y-8" method="POST">
                @csrf
                <input type="text" name="favourite_restaurant" class="hidden">
                @if(\Illuminate\Support\Facades\Auth::check() === false)
                    <div>
                        <label for="full_name"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.full_name') }}</label>
                        <input type="text" name="full_name"
                               class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light"
                               placeholder="John Doe">
                        <x-input-error :messages="$errors->get('full_name')" class="mt-2 dark:text-white" />
                    </div>
                    <div>
                        <label for="company"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.company_name') }}</label>
                        <input type="text" id="company" name="company"
                               class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light"
                               placeholder="Company LTD">
                        <x-input-error :messages="$errors->get('company')" class="mt-2 dark:text-white" />
                    </div>
                    <div>
                        <label for="email"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.company_email') }}</label>
                        <input type="email" id="email" name="email"
                               class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light"
                               placeholder="name@yourcompany.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 dark:text-white" />
                    </div>
                @else
                    <label for="full_name"
                           class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.full_name') }}</label>
                    <input type="hidden" name="full_name"
                           value="{{ \Illuminate\Support\Facades\Auth::user()->first_name . ' ' . \Illuminate\Support\Facades\Auth::user()->last_name}}">
                    <x-input-error :messages="$errors->get('full_name')" class="mt-2 dark:text-white" />

                    @if(\Illuminate\Support\Facades\Auth::user()->company !== null)
                        <input type="hidden" name="company"
                               value="{{ \Illuminate\Support\Facades\Auth::user()->company->name }}">
                    @else
                        <div>
                            <label for="company"
                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.company_name') }}</label>
                            <input type="text" id="company" name="company"
                                   class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light"
                                   placeholder="{{ __('contact.full_name') }}">
                            <x-input-error :messages="$errors->get('company')" class="mt-2 dark:text-white" />
                        </div>
                    @endif
                    <input type="hidden" name="email" value="{{ \Illuminate\Support\Facades\Auth::user()->email }}">
                @endif
                <div>
                    <label for="subject"
                           class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.subject') }}</label>
                    <input type="text" id="subject" name="subject"
                           class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light"
                           placeholder="{{ __('contact.subject_example') }}">
                    <x-input-error :messages="$errors->get('subject')" class="mt-2 dark:text-white" />
                </div>
                <div class="sm:col-span-2">
                    <label for="message"
                           class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">{{ __('contact.your_message') }}</label>
                    <textarea id="message" name="message" rows="6"
                              class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg shadow-sm border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                              placeholder="{{ __('contact.message_example') }}"></textarea>
                    <x-input-error :messages="$errors->get('message')" class="mt-2 dark:text-white" />
                </div>
                <x-primary-button class="ml-4">
                    {{ __('contact.send') }}
                </x-primary-button>
            </form>
        </div>
    </section>
</x-guest-layout>
