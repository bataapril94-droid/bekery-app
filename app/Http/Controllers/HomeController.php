<?php

namespace App\Http\Controllers;

use App\Http\Resources\CakeProductResource;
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

        return view('react.page', [
            'page' => 'home',
            'title' => 'Artisan Bakery | Made for your sweetest moments',
            'description' => "Thoughtfully handcrafted cakes for birthdays, celebrations, and all of life's sweetest moments.",
            'props' => [
                'cakes' => CakeProductResource::collection($cakes)->resolve(),
            ],
        ]);
    }
}
