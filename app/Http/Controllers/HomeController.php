<?php

namespace App\Http\Controllers;

use App\Models\CakeProduct;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $cakes = CakeProduct::query()
            ->orderBy('cake_flavor')
            ->orderBy('cake_size')
            ->limit(8)
            ->get();

        return view('home', ['cakes' => $cakes]);
    }
}
