<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16">
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                    <h2 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">All our categories</h2>
                </div>
            </section>
            <section class="bg-white dark:bg-gray-900">
                <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md text-center">
                    <a href="{{ route('category.create') }}"
                       class="text-white bg-blue-500 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                        <h2 class="mb-4 tracking-tight font-bold text-gray-900 dark:text-white">Add new category</h2>
                    </a>
                </div>
            </section>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
                @foreach($categories as $category)
                    @if(request('is_demand') == 1)
                        <a href="{{ route('admin.demands.create', ['categoryId' => $category->id, 'companyId' => request('company_id')]) }}">
                            <h2 class="text-gray-900 dark:text-white text-xs md:text-xl font-medium md:font-bold m-2 p-2">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}</h2>
                            <img class="w-full h-auto object-cover" src="{{ url($category->image_url) }}"
                                 alt="image for {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}">
                        </a>
                    @elseif(request('is_offer') == 1)
                        <a href="{{ route('admin.offerings.create', ['categoryId' => $category->id, 'companyId' => request('company_id')]) }}">
                            <h1 class="text-gray-900 dark:text-white text-xs md:text-xl font-bold m-2 p-2">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}</h1>
                            <img class="w-full h-auto object-cover" src="{{ $category->image_url }}"
                                 alt="image for {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}" />
                        </a>
                    @else
                        <div
                            class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                            <a href="{{ route('category.show', ['slug' => $category->slug]) }}">
                                <h1 class="text-gray-900 dark:text-white md:text-xl sm:text-xs font-bold m-2 p-2">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}</h1>
                                <img class="w-full h-auto object-cover" src="{{ url($category->image_url) }}"
                                     alt="image for {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}">
                            </a>
                            <div class="flex">
                                <div class="m-1 md:m-3">
                                    @include('admin.categories._update_modal')
                                </div>
                                <div class="m-1 md:m-3">
                                    @include('admin.categories._delete_modal')
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
