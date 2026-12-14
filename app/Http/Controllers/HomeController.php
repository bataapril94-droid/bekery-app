<?php

namespace App\Http\Controllers;

use App\Http\Resources\CakeProductResource;
use App\Models\CakeProduct;
use App\Support\SpaPageResponse;
use Illuminate\Http\Response;

class HomeController extends Controller
{
    public function index(SpaPageResponse $spaPage): Response
    {
        $cakes = CakeProduct::query()
            ->orderBy('cake_flavor')
            ->orderBy('cake_size')
            ->limit(8)
            ->get();

        return $spaPage->render(
            'home',
            [
                'cakes' => CakeProductResource::collection($cakes)->resolve(),
            ],
            'Artisan Bakery | Made for your sweetest moments',
            "Thoughtfully handcrafted cakes for birthdays, celebrations, and all of life's sweetest moments."
        );
    }
}
