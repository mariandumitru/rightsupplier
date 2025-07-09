<x-app-layout>
    <section class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
        <div class="mx-auto max-w-2xl">
            <div class="bg-white/90 dark:bg-gray-800/90 rounded-3xl shadow-2xl border border-gray-200 dark:border-gray-700 px-8 py-10">
                <h2 class="mb-8 text-3xl md:text-4xl font-extrabold text-center text-gray-900 dark:text-white tracking-tight">
                    Add conclusion for post <span class="text-blue-600 dark:text-blue-300">{{ $post->title }}</span>
                </h2>
                <form action="{{ route('posts.store_conclusion') }}" class="space-y-8" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="id" value="{{ $post->id }}">
                    <div>
                        <label for="conclusion"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">Conclusion (optional)</label>
                        <textarea id="conclusion" name="conclusion" rows="6"
                                  class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg shadow-sm border border-gray-300 focus:ring-blue-600 focus:border-blue-600 p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-600 dark:focus:border-blue-600"></textarea>
                        @include('components.error', ['field' => 'conclusion'])
                    </div>
                    <div class="flex justify-center">
                        <x-primary-button class="px-8 py-3 text-lg rounded-xl">
                            Save conclusion
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
