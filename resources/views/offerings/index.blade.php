<x-app-layout>
    <div class="text-center mb-16">
        <h1 class="mb-4 text-3xl tracking-tight font-bold text-gray-900 dark:text-white">{{ __('messages.view_your_categories') }}</h1>
    </div>
    @if($offerings->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">{{ __('messages.offerings_list_empty') }}.</p>
                <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                    <a href="{{ route('categories.index') }}" class="text-blue-500 font-bold">
                        {{ __('messages.click_here') }}
                    </a>
                    {{ __('messages.and_add_more') }}.
                </p>
            </div>
        </section>
    @else
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 lg:mb-6 text-center text-gray-500 dark:text-gray-400 sm:text-xl">
                    <a href="{{ route('categories.index') }}"
                       class="text-blue-500 font-bold">
                        {{ __('messages.click_here') }}
                    </a>  {{ __('messages.and_add_more') }}.
                </p>
            </div>
        </section>

        @foreach($offerings as $categoryId => $categoryOfferings)
            @php $category = \App\Models\Category::find($categoryId); @endphp
            <div class="bg-white">
                <div class="mx-auto max-w-2xl lg:max-w-7xl mb-10">
                    <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ \Illuminate\Support\Facades\App::isLocale('ro') ? $category->name_ro : $category->name}}</h1>
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                        @foreach($categoryOfferings as $offering)
                            <div class="mb-6">
                                <div class="aspect-h-1 aspect-w-1 w-full rounded-md bg-gray-200 lg:aspect-none lg:h-80">
                                    <img src="{{ url($offering->subcategory->image_url) }}"
                                         alt="{{ $offering->subcategory->name }} image"
                                         class="h-full w-full object-cover object-center lg:h-full lg:w-full">
                                </div>
                                <div class="mt-4 flex justify-between">
                                    <div>
                                        <h3 class="text-md font-bold text-gray-700">
                                            {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $offering->subcategory->name_ro : $offering->subcategory->name }}
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-500">{{ $offering->subcategory->description ? __('categories.' . $offering->subcategory->description) : '' }}</p>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    @include('offerings._delete_modal')
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</x-app-layout>
