<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">Explore your opportunities</h2>
            <h2 class="mb-4 text-xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">Available credits: {{ $company->credits }}</h2>
        </div>
    </section>
    @if($companiesWithCategories->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">No opportunities for the moment.</p>
            </div>
        </section>
    @else
        <div class="bg-white">
            @foreach($companiesWithCategories as $data)
                @include('leads._leads')
                @include('leads._payment_modal')
                @include('leads._purchase_with_credits_modal')
            @endforeach
        </div>
    @endif
    @include('leads._stripe_script')
</x-app-layout>
