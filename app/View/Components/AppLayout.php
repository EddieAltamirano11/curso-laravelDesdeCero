<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */

    public function __construct(
        public String $metaTitle = 'Default Title',
        public String $metaDescription = 'Default Description',
    ){}

    public function render(): View
    {
        return view('layouts.app');
    }
}
