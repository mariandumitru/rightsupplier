<x-app-layout>
    @include('admin.leads._header', ['company' => $company])
    @if($leads->count() === 0)
        <section class="bg-white dark:bg-gray-900">
            <div class="py-8 lg:py-16 px-4 mx-auto max-w-screen-md">
                <p class="mb-6 font-extrabold text-center text-red-500 dark:text-gray-400 sm:text-xl">
                    {{ __('messages.no_opportunities') }}
                </p>
            </div>
        </section>
    @else
        <div class="overflow-x-auto px-4 lg:px-8 py-8">
            <table class="w-full text-sm text-left text-gray-700 dark:text-gray-300">
                <thead class="text-xs uppercase bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                    <tr>
                        <th class="px-4 py-3">{{ __('lead.subcategories') }}</th>
                        <th class="px-4 py-3">{{ __('lead.subcategories_count') }}</th>
                        <th class="px-4 py-3">{{ __('lead.price') }}</th>
                        <th class="px-4 py-3">{{ __('lead.address') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leads as $lead)
                        @php
                            $subcategories = $lead->demands->pluck('subcategory')->unique();
                            $names = $subcategories->map(function ($subcategory) {
                                return Illuminate\Support\Facades\App::isLocale('ro') ? $subcategory->name_ro : $subcategory->name;
                            })->implode(' - ');
                        @endphp
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-4 py-3">{{ $names }}</td>
                            <td class="px-4 py-3">{{ $lead->demands->count() }}</td>
                            <td class="px-4 py-3">€{{ $lead->price }} {{ __('lead.or') }} {{ $lead->price }} {{ strtolower( __('lead.credits')) }}</td>
                            <td class="px-4 py-3">
                                @if($lead->buyer?->address)
                                    {{ $lead->buyer?->address?->country }},
                                    {{ $lead->buyer?->address?->state }},
                                    {{ $lead->buyer?->address?->city }},
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-4 py-3 text-right">
                                <button data-collapse-toggle="demands-{{ $lead->id }}" type="button"
                                        class="text-blue-600 hover:underline font-medium text-sm">
                                    {{ __('lead.view_demands') }}
                                </button>
                            </td>
                        </tr>

                        <tr id="demands-{{ $lead->id }}" class="hidden bg-gray-50 dark:bg-gray-900">
                            <td colspan="6" class="px-4 py-4">
                                <table class="w-full text-sm text-gray-700 dark:text-gray-300">
                                    <thead>
                                        <tr class="text-xs uppercase bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200">
                                            <th class="px-4 py-2">{{ __('lead.subcategory') }}</th>
                                            <th class="px-4 py-2">{{ __('lead.comment') }}</th>
                                            <th class="px-4 py-2">{{ __('lead.min_quantity') }}</th>
                                            <th class="px-4 py-2">{{ __('lead.added_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lead->demands as $demand)
                                            <tr class="border-b border-gray-200 dark:border-gray-600">
                                                <td class="px-4 py-2">
                                                    {{ \Illuminate\Support\Facades\App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }}
                                                </td>
                                                <td class="px-4 py-2 italic">{{ $demand->description }}</td>
                                                <td class="px-4 py-2">{{ $demand->quantity ?? '-' }}</td>
                                                <td class="px-4 py-2">
                                                    {{ $demand->updated_at?->diffForHumans() ?? $demand->created_at?->diffForHumans() }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>

            <div class="py-8">
                {{ $leads->links() }}
            </div>
        </div>
    @endif
</x-app-layout>
