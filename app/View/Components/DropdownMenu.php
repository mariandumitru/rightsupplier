<?php

namespace App\View\Components;

use App\Traits\AuthUser;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class DropdownMenu extends Component
{
    use AuthUser;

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
        $user          = $this->authUser();
        $authenticated = Auth::check();

        $profilePictureUrl = null;
        $initials          = null;

        if ($authenticated) {
            $initials          = strtoupper(mb_substr($user->first_name, 0, 1) . mb_substr($user->last_name, 0, 1));
            $profilePictureUrl = $user->getMedia('profile_pictures')->isNotEmpty() ? $user->getFirstMediaUrl('profile_pictures') : null;
        }

        $isAdmin = $authenticated && $user->isAdmin();

        return view(
            'components.dropdown-menu',
            [
                'user'              => $user,
                'authenticated'     => $authenticated,
                'profilePictureUrl' => $profilePictureUrl,
                'initials'          => $initials,
                'isAdmin'           => $isAdmin,
            ]
        );
    }
}
