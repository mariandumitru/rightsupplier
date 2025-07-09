<x-app-layout>
    <!-- Admin Blog Hero Section -->
    <section class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
        <div class="py-16 px-4 mx-auto max-w-screen-2xl text-center">
            <h1 class="mb-4 text-3xl md:text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">
                RS Blog Posts
            </h1>
            <a href="{{ route('posts.create') }}"
               class="inline-flex items-center mt-6 px-6 py-3 bg-green-600 hover:bg-green-700 text-white text-base font-semibold rounded-xl shadow transition focus:outline-none focus:ring-2 focus:ring-green-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create new post
            </a>
        </div>
    </section>

    <!-- Admin Blog Posts Grid -->
    <section class="bg-white dark:bg-gray-900 py-12 md:py-20">
        <div class="px-4 mx-auto max-w-screen-2xl">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($posts as $post)
                    <div
                        class="group block bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden transform hover:-translate-y-1 transition-transform duration-300 shadow-sm hover:shadow-xl">
                        <!-- Post Image -->
                        <div class="aspect-w-16 aspect-h-9">
                            <img class="w-full h-full object-cover"
                                 src="{{ url($post->image_url) }}"
                                 alt="Image for {{ $post->title }}">
                        </div>
                        <div class="p-4 md:p-5 flex flex-col h-full">
                            <h2 class="text-blue-500 dark:text-white text-base md:text-lg font-bold truncate group-hover:text-blue-700 dark:group-hover:text-blue-400 transition-colors">
                                {{ $post->title }}
                            </h2>
                            <p class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400 line-clamp-2">
                                {{ $post->summary }}
                            </p>
                            <div
                                class="mt-4 flex justify-between items-center text-xs text-gray-400 dark:text-gray-500">
                                <span>
                                    {{ $post->created_at->format('M d, Y') }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <img class="w-6 h-6 rounded-full" src="{{ url('images/rightsupplier_logo.png') }}"
                                         alt="RightSupplier" />
                                    RightSupplier
                                </span>
                            </div>
                            <div class="mt-5 flex flex-wrap gap-2">
                                <a href="{{ route('posts.edit', ['id' => $post->id]) }}"
                                   class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition">
                                    Edit Title & Paragraphs
                                </a>
                                <a href="{{ route('sections.index', ['postId' => $post->id]) }}"
                                   class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg transition">
                                    Edit Sections
                                </a>
                                <a href="{{ route('admin.posts.show', ['slug' => $post->slug]) }}"
                                   class="px-3 py-2 bg-gray-100 hover:bg-blue-50 text-blue-700 dark:text-blue-400 text-xs font-semibold rounded-lg transition flex items-center">
                                    Read more
                                    <svg class="ml-1 w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                              clip-rule="evenodd"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-12 md:mt-16">
                {{ $posts->links() }}
            </div>
        </div>
    </section>
</x-app-layout>
