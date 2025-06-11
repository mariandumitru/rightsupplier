<x-guest-layout :metaTitle="$metaTitle" :metaDescription="$metaDescription" :metaKeywords="$metaKeywords">
    <div class="bg-gradient-to-br from-blue-600 via-blue-500 to-sky-400 text-white pb-24">
        <!-- HERO SECTION -->
        <section class="pt-32 md:pt-40 text-center">
            <div class="max-w-3xl mx-auto px-4">
                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight drop-shadow mb-6">
                    Find <span class="text-yellow-300">Suppliers</span> for Your HoReCa Business. <br>No Spam. No Waste.
                </h1>
                <p class="text-xl md:text-2xl font-medium mb-10 drop-shadow">
                    RightSupplier connects serious buyers with quality suppliers.<br>
                    No middlemen. No nonsense. Just business done right.
                </p>
                <div class="flex justify-center gap-4 mb-16">
                    @if(\Illuminate\Support\Facades\Auth::check())
                        <a href="{{ route('pages.dashboard') }}"
                           class="bg-white text-blue-700 font-bold px-8 py-4 rounded-2xl shadow-xl text-lg hover:bg-blue-50 transition">
                            {{ __('messages.go_to_dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="bg-white text-blue-700 font-bold px-8 py-4 rounded-2xl shadow-xl text-lg hover:bg-blue-50 transition">
                            {{ __('messages.get_started') }}
                        </a>
                    @endif
                </div>
                <!-- Trust Bar (NEW) -->
                <div class="flex justify-center gap-6 opacity-80">
                    <img src="/img/logos/forbes.svg" alt="As seen on Forbes" class="h-8">
                    <img src="/img/logos/producthunt.svg" alt="ProductHunt" class="h-8">
                    <img src="/img/logos/capterra.svg" alt="Capterra" class="h-8">
                    <span class="font-bold text-yellow-200">4.9/5 rating</span>
                </div>
            </div>
        </section>
    </div>

    <!-- Feature Cards Section -->
    <section class="bg-white py-20">
        <div class="max-w-5xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-16 text-gray-900">
                Why RightSupplier?
            </h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gray-50 rounded-2xl p-8 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center justify-center mb-6">
                        <svg class="h-10 w-10 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path d="M3 7v4a9 9 0 0018 0V7M3 7a9 9 0 0118 0M3 7V5a2 2 0 012-2h14a2 2 0 012 2v2"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Serious Buyers Only</h3>
                    <p class="text-gray-600">No spam. All requests are pre-verified, so you only get quality leads.</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-8 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center justify-center mb-6">
                        <svg class="h-10 w-10 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path d="M7 8h10M7 12h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Private & Safe</h3>
                    <p class="text-gray-600">Your details remain private until you’re ready. Total control over what you share.</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-8 shadow-md hover:shadow-lg transition">
                    <div class="flex items-center justify-center mb-6">
                        <svg class="h-10 w-10 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path d="M12 20h9"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Instant Access</h3>
                    <p class="text-gray-600">Suppliers get notified instantly. Deals close faster, and you save days of back-and-forth.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Simple CTA / Signup Section -->
    <section class="py-20 bg-gradient-to-r from-sky-500 to-blue-600 text-white">
        <div class="max-w-2xl mx-auto text-center px-4">
            <h2 class="text-3xl md:text-4xl font-bold mb-8">Ready to cut the noise?</h2>
            <p class="text-xl mb-10">Join the platform trusted by <span
                    class="font-bold">hundreds</span> of HoReCa pros.<br>Getting started takes less than 2 minutes.</p>
            @if(\Illuminate\Support\Facades\Auth::check())
                <a href="{{ route('pages.dashboard') }}"
                   class="bg-white text-blue-700 font-bold px-8 py-4 rounded-2xl shadow-xl text-lg hover:bg-blue-100 transition">
                    {{ __('messages.go_to_dashboard') }}
                </a>
            @else
                <a href="{{ route('register') }}"
                   class="bg-white text-blue-700 font-bold px-8 py-4 rounded-2xl shadow-xl text-lg hover:bg-blue-100 transition">
                    {{ __('messages.get_started') }}
                </a>
            @endif
        </div>
    </section>
</x-guest-layout>
