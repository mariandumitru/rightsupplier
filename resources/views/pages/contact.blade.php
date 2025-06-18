<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('contact.title') }}</h1>
            <p class="text-lg font-normal text-gray-500 lg:text-xl dark:text-gray-400 max-w-3xl mx-auto">
                {{ __('contact.subtitle') }}
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="bg-white dark:bg-gray-900 py-12 md:py-20">
        <div class="px-4 mx-auto max-w-screen-md">
            <!-- Form Card -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700">
                <form action="{{ route('contact-message.store') }}" class="space-y-6" method="POST">
                    @csrf
                    <input type="text" name="favourite_restaurant" class="hidden">

                    @guest
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="full_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.full_name') }}</label>
                                <input type="text" name="full_name" class="block w-full p-3 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="John Doe">
                                <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
                            </div>
                            <div>
                                <label for="company" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.company_name') }}</label>
                                <input type="text" name="company" class="block w-full p-3 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Company LTD">
                                <x-input-error :messages="$errors->get('company')" class="mt-2" />
                            </div>
                        </div>
                        <div>
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.company_email') }}</label>
                            <input type="email" name="email" class="block w-full p-3 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="name@yourcompany.com">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                    @endguest

                    @auth
                        <input type="hidden" name="full_name" value="{{ Auth::user()->first_name . ' ' . Auth::user()->last_name}}">
                        <input type="hidden" name="email" value="{{ Auth::user()->email }}">
                        @if(Auth::user()->company)
                            <input type="hidden" name="company" value="{{ Auth::user()->company->name }}">
                        @else
                            <div>
                                <label for="company" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.company_name') }}</label>
                                <input type="text" name="company" class="block w-full p-3 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Your Company Name">
                                <x-input-error :messages="$errors->get('company')" class="mt-2" />
                            </div>
                        @endif
                    @endauth

                    <div>
                        <label for="subject" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.subject') }}</label>
                        <input type="text" name="subject" class="block w-full p-3 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="{{ __('contact.subject_example') }}">
                        <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                    </div>

                    <div>
                        <label for="message" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">{{ __('contact.your_message') }}</label>
                        <textarea name="message" rows="6" class="block w-full p-3 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="{{ __('contact.message_example') }}"></textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>

                    <x-primary-button class="w-full justify-center py-3 text-base">
                        {{ __('contact.send') }}
                    </x-primary-button>
                </form>
            </div>
        </div>
    </section>
</x-guest-layout>
