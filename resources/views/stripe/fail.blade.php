<x-app-layout>
    @if ($errors->any())
        <h1>something went wrong: {{ $errors->first('error') }}</h1>
    @endif
</x-app-layout>
<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            @if ($errors->any())
                <div class="mx-auto max-w-screen-sm text-center">
                    <h1 class="mb-4 text-2xl tracking-tight font-extrabold lg:text-2xl text-primary-600 dark:text-primary-500">Whoops! Payment fail</h1>
                    <p class="mb-4 text-3xl tracking-tight font-bold text-red-500 md:text-4xl dark:text-white">Reason: {{ $errors->first('error') }}</p>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
