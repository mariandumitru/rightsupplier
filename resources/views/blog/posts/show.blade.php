<x-guest-layout
    :metaDescription="$metaDescription ?? null"
    :metaKeywords="$metaKeywords ?? null"
    :metaTitle="$metaTitle ?? null"
    :ogImage="$ogImage ?? null"
    :ogUrl="$ogUrl ?? null"
>
    <main class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">

        <div class="mx-auto max-w-3xl md:max-w-4xl px-4">

            <!-- META & HERO BLOCK -->
            <div
                class="bg-white dark:bg-gray-800/80 rounded-3xl shadow-xl border border-gray-200 dark:border-gray-700 mb-10 px-6 py-8">
                <div class="flex items-center gap-4 mb-6">
                    <img class="w-14 h-14 rounded-full bg-white border border-gray-200 dark:border-gray-700"
                         src="{{ url('images/rightsupplier_logo.png') }}" alt="RightSupplier">
                    <div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-white">RightSupplier</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $post->created_at->format('M d, Y') }}
                        </div>
                    </div>
                </div>
                @if($post->image_url)
                    <div class="mb-6 rounded-2xl overflow-hidden shadow border border-gray-100 dark:border-gray-700">
                        <img src="{{ $post->image_url }}"
                             alt="{{ $post->title }} | {{ $metaKeywords ?? '' }}"
                             class="w-full h-72 object-cover" />
                    </div>
                @endif
                <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-4 leading-tight">
                    {{ $post->title }}
                </h1>
                @if($post->summary)
                    <div
                        class="bg-blue-50 dark:bg-blue-900/30 rounded-xl p-4 mb-4 text-lg text-blue-900 dark:text-blue-100 font-medium border-l-4 border-blue-600 dark:border-blue-400">
                        {!! $post->summary !!}
                    </div>
                @endif
            </div>

            <!-- MAIN CONTENT BLOCKS -->
            <article>
                @if($post->first_paragraph)
                    <section
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow mb-10 px-6 py-6 border border-gray-100 dark:border-gray-800">
                        <p class="text-gray-700 dark:text-gray-300 text-lg">{!! $post->first_paragraph !!}</p>
                    </section>
                @endif

                @if($post->second_paragraph)
                    <section
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow mb-10 px-6 py-6 border border-gray-100 dark:border-gray-800">
                        <p class="text-gray-700 dark:text-gray-300 text-lg">{!! $post->second_paragraph !!}</p>
                    </section>
                @endif

                @if($post->third_paragraph)
                    <section
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow mb-10 px-6 py-6 border border-gray-100 dark:border-gray-800">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Sfaturi pentru {{ $post->title }}</h2>
                        <p class="text-gray-700 dark:text-gray-300 text-lg">{!! $post->third_paragraph !!}</p>
                    </section>
                @endif

                @foreach($post->sections as $section)
                    <section
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow mb-10 px-6 py-6 border border-gray-100 dark:border-gray-800">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">{!! $section->title !!}</h2>
                        <p class="text-gray-700 dark:text-gray-300 text-lg">{!! $section->content !!}</p>
                    </section>
                @endforeach

                @if($post->conclusion)
                    <section
                        class="bg-blue-50 dark:bg-blue-900/40 rounded-2xl shadow-lg px-6 py-8 border-l-4 border-blue-600 dark:border-blue-400 mb-10">
                        <h2 class="text-2xl font-bold text-blue-800 dark:text-blue-200 mb-3">{{ __('Conclusion') }}</h2>
                        <p class="text-blue-900 dark:text-blue-100 text-lg">{!! $post->conclusion !!}</p>
                    </section>
                @endif
            </article>

            <!-- RELATED POSTS -->
            @if(isset($relatedPosts) && $relatedPosts->count())
                <div class="mt-16">
                    <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">{{ __('Related articles') }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedPosts as $related)
                            <a href="{{ route('blog.posts.show', $related->slug) }}"
                               class="group block bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden transform hover:-translate-y-1 transition-transform duration-300 shadow-sm hover:shadow-xl">
                                <div class="aspect-w-16 aspect-h-9">
                                    <img class="w-full h-full object-cover"
                                         src="{{ url($related->image_url) }}"
                                         alt="Image for {{ $related->title }}">
                                </div>
                                <div class="p-4">
                                    <h3 class="text-blue-500 dark:text-white text-lg font-bold group-hover:text-blue-700 dark:group-hover:text-blue-400 transition-colors truncate">{{ $related->title }}</h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 line-clamp-2">{{ $related->summary }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </main>
</x-guest-layout>
