<?php

namespace App\View\Components;

use App\Models\PaymentRestriction;
use App\Traits\AuthUser;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class MenuLinks extends Component
{
    use AuthUser;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $user          = $this->authUser();
        $authenticated = Auth::check();
        $isAdmin       = $authenticated && $user->isAdmin();
        $links         = [
            'categories.index'    => __('nav.categories'),
            'pricing'             => __('nav.lead_cost'),
            'how_it_works.buyers' => __('nav.how_it_works'),
            'contact'             => __('nav.contact'),
            'blog.posts.index'    => 'Blog',
        ];

        if (!PaymentRestriction::hasCardRestrictionForCredits()) {
            $links['pages.credits'] = __('nav.buy_credits');
        }

        return view(
            'components.menu-links',
            [
                'authenticated' => $authenticated,
                'isAdmin'       => $isAdmin,
                'links'         => $links,
            ]
        );
    }
}
