<x-guest-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">Maximize Your Reach with Flexible Credit Packages</h2>
                <p class="mb-5 font-light text-gray-500 sm:text-xl dark:text-gray-400">Invest in credits to connect with leads efficiently. Choose a package that suits your business needs and enjoy a seamless purchasing experience right here.</p>
            </div>
            <div class="space-y-8 lg:grid lg:grid-cols-3 sm:gap-6 xl:gap-10 lg:space-y-0">
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">Starter Pack</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">Get started with our Starter Pack – ideal for small-scale engagements.</p>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">Invest <span
                            class="font-bold">€10</span> and receive <span
                            class="font-bold">20 credits</span> to begin your lead acquisition journey. An economical option for emerging businesses looking to make initial connections.
                    </p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">Є10</span>
                        <span class="text-xl text-gray-500 dark:text-gray-400">/20 credits</span>
                    </div>
                    <button class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                            type="button">
                        <a href="{{ route('credits.checkout', ['price' => 10]) }}">Get 20 credits for 10 eur</a>
                    </button>
                </div>
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">Growth Pack</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">Scale up your outreach with our Growth Pack.</p>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">For just <span
                            class="font-bold">€20</span>, you'll gain <span
                            class="font-bold">50 credits</span>, giving your business the boost it needs and explore new opportunities. Perfect for growing businesses aiming to increase their market presence.
                    </p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">Є20</span>
                        <span class="text-gray-500 dark:text-gray-400">/50 credits</span>
                    </div>
                    <button class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                            type="button">
                        <a href="{{ route('credits.checkout', ['price' => 20]) }}">Get 50 credits for 20 eur</a>
                    </button>
                </div>
                <!-- Pricing Card -->
                <div
                    class="flex flex-col p-6 mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 text-2xl font-semibold">Pro Pack</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">Unleash the full potential of your network with our Pro Pack.</p>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">With an investment of <span
                            class="font-bold">€50</span>, you'll secure <span
                            class="font-bold">200 credits</span>, maximizing your ability to engage with a diverse range of leads. Designed for the proactive business ready to dominate the market.
                    </p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">Є50</span>
                        <span class="text-gray-500 dark:text-gray-400">/200 credits</span>
                    </div>
                    <button class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-6"
                            type="button">
                        <a href="{{ route('credits.checkout', ['price' => 50]) }}">Get 200 credits for 50 eur</a>
                    </button>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
