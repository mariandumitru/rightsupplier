<x-guest-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            @include('categories._hero')
            <div class="grid md:grid-cols-2 gap-8">
                @foreach($categories as $category)
                    @livewire('category-card', ['category' => $category, 'isProductCategory' => true])
                    <!-- Note: Set isProductCategory based on your actual logic, this is just an example -->
                @endforeach
            </div>
        </div>
    </section>
</x-guest-layout>
