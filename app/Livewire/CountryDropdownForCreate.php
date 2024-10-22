<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CountryDropdownForCreate extends Component
{
    public $countries;
    public $states = [];
    public $cities = [];

    public $selectedCountry = null;
    public $selectedState = null;
    public $selectedCity = null;

    public function mount(): void
    {
        // Load all countries
        $this->countries = Country::all();

        // Set the first country, state, and city as defaults
        $firstCountry = Country::where('iso2', 'RO')->first();

        if ($firstCountry) {
            $this->selectedCountry = $firstCountry->name;
            $this->states = $firstCountry->states->sortBy('name')->values(); // Ensure array is indexed
            $this->selectedState = $this->states->first()->name;

            $this->cities = $this->states->first()->cities->sortBy('name')->values();
            $this->selectedCity = $this->cities->first()->name;
        }
    }

    public function updatedSelectedCountry($country): void
    {
        // Reset state and city selections when a new country is selected
        $selectedCountry = Country::where('name', $country)->first();

        if ($selectedCountry) {
            // Debugging logs
            logger('Country changed to: ' . $country);
            $this->states = $selectedCountry->states->sortBy('name')->values(); // Ensure array is indexed
            $this->selectedState = $this->states->first()->name;

            // Load cities for the first state of the newly selected country
            $this->updatedSelectedState($this->selectedState);
        } else {
            // Clear states and cities if no country is found
            $this->states = [];
            $this->cities = [];
        }
    }

    public function updatedSelectedState($state): void
    {
        // Reset city selection when a new state is selected
        $selectedState = State::where('name', $state)->first();

        if ($selectedState) {
            logger('State changed to: ' . $state);  // Debugging log
            $this->cities = $selectedState->cities->sortBy('name')->values(); // Ensure array is indexed
            $this->selectedCity = $this->cities->first()->name;
        } else {
            // Clear cities if no state is found
            $this->cities = [];
        }
    }

    public function render(): View
    {
        return view('livewire.country-dropdown-for-create');
    }
}
