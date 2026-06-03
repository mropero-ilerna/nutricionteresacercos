<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * Renderizar la vista para el componente.
      *
      * @return View
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
