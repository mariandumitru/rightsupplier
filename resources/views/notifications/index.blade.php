<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-5 px-5 mx-auto max-w-screen-xl lg:py-16">
            <div class="mb-10 relative overflow-x-auto shadow-md sm:rounded-lg">
                <section class="bg-white dark:bg-gray-900">
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('notifications.notifications') }}</p>
                    </div>
                </section>
                @if($notifications->count() === 0)
                    <div class="px-5 mx-auto max-w-screen-md">
                        <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('notifications.no_notifications') }}</p>
                    </div>
                @else
                    <table class="w-3/4 mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-5 py-3">
                                    {{ __('notifications.title') }}
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    {{ __('notifications.description') }}
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    {{ __('notifications.type') }}
                                </th>
                                <th scope="col" class="px-5 py-3">
                                    {{ __('common.date') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notifications as $notification)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="px-5 py-4">
                                        {{ __(sprintf('notifications.%s', $notification->title), ['name' => $user->first_name]) }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ __(sprintf('notifications.%s', strtolower(\Illuminate\Support\Str::slug($notification->description)))) }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ __(sprintf('notifications.%s', strtolower(\Illuminate\Support\Str::slug($notification->type)))) }}
                                    </td>
                                    <td class="px-5 py-4">
                                    {{ $notification->created_at?->diffForHumans() }}
                                </tr>
                            @endforeach
                            <div class="py-8 px-5 mx-auto max-w-screen-xl lg:py-16">
                                {{ $notifications->links() }}
                            </div>
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
