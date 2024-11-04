<section class="bg-white dark:bg-gray-900 py-5">
    <div class="px-4 mx-auto max-w-screen-xl">
        <section class="bg-white dark:bg-gray-900">
            <div class="py-5 px-4 mx-auto max-w-screen-md text-center">
                <h1 class="mb-4 text-xs md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('landing.video') }}</h1>
            </div>
        </section>
        <section class="bg-white dark:bg-gray-900">
            <video class="w-full h-4/6 max-w-full border-4 border-yellow-400 rounded-lg" autoplay muted loop playsinline>
                <source src="{{ url('videos/tutorial.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>

        </section>
    </div>
</section>
