<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CakeProduct extends Model
{
    use HasFactory;

    protected $table = 'cake_products';
    protected $primaryKey = 'cake_product_id';

    protected $fillable = [
        'cake_flavor',
        'cake_size',
        'base_price',
    ];

    public function bakeryOrders(): HasMany
    {
        return $this->hasMany(BakeryOrder::class, 'cake_product_id', 'cake_product_id');
    }

    public function imagePath(): string
    {
        return match ($this->cake_flavor) {
            'Strawberry Cheesecake' => 'images/cakes/strawberry-cheesecake.svg',
            'Vanilla Buttercream' => 'images/cakes/vanilla-buttercream.svg',
            'Chocolate Drip Cake' => 'images/cakes/chocolate-drip.svg',
            default => 'images/cakes/classic-chocolate.svg',
        };
    }

    public function description(): string
    {
        return match ($this->cake_flavor) {
            'Classic Chocolate Cake' => 'Rich chocolate layers made for sharing.',
            'Strawberry Cheesecake' => 'Creamy cheesecake finished with a bright strawberry topping.',
            'Vanilla Buttercream' => 'Soft vanilla cake wrapped in smooth buttercream.',
            'Chocolate Drip Cake' => 'A celebration cake finished with a generous chocolate drip.',
            default => 'Freshly prepared to order by Artisan Bakery.',
        };
    }
}