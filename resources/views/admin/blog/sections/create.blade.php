<x-app-layout>
    <section class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
        <div class="mx-auto max-w-2xl">
            <div
                class="bg-white/90 dark:bg-gray-800/90 rounded-3xl shadow-2xl border border-gray-200 dark:border-gray-700 px-8 py-10">
                <h2 class="mb-8 text-3xl md:text-4xl font-extrabold text-center text-gray-900 dark:text-white tracking-tight">
                    Add Sections
                </h2>
                <form action="{{ route('sections.store') }}" class="space-y-8" method="POST">
                    @csrf
                    <input type="hidden" name="post_id" value="{{ $post->id }}">
                    @for ($i = 0; $i < 5; $i++)
                        <div
                            class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700 last:border-none last:mb-0 last:pb-0">
                            <div>
                                <label for="sections[{{ $i }}][title]"
                                       class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                    Title for Section #{{ $i + 1 }}
                                </label>
                                <input type="text" name="sections[{{ $i }}][title]"
                                       class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-600 dark:focus:border-blue-600"
                                       placeholder="Enter title" value="{{ old("sections.$i.title") }}">
                                @include('components.error', ['field' => "sections[$i][title]"])
                            </div>
                            <div class="mt-4">
                                <label for="sections[{{ $i }}][content]"
                                       class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">
                                    Content for Section #{{ $i + 1 }}
                                </label>
                                <textarea id="sections[{{ $i }}][content]" name="sections[{{ $i }}][content]" rows="6"
                                          class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg shadow-sm border border-gray-300 focus:ring-blue-600 focus:border-blue-600 p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-600 dark:focus:border-blue-600">{{ old("sections.$i.content") }}</textarea>
                                @include('components.error', ['field' => "sections[$i][content]"])
                            </div>
                        </div>
                    @endfor
                    <div class="flex justify-center">
                        <x-primary-button class="px-8 py-3 text-lg rounded-xl">
                            Save and go to conclusion
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
