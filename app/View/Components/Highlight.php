<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Highlight extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public readonly string $text,
        public readonly string $keyword,
    )
    {
    }

    public function render(): View|Closure|string
    {
        return function () {
            return $this->highlightText();
        };
    }

    private function highlightText(): string
    {
        if (!$this->keyword || !$this->text) {
            return e($this->text);
        }

        $tokens = preg_split('/\s+/', trim($this->keyword));
        $tokens = array_filter($tokens, fn($t) => mb_strlen($t) > 2);

        if (empty($tokens)) {
            return e($this->text);
        }

        $pattern = '/' . implode('|', array_map('preg_quote', $tokens)) . '/iu';

        return preg_replace(
            $pattern,
            '<span class="bg-yellow-200 font-bold px-1 rounded">$0</span>',
            e($this->text)
        );
    }
}
