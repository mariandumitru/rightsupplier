<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6 ">

            <div class="grid gap-8 mb-6 lg:mb-16 md:grid-cols-2">
                @include('cards.dashboard.company',
                        [
                            'mccs' => $mccs,
                            'company' => $company,
                            'title' => $company->name ?? null,
                            'imagePath' => 'https://t4.ftcdn.net/jpg/04/39/09/07/240_F_439090796_iVro0ZBHJOt2Q1hSdHkoUJzSygtmRVt0.jpg',
                            'email' => $company->email ?? null,
                            'phone' => $company->phone ?? null,
                            'admin' => $user->getFullName(),
                            'description' => $company->description ?? '',
                        ]
                    )

                @include(
                    'cards.dashboard.my_products_and_services',
                    [
                        'company' => $company,
                        'imagePath' => 'https://t4.ftcdn.net/jpg/05/63/60/13/240_F_563601340_VYINZyJUj34CNwPRHmDmsYCTzf0IGtq6.jpg',
                        ]
                    )

            </div>
        </div>
    </section>
</x-app-layout>
