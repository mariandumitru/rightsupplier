<x-mail-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="mx-auto max-w-screen-xl">
            <div class="mx-auto max-w-screen-md text-left mb-8 lg:mb-12">
                <h2 class="mb-4 text-xl md:text-2xl tracking-tight font-extrabold text-gray-900 dark:text-white">{{ __('signup_invitation.greeting') }},</h2>
            </div>
            <div class="mx-auto max-w-screen-md text-left mb-8 lg:mb-12">
                <h2 class="mb-4 md:text-xl tracking-tight font-extrabold text-gray-900 dark:text-white">{!! __('signup_invitation.title', ['link' => '<a href="https://www.rightsupplier.eu" class="text-blue-500 underline">RightSupplier</a>']) !!}</h2>
                <p class="mb-5 dark:text-gray-400">{{ __('signup_invitation.subtitle') }}</p>
                <p class="mb-5 dark:text-gray-400">{{ __('signup_invitation.description') }}</p>
            </div>
            <div class="mx-auto max-w-screen-md text-left mb-8 grid grid-cols-3 space-x-2">
                <div
                    class="px-2 flex flex-col mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-2 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 font-semibold">{{ __('signup_invitation.first_benefit.title') }}</h3>
                    <p class="text-gray-500 dark:text-gray-400">{{ __('signup_invitation.first_benefit.description') }}</p>
                </div>
                <div
                    class="px-2 flex flex-col mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-2 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 font-semibold">{{ __('signup_invitation.second_benefit.title') }}</h3>
                    <p class="text-gray-500 dark:text-gray-400">{{ __('signup_invitation.second_benefit.description') }}</p>
                </div>
                <div
                    class="px-2 flex flex-col mx-auto max-w-lg text-left text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-2 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-2 font-semibold">{{ __('signup_invitation.third_benefit.title') }}</h3>
                    <p class="text-gray-500 dark:text-gray-400">{{ __('signup_invitation.third_benefit.description') }}</p>
                </div>
            </div>
            <div class="px-2 m-4 mx-auto max-w-screen-md text-left mb-8 lg:mb-12">
                <p class="mb-5 dark:text-gray-400">{{ __('signup_invitation.occasion') }}</p>
                <p class="mb-5 dark:text-gray-400">{{ __('signup_invitation.quick_signup') }}</p>
                <p class="mb-5 dark:text-gray-400">{{ __('signup_invitation.need_help') }}</p>
            </div>
        </div>
    </section>
    <section class="bg-white dark:bg-gray-900">
        <div class="mx-auto max-w-screen-xl">
            <div class="px-2 m-4 mx-auto max-w-screen-md text-left mb-8 lg:mb-12">
                <p class="mb-1 font-light text-gray-700 dark:text-gray-400">{{ __('signup_invitation.signature.greeting') }},</p>
                <p class="mb-1 font-light text-gray-700 dark:text-gray-400">{{ __('signup_invitation.signature.from') }} RightSupplier</p>
                <p class="mb-1 font-light text-gray-700 dark:text-gray-400">{{ __('signup_invitation.signature.phone') }}</p>
                <p class="mb-1 font-light text-blue-500 underline dark:text-gray-400">
                    <a href="{{ route('pages.home') }}">{{ __('signup_invitation.signature.website') }}</a>
                </p>
                <a href="{{ route('pages.home') }}" class="flex items-center">
                    <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png"
                         class="w-12 h-12 md:w-36 md:h-36 m-0"
                         alt="RightSupplier Logo"
                    />
                </a>
            </div>
        </div>
    </section>
</x-mail-layout>
