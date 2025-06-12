@php use Illuminate\Support\Facades\Auth; @endphp
<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                    <h1 class="mb-4 text-sm md:text-3xl text-center tracking-tight font-extrabold text-gray-900 dark:text-white">{{ App::isLocale('ro') ? $category->name_ro : $category->name }}</h1>
                    <a href="{{ route('demand_categories') }}"
                       class="mr-4 text-white bg-blue-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 md:px-5 py-1 md:py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        {{ __('categories.go_to_all_categories') }}
                    </a>
                </div>
            </section>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-2 md:gap-8">
                @foreach($category->subcategories as $subcategory)
                    @if(Auth::check())
                        @include('demands._auth_subcategories', ['subcategory' => $subcategory])
                    @else
                        @include('demands._guest_subcategories', ['subcategory' => $subcategory])
                    @endif
                @endforeach
            </div>

        </div>
    </section>
    @include(
        'pending_subcategories.create_for_demand',
        ['type' => 'demand', 'companyId' => $company->id ?? null, 'categoryId' => $category->id]
    )
</x-app-layout>
