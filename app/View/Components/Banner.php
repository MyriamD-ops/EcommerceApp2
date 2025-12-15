<?php

namespace App\View\Components;

use Closure;
use Illuminate\View\Component;
use App\Models\PromotionalMessage;
use Illuminate\Contracts\View\View;

class Banner extends Component
{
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
       $message = PromotionalMessage::activeNow()
            ->orderBy('created_at', 'desc')
            ->first();
            
        return view('components.banner', compact('message'));
    }
}
