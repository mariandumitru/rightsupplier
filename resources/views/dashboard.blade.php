<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6 ">

            <div class="grid gap-8 mb-6 lg:mb-16 md:grid-cols-2">
                @include('cards.dashboard.account_details',
                        [
                            'title' => 'My account details',
                            'imagePath' => 'https://picsum.photos/id/445/200',
                        ]
                    )

            </div>
        </div>
    </section>
</x-app-layout>
