<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                    @if(request('is_demand') == 1)
                        <h2 class="mb-4 text-xs md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('categories.update_demand') }}:</h2>
                        <div class="bg-green-50">
                            <h3 class="mb-4 text-xs md:text-2xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('categories.click_on_demand_category') }}</h3>
                        </div>
                    @else
                        <h2 class="mb-4 text-xs md:text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('categories.update_offer') }}:</h2>
                        <div class="bg-green-50">
                            <h3 class="mb-4 text-xs md:text-2xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('categories.click_on_offer_category') }}</h3>
                        </div>
                    @endif
                </div>
            </section>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-8">
                @foreach($allCategories as $category)
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        @if(request('is_demand') == 1)
                            <a href="{{ route('admin.demands.create', ['categoryId' => $category->id, 'companyId' => $companyId]) }}">
                                <h2 class="text-gray-900 dark:text-white text-xs md:text-xl font-medium md:font-bold m-2 p-2">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}</h2>
                                <img class="w-full h-auto object-cover" src="{{ url($category->image_url) }}"
                                     alt="image for {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}">
                            </a>
                        @else
                            <a href="{{ route('admin.offerings.create', ['categoryId' => $category->id, 'companyId' => $companyId]) }}">
                                <h1 class="text-gray-900 dark:text-white text-xs md:text-xl font-bold m-2 p-2">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}</h1>
                                <img class="w-full h-auto object-cover" src="{{ $category->image_url }}"
                                     alt="image for {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}" />
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
