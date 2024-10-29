<x-guest-layout>
    <section class="py-16 bg-white">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl font-bold mb-10">{{ __('messages.how_it_works') }}?</h1>
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="p-6">
                    <a href="{{ route('how_it_works.buyers') }}">
                        <img
                            src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/how_it_works/horeca_owner_1.webp"
                            alt="Feature 1" class="mb-6">
                    </a>
                </div>
                <div class="p-6">
                    <a href="{{ route('how_it_works.sellers') }}">
                        <img
                            src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/how_it_works/supplier.webp"
                            alt="Feature 3" class="mb-6">
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
