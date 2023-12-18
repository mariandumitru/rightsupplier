<x-guest-layout>
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">

        <!-- Hero Carousel Section -->
        <section class="relative md:h-96">
            <div x-data="{ slide: 0, slides: 3, interval: 5000 }"
                 x-init="setInterval(() => slide = (slide + 1) % slides, interval)"
                 class="relative h-full">
                <div x-show="slide === 0" class="absolute w-full h-full bg-cover bg-center" style="background-image: url('https://t4.ftcdn.net/jpg/04/88/18/13/240_F_488181320_BEwfft7Sqj1z0PS103Yd3nOex7HgQrE9.jpg');"></div>
                <div x-show="slide === 1" class="absolute w-full h-full bg-cover bg-center" style="background-image: url('https://t4.ftcdn.net/jpg/00/82/18/35/240_F_82183529_6K56lrJflxV6mw5Y26Lju8f1ry72I6dE.jpg');"></div>
                <div x-show="slide === 2" class="absolute w-full h-full bg-cover bg-center" style="background-image: url('https://t4.ftcdn.net/jpg/04/60/08/95/240_F_460089564_PvQe4Z8cLJTQzpHbYrlFOH0zsUr0r6ZO.jpg');"></div>
                <div class="absolute inset-0 bg-black opacity-50"></div>
                <div class="relative z-10 text-white text-center p-10">
                    <h1 class="text-4xl md:text-6xl font-bold mb-6">The Ultimate Supplier Matchmaker for HoReCa</h1>
                    <p class="text-lg md:text-xl mb-8">Discover, connect, and collaborate with the best suppliers tailored to your unique needs.</p>
                    <a href="{{ route('register') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full">Get Started Today</a>
                </div>
            </div>
        </section>


        <!-- Features Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto text-center">
                <h2 class="text-3xl font-bold mb-10">{{ __('messages.why_choose_platform') }}?</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <div class="p-6">
                        <img
                            src="https://t4.ftcdn.net/jpg/03/33/59/87/240_F_333598711_MuYX5QoMOiEqJKSko4tFyckzad7d0LCC.jpg"
                            alt="Feature 1" class="mb-6">
                        <h3 class="text-xl font-bold mb-4">Efficient Matchmaking</h3>
                        <p>Our algorithms ensure that you connect with suppliers who match your exact requirements.</p>
                    </div>
                    <div class="p-6">
                        <img
                            src="https://t3.ftcdn.net/jpg/04/52/15/64/240_F_452156472_UaG5j7urqThgJTFGu1ykyh5Dh9BpCVfn.jpg"
                            alt="Feature 2" class="mb-6">
                        <h3 class="text-xl font-bold mb-4">{{ __('messages.diverse_network') }}</h3>
                        <p>Access a vast network of suppliers spanning across various categories tailored for HoReCa.</p>
                    </div>
                    <div class="p-6">
                        <img
                            src="https://t4.ftcdn.net/jpg/03/13/64/05/240_F_313640522_b1M7VSVBTfmqUOhfPwV5TYSk4GzQWL8y.jpg"
                            alt="Feature 3" class="mb-6">
                        <h3 class="text-xl font-bold mb-4">Streamlined Collaboration</h3>
                        <p>Seamless communication tools ensure smooth collaboration with your chosen suppliers.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-16 bg-blue-600 text-white">
            <div class="container mx-auto text-center">
                <h2 class="text-3xl font-bold mb-10">Ready to transform your HoReCa business?</h2>
                <p class="text-xl mb-8">Join our platform and connect with the perfect suppliers today.</p>
                <a href="{{ route('register') }}"
                   class="bg-white hover:bg-gray-200 text-blue-600 font-bold py-2 px-4 rounded-full">Get Started</a>
            </div>
        </section>
    </div>
</x-guest-layout>
