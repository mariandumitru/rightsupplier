<?php

namespace App\View\Components;

use App\Models\Country;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class LanguageSwitcher extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $codeToFlagMap   = [
            'en' => Country::where('iso2', 'GB')->first()->emoji ?? '🇬🇧',
            'ro' => Country::where('iso2', 'RO')->first()->emoji ?? '🇷🇴',
        ];
        $sessionLanguage = session('language', request()->getPreferredLanguage(['en', 'ro']));

        return view(
            'components.language-switcher',
            [
                'codeToFlagMap'   => $codeToFlagMap,
                'sessionLanguage' => $sessionLanguage,
            ]
        );
    }
}
