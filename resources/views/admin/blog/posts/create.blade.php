<x-app-layout>
    <section class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
        <div class="mx-auto max-w-2xl">
            <div class="bg-white/90 dark:bg-gray-800/90 rounded-3xl shadow-2xl border border-gray-200 dark:border-gray-700 px-8 py-10">
                <h2 class="mb-8 text-3xl md:text-4xl font-extrabold text-center text-gray-900 dark:text-white tracking-tight">
                    Create a new post
                </h2>
                <form action="{{ route('posts.store') }}" class="space-y-8" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label for="title"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Title</label>
                        <input type="text" name="title"
                               class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-600 dark:focus:border-blue-600"
                               placeholder="Post title" value="{{ old('title') }}">
                        @include('components.error', ['field' => 'title'])
                    </div>
                    <div>
                        <label for="summary"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">Description (optional)</label>
                        <textarea id="summary" name="summary" rows="4"
                                  class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg shadow-sm border border-gray-300 focus:ring-blue-600 focus:border-blue-600 p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-600 dark:focus:border-blue-600">{{ old('summary') }}</textarea>
                        @include('components.error', ['field' => 'summary'])
                    </div>
                    <div>
                        <label for="first_paragraph"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">First Paragraph (optional)</label>
                        <textarea id="first_paragraph" name="first_paragraph" rows="4"
                                  class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg shadow-sm border border-gray-300 focus:ring-blue-600 focus:border-blue-600 p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-600 dark:focus:border-blue-600">{{ old('first_paragraph') }}</textarea>
                        @include('components.error', ['field' => 'first_paragraph'])
                    </div>
                    <div>
                        <label for="second_paragraph"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">Second Paragraph (optional)</label>
                        <textarea id="second_paragraph" name="second_paragraph" rows="4"
                                  class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg shadow-sm border border-gray-300 focus:ring-blue-600 focus:border-blue-600 p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-600 dark:focus:border-blue-600">{{ old('second_paragraph') }}</textarea>
                        @include('components.error', ['field' => 'second_paragraph'])
                    </div>
                    <div>
                        <label for="Third_paragraph"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">Third Paragraph (optional)</label>
                        <textarea id="Third_paragraph" name="Third_paragraph" rows="4"
                                  class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg shadow-sm border border-gray-300 focus:ring-blue-600 focus:border-blue-600 p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-600 dark:focus:border-blue-600">{{ old('Third_paragraph') }}</textarea>
                        @include('components.error', ['field' => 'Third_paragraph'])
                    </div>
                    <div>
                        <label for="post_image"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Upload file</label>
                        <input id="post_image" name="post_image" type="file"
                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" />
                        <x-input-error :messages="$errors->get('post_image')" class="mt-2" />
                    </div>
                    <div class="flex justify-center">
                        <x-primary-button class="px-8 py-3 text-lg rounded-xl">
                            Save and go to article sections
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
