<?php

namespace App\Http\Controllers;
use App\Models\Bouquet;
use App\Models\Flower;

use Illuminate\Http\Request;

class BungaBouquetController extends Controller
{
    public function index()
    {
        $flowers = Flower::all();
        $bouquets = Bouquet::all();
        return view('catalog', compact('bouquets', 'flowers'));
    }
}
