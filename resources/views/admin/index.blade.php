<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6 ">
            <div class="mx-auto max-w-screen-sm text-center mb-8 lg:mb-16">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">RightSupplier Admin dashboard</h2>
                <p class="font-light text-orange-300 lg:mb-16 sm:text-xl">This is where we push buttons to run the hospitality world</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-8">
                @include('admin._stats')
                {{--                @include('admin._clients')--}}
                {{--                @include('admin._suppliers')--}}
                @include('admin._users')
                @include('admin._campaigns')
                @include('admin._emails')
                @include('admin._messages')
                @include('admin._search_results')
                {{--                @include('admin._demands')--}}
                @include('admin._pending_subcategories')
                @include('admin._categories')
            </div>
        </div>
    </section>
</x-app-layout>
