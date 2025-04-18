<x-app-layout>
    <section class="bg-white">
        <div class="container mx-auto text-center">
            <div class="grid grid-cols-2">
                <div class="p-2">
                    <a href="{{ route('leads.locked.index') }}">
                        <h1 class="text-gray-900 dark:text-white text-xs md:text-xl font-bold m-2 p-2">{{ __('lead.locked') }}</h1>
                        <img
                            src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/locked_lead.png"
                            alt="Feature 1" class="mb-2">
                    </a>
                </div>
                <div class="p-2">
                    <a href="{{ route('leads.unlocked.index') }}">
                        <h1 class="text-gray-900 dark:text-white text-xs md:text-xl font-bold m-2 p-2">{{ __('lead.unlocked') }}</h1>
                        <img
                            src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/dashboard/unlocked_lead.png"
                            alt="Feature 3" class="mb-2">
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
