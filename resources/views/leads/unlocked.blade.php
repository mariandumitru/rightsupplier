<x-app-layout>
    @include('leads._header')
    <div class="overflow-x-auto px-4 lg:px-8 py-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('messages.explore_opportunities') }}</h2>

        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs uppercase bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                <tr>
                    <th scope="col" class="px-4 py-3">{{ __('lead.contact_person') }}</th>
                    <th scope="col" class="px-4 py-3">{{ __('lead.name') }}</th>
                    <th scope="col" class="px-4 py-3">{{ __('lead.locations') }}</th>
                    <th scope="col" class="px-4 py-3">{{ __('lead.email') }}</th>
                    <th scope="col" class="px-4 py-3">{{ __('lead.phone') }}</th>
                    <th scope="col" class="px-4 py-3">{{ __('lead.address') }}</th>
                    <th scope="col" class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($leads as $lead)
                    @if($lead->status === 'unlocked')
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-4 py-3">{{ $lead->buyer->user->getFullName() }}</td>
                            <td class="px-4 py-3">{{ $lead->buyer->name }}</td>
                            <td class="px-4 py-3">{{ $lead->buyer->locations ?? '-'}}</td>
                            <td class="px-4 py-3">{{ $lead->buyer->email }}</td>
                            <td class="px-4 py-3">{{ $lead->buyer->phone }}</td>
                            <td class="px-4 py-3">
                                @if($lead->buyer?->address)
                                    {{ $lead->buyer?->address?->country }},
                                    {{ $lead->buyer?->address?->state }},
                                    {{ $lead->buyer?->address?->city }},
                                    {{ $lead->buyer?->address?->address }}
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
                            <td colspan="7" class="px-4 py-4">
                                <div class="overflow-x-auto">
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
                                                        {{ App::isLocale('ro') ? $demand->subcategory->name_ro : $demand->subcategory->name }}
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
                                </div>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
