<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6 ">

            @if(!empty($error))
                <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
                    <section class="bg-white dark:bg-gray-900">
                        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                            <h2 class="mb-4 text-3xl tracking-tight font-bold text-danger">{{ $error }}</h2>
                        </div>
                    </section>
                </div>
            @endif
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
                    'cards.dashboard.offerings',
                    [
                        'company' => $company,
                        'imagePath' => 'https://t4.ftcdn.net/jpg/05/42/82/29/240_F_542822957_OD6f7AGzx8eQ0mv3lvsvWHmHOR4ZDU7m.jpg',
                        ]
                    )

                @include(
                    'cards.dashboard.demands',
                    [
                        'company' => $company,
                        'imagePath' => 'https://t3.ftcdn.net/jpg/02/38/24/72/240_F_238247257_niBD3SDBCgoH8QT6SXq1YK7zxUjc8krm.jpg',
                        ]
                    )

                @include(
                    'cards.dashboard.leads',
                    [
                        'company' => $company,
                        'imagePath' => 'https://t4.ftcdn.net/jpg/05/32/83/77/240_F_532837703_kfEnuK8XBr3DGDU6kDPFwxC10JRNWrHC.jpg',
                        ]
                    )
                @include(
                    'cards.dashboard.add_credits',
                    [
                        'company' => $company,
                        'imagePath' => 'https://t3.ftcdn.net/jpg/05/98/59/38/240_F_598593879_SNPdqN2JRxyKrlJNWUGbz3yIQxc6BdqZ.jpg',
                        ]
                    )
                @include(
                    'cards.dashboard.purchases',
                    [
                        'company' => $company,
                        'imagePath' => 'https://t3.ftcdn.net/jpg/05/98/59/38/240_F_598593879_SNPdqN2JRxyKrlJNWUGbz3yIQxc6BdqZ.jpg',
                        ]
                    )

            </div>
        </div>
    </section>
</x-app-layout>
