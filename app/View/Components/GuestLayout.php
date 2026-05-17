<?php

namespace App\View\Components;

use Illuminate\View\View;

class GuestLayout
{
    /**
     * Create a new class instance.
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
