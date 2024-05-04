@php
    $user = \Illuminate\Support\Facades\Auth::user();
        $codeToFlagMap = [
                    'en' => \Nnjeim\World\Models\Country::where('iso2', 'GB')->first()->emoji,
                    'ro' => \Nnjeim\World\Models\Country::where('iso2', 'RO')->first()->emoji,
                ];

                $codeToLanguageMap = [
                    'en' => 'English',
                    'ro' => 'Română',
                ];

                $flags = [];

                foreach ($codeToFlagMap as $code => $flag) {
                    $flags[$code] = $flag;
                }
@endphp

<div class="items-center bg-gray-50 rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700">
    <div id="filter-section-2">
        <div class="flex items-center">
            <form action="{{ route('settings.update') }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="user_id" value="{{ $user->id }}">
                <input type="hidden" name="name" value="language">
                <label>
                    <select name="value" onchange="this.form.submit()"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        <option>Change language</option>
                        @foreach($codeToLanguageMap as $code => $language)
                            <option
                                value="{{ $code }}" {{ session('language') === $code ? 'selected' : '' }} >{{ $flags[$code] . ' ' .$code }}</option>
                        @endforeach
                    </select>
                </label>
            </form>
        </div>
    </div>
</div>
