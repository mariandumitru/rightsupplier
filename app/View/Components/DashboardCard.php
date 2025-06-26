<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DashboardCard extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        private string  $title,
        private string  $description,
        private string  $linkUrl,
        private string  $linkText,
        private ?string $infoLabel = null,
        private ?string $infoText = null
    )
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view(
            'components.dashboard-card',
            [
                'title'       => $this->title,
                'description' => $this->description,
                'linkUrl'     => $this->linkUrl,
                'linkText'    => $this->linkText,
                'emoji'       => $this->titleEmojiMap()[$this->title] ?? '🔗',
                'infoLabel'   => $this->infoLabel,
                'infoText'    => $this->infoText,
            ]
        );
    }

    private function titleEmojiMap(): array
    {
        return [
            __('dashboard.my_company')               => '🏪',
            __('dashboard.my_products_and_services') => '🍽',
            __('dashboard.my_leads')                 => '🤝',
            __('dashboard.top_up_credit')            => '💶',
            __('dashboard.bonus_credits')            => '🎁',
            __('dashboard.my_transactions')          => '💳',
        ];
    }
}
