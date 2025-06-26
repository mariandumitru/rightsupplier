<form action="{{ route('language.switch') }}" method="POST" class="hidden sm:block">
    @csrf
    <select name="language" onchange="this.form.submit()"
            class="bg-transparent border-0 text-gray-500 dark:text-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-900">
        @foreach($codeToFlagMap as $code => $flag)
            <option value="{{ $code }}" {{ $sessionLanguage === $code ? 'selected' : '' }}>
                {{ $flag . ' ' . strtoupper($code) }}
            </option>
        @endforeach
    </select>
</form>
