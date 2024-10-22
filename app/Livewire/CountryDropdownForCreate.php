<?php

namespace App\Livewire;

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
        $this->countries = Country::all();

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
        $selectedCountry = Country::where('name', $country)->first();

        if ($selectedCountry) {
            logger('Country changed to: ' . $country);
            $this->states = $selectedCountry->states->sortBy('name')->values(); // Ensure array is indexed
            $this->selectedState = $this->states->first()?->name;

            $this->updatedSelectedState($this->selectedState);
        } else {
            $this->states = [];
            $this->cities = [];
        }
    }

    public function updatedSelectedState($state): void
    {
        $selectedState = State::where('name', $state)->first();

        if ($selectedState) {
            $this->cities = $selectedState->cities->sortBy('name')->values();
            $this->selectedCity = $this->cities->first()->name;
        } else {
            $this->cities = [];
        }
    }

    public function render(): View
    {
        return view('livewire.country-dropdown-for-create');
    }
}
