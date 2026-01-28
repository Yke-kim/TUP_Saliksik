<?php

namespace App\View\Components;

use Illuminate\View\Component;

class FlashMessage extends Component
{
    public $key;
    public $showErrors;

    public function __construct($key = 'success', $showErrors = true)
    {
        $this->key = $key;
        $this->showErrors = $showErrors;
    }

    public function render()
    {
        return view('components.flash-message');
    }
}
