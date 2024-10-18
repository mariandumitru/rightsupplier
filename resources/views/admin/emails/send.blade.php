<x-guest-layout>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
            <div class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        Send emails
                    </h1>
                    @if(session('message'))
                        <div class="alert alert-info">
                            {{ session('message') }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        Send emails
                    </h1>
                    <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('emails.send') }}">
                        @csrf
                        <label>
                            <select name="language"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                @foreach($codeToLanguageMap as $code => $language)
                                        <option value="{{ $code }}">
                                            {{ $flags[$code] . ' ' . $code }}
                                        </option>
                                @endforeach
                            </select>
                        </label>
                        <div>
                            <x-input-label for="emails" value="Insert emails separated by comma" />
                            <textarea id="emails" name="emails" rows="4"
                                      class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            ></textarea>
                            <x-input-error :messages="$errors->get('emails')" class="mt-2" />
                        </div>
                        <x-primary-button class="ml-4">
                            Send
                        </x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
