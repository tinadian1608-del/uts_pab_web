<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class Film extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect('/listfilm');
    }
}
