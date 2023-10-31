<div>
    <div class="mb-6">
        <select wire:model.live="selectedCountry" name="country"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            <option value="{{ $user->country }}" selected>{{ $user->country ?? 'Choose a country'}}</option>
            @foreach($countries as $country)
                <option value="{{ $country->name }}" wire:key="item-{{ $country->id }}">{{ $country->name }}</option>
            @endforeach
        </select>
        @include('components.error', ['field' => 'country'])
    </div>

    @if (!is_null($selectedCountry))
        <div class="mb-6">
            <select wire:model.live="selectedState" name="state"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                <option value="{{ $user->state }}" selected>{{ $user->state ?? 'Choose a state'}}</option>
                @foreach($states as $state)
                    <option value="{{ $state->name }}" wire:key="item-{{ $state->id }}">{{ $state->name }}</option>
                @endforeach
            </select>
            @include('components.error', ['field' => 'state'])
        </div>
    @endif

    <div class="mb-6">
        <div class="col-md-6">
            <select wire:model="selectedCity"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    name="city">
                <option value="{{ $user->city }}" selected>{{ $user->city ?? 'Choose city'}}</option>
                @foreach($cities as $city)
                    <option value="{{ $city->name }}" wire:key="item-{{ $city->id }}">{{ $city->name }}</option>
                @endforeach
            </select>
            @include('components.error', ['field' => 'city'])
        </div>
    </div>
</div>
