<x-guest-layout
    :metaDescription="$metaDescription ?? null"
    :metaKeywords="$metaKeywords ?? null"
    :metaTitle="$metaTitle ?? null"
    :ogImage="$ogImage ?? null"
    :ogUrl="$ogUrl ?? null"
>
    <main class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">

        <div class="mx-auto max-w-7xl px-4 md:px-8 flex flex-col md:flex-row gap-10">
            {{-- MAIN BLOG CONTENT --}}
            <div class="w-full md:w-2/3">

                <div
                    class="bg-white dark:bg-gray-800/80 rounded-3xl shadow-xl border border-gray-200 dark:border-gray-700 mb-10 px-6 py-8">
                    <div class="flex items-center gap-4 mb-6">
                        <img class="h-14 rounded-full bg-white border border-gray-200 dark:border-gray-700"
                             src="{{ url('images/logo.png') }}" alt="RightSupplier">
                        <div>
                            <div class="text-lg font-semibold text-gray-900 dark:text-white">RightSupplier</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $post->created_at->format('M d, Y') }}
                            </div>
                        </div>
                    </div>
                    @if($post->image_url)
                        <div
                            class="mb-6 rounded-2xl overflow-hidden shadow border border-gray-100 dark:border-gray-700">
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

                <article>
                    @if($post->first_paragraph)
                        <section
                            class="bg-white dark:bg-gray-800 rounded-2xl shadow mb-10 px-6 py-2 border border-gray-100 dark:border-gray-800">
                            <p class="text-gray-700 dark:text-gray-300 text-lg">{!! $post->first_paragraph !!}</p>
                        </section>
                    @endif

                    @if($post->second_paragraph)
                        <section
                            class="bg-white dark:bg-gray-800 rounded-2xl shadow mb-10 px-6 py-2 border border-gray-100 dark:border-gray-800">
                            <p class="text-gray-700 dark:text-gray-300 text-lg">{!! $post->second_paragraph !!}</p>
                        </section>
                    @endif

                    @if($post->third_paragraph)
                        <section
                            class="bg-white dark:bg-gray-800 rounded-2xl shadow mb-10 px-6 py-2 border border-gray-100 dark:border-gray-800">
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
                            <h2 class="text-2xl font-bold text-blue-800 dark:text-blue-200 mb-3">{{ __('blog.conclusion') }}</h2>
                            <p class="text-blue-900 dark:text-blue-100 text-lg">{!! $post->conclusion !!}</p>
                        </section>
                    @endif
                </article>

                {{-- Mobile: Recent Posts and Subscribe (below content) --}}
                <div class="block md:hidden mt-12 space-y-10">
                    @if(isset($recentPosts) && $recentPosts->count())
                        <div>
                            <h3 class="text-lg font-bold mb-2">Articole recente</h3>
                            <ul>
                                @foreach($recentPosts as $recent)
                                    <li class="mb-4">
                                        <a href="{{ route('blog.posts.show', $recent->slug) }}"
                                           class="flex items-center gap-3 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 hover:bg-blue-50 dark:hover:bg-gray-700 transition">
                                            <img src="{{ $recent->image_url }}"
                                                 alt="{{ $recent->title }}"
                                                 class="w-16 h-16 object-cover rounded-l-xl flex-shrink-0" />
                                            <span
                                                class="text-blue-700 dark:text-blue-300 font-medium text-base line-clamp-2 pr-2">{{ $recent->title }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                            <a href="{{ route('blog.posts.index') }}"
                               class="inline-block mt-2 text-xs text-gray-500 hover:text-blue-600">
                                {{ __('blog.see_all') }} →
                            </a>
                        </div>
                    @endif
                    {{-- Subscribe box, optional --}}
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4">
                        <form method="POST" action="{{ route('store.newsletter.subscriber') }}">
                            @csrf
                            <label for="email"
                                   class="block text-sm font-semibold mb-2">Primește articole noi pe email</label>
                            <div class="flex gap-2">
                                <input name="email" type="email" required placeholder="Emailul tău"
                                       class="flex-1 rounded-lg border-gray-300 p-2 text-sm" />
                                <button type="submit"
                                        class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                    Abonează-te
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Related posts (future-proof, safe to leave as-is) --}}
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

            {{-- SIDEBAR (Desktop only) --}}
            <aside class="hidden md:block w-1/3 space-y-10">
                @if(isset($recentPosts) && $recentPosts->count())
                    <div>
                        <h3 class="text-xl font-bold mb-4">{{ __('blog.see_recent') }}</h3>
                        <ul>
                            @foreach($recentPosts as $recent)
                                <li class="mb-6">
                                    <a href="{{ route('blog.posts.show', $recent->slug) }}"
                                       class="flex items-center gap-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 hover:bg-blue-50 dark:hover:bg-gray-700 transition p-2">
                                        <img src="{{ $recent->image_url }}"
                                             alt="{{ $recent->title }}"
                                             class="w-20 h-20 object-cover rounded-xl flex-shrink-0" />
                                        <span
                                            class="text-blue-700 dark:text-blue-300 font-medium text-base line-clamp-2 pr-2">
                                            {{ $recent->title }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('blog.posts.index') }}"
                           class="inline-block mt-4 text-sm text-gray-500 hover:text-blue-600">
                            {{ __('blog.see_all') }} →
                        </a>
                    </div>

                @endif

                {{-- Subscribe box --}}
                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4">
                    <form method="POST" action="{{ route('store.newsletter.subscriber') }}">
                        @csrf
                        <label for="email"
                               class="block text-sm font-semibold mb-2">{{ __('newsletter.stay_up_to_date') }}</label>
                        <div class="flex gap-2">
                            <input name="email" type="email" required
                                   placeholder="{{ __('newsletter.enter_your_email') }}"
                                   class="flex-1 rounded-lg border-gray-300 p-2 text-sm" />
                            <button type="submit"
                                    class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                {{ __('newsletter.subscribe') }}
                            </button>
                        </div>
                    </form>
                </div>
            </aside>
        </div>
    </main>
</x-guest-layout>
